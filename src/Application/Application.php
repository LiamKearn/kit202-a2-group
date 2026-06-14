<?php
declare(strict_types=1);

namespace Magnesium\Application;

defined('INTERNAL') || die;

use LogicException;
use Magnesium\Application\Data\DependencyResolutionMark;
use Magnesium\Application\System\AbstractApplicationSystem;
use ReflectionClass;
use ReflectionException;
use ReflectionNamedType;
use function Magnesium\Utility\array_find_key;

// TODO: Cache configuration container like lots of other frameworks do (check inbuilt caching stuff).
// TODO: Make the configuration stored after start is finished.
// TODO: Create lazily vs up front?
// TODO: Fix all the PHPStan type errors
final class Application
{
    private static ?Application $instance = null;

    /**
     * Our app is pretty small so we're fine to hold a references to all systems.
     *
     * @template T of AbstractApplicationSystem
     * @var array<class-string<T>, T> $systems
     */
    private array $systems;

    public static function injected(): self
    {
        if (self::$instance === null) {
            throw new LogicException('Application not created');
        }
        return self::$instance;
    }

    /**
     * @param array<AbstractApplicationSystem|class-string<AbstractApplicationSystem>> $systems
     * @return self
     */
    public static function start(array $systems): self
    {
        if (self::$instance !== null) {
            error_log('Attempt to start already running Application');
            return self::$instance;
        }

        $inst = new self();

        static $dependsOnAttributeClass = new ReflectionClass(DependsOnSystemAttribute::class);
        static $applicationSystemClass = new ReflectionClass(AbstractApplicationSystem::class);

        /** @var array<class-string<AbstractApplicationSystem>, array<class-string<AbstractApplicationSystem>>> $ctorInfo map of class to the types of it's ctor arguments, unset if no ctor */
        $ctorInfo = [];
        /** @var array<class-string<AbstractApplicationSystem>, array<class-string<AbstractApplicationSystem>>> $depGraph map of class to the types it depends on either via ctor or passive attribute */
        $depGraph = [];

        $systemClasses = [];
        foreach ($systems as $system) {
            if (is_string($system)) {
                $systemClasses[] = $system;
            } else {
                $instClass = get_class($system);
                $inst->systems[$instClass] = $system;
                $depGraph[$instClass] = [];
            }
        }

        // Use reflection to figure out what each system depends on.
        foreach ($systemClasses as $systemClass) {
            /** @var array<class-string<AbstractApplicationSystem>> $dependantClasses */
            $dependantClasses = [];

            try {
                $class = new ReflectionClass($systemClass);
                $ctor = $class->getConstructor();
                $attrs = $class->getAttributes();
            } catch (ReflectionException) {
                throw new LogicException("'$systemClass' is not a class");
            }

            /** Check system classes attributes to find {@link DependsOnSystemAttribute}s that the system requires */
            foreach ($attrs as $attr) {
                // Skip non depends on attributes.
                try {
                    $attributeClass = new ReflectionClass($attr->getName());
                    /** @noinspection TypeUnsafeComparisonInspection */
                    if ($attributeClass != $dependsOnAttributeClass && !$attributeClass->isSubclassOf($dependsOnAttributeClass)) {
                        continue;
                    }
                } catch (ReflectionException) {
                    error_log('Attributes can be non-reflectable classes, maybe something builtin?');
                    continue;
                }

                // Depends on should only have one arg.
                $attrArgs = $attr->getArguments();
                if (count($attrArgs) !== 1) {
                    throw new LogicException("\"$systemClass\"'s '$attr->name' does not have a single argument");
                }
                $arg = $attrArgs[0];

                try {
                    $argClass = new ReflectionClass($arg);
                    if (!$argClass->isSubclassOf($applicationSystemClass)) {
                        throw new LogicException("\"$systemClass\"'s \"{$attr->getName()}\"'s argument '{$argClass->getName()}' does not subclass '{$applicationSystemClass->getName()}'");
                    }
                } catch (ReflectionException) {
                    error_log('Depends on attribute with non class argument');
                    continue;
                }

                $dependantClasses[] = $arg;
            }

            if ($ctor !== null) {
                foreach ($ctor->getParameters() as $reflectionParameter) {
                    $reflectionParameterType = $reflectionParameter->getType();
                    if (!$reflectionParameterType instanceof ReflectionNamedType) continue;
                    $reflectionParameterTypeName = $reflectionParameterType->getName();

                    try {
                        $parameterClass = new ReflectionClass($reflectionParameterTypeName);
                    } catch (ReflectionException) {
                        continue;
                    }

                    if ($parameterClass->isSubclassOf($applicationSystemClass)) {
                        $dependantClasses[] = $reflectionParameterTypeName;
                    }

                    $ctorInfo[$systemClass][] = $reflectionParameterTypeName;
                }
            }

            $depGraph[$systemClass] = $dependantClasses;

        }

        // Sort graph based on dependency graph.
        $resolvedOrder = self::resolveDependencies($depGraph);

        // Construct class in a topologically sorted order, some classes will reference prior classes in their ctor args.
        foreach ($resolvedOrder as $resolvedClass) {
            // Non-managed system.
            if (isset($inst->systems[$resolvedClass])) {
                continue;
            }
            $args = [];
            if (isset($ctorInfo[$resolvedClass])) {
                foreach ($ctorInfo[$resolvedClass] as $ctorArgClass) {
                    if (!isset($inst->systems[$ctorArgClass])) {
                        throw new LogicException("'$resolvedClass' depends on an instance of '$ctorArgClass' but it's not registered in the DI system");
                    }
                    $args[] = $inst->systems[$ctorArgClass];
                }
            }
            $new = new $resolvedClass(...$args);
            $new->start();
            $inst->systems[$resolvedClass] = $new;
        }

        self::$instance = $inst;

        return $inst;
    }

    /**
     * @template T of AbstractApplicationSystem
     * @param class-string<T> $systemClass
     * @return ?T
     */
    public function getSystem(string $systemClass): ?AbstractApplicationSystem
    {
        return $this->systems[$systemClass] ?? null;
    }

    public function shutdown(): void
    {
        foreach ($this->systems as $systemSpecification) {
            $systemSpecification->stop();
        }
    }

    /**
     * DFS topological sort for dependencies graph
     *
     * @param array<class-string<AbstractApplicationSystem>, array<class-string<AbstractApplicationSystem>>> $input
     * @return array<class-string<AbstractApplicationSystem>>
     */
    private static function resolveDependencies(array $input): array
    {
        /** @var array<class-string<AbstractApplicationSystem>> $list */
        $list = [];

        /** @var array<class-string, array{ dependencies: array<class-string<AbstractApplicationSystem>>, mark: DependencyResolutionMark } $marked */
        $marked = array_map(static function ($dependencies) {
            return ['dependencies' => $dependencies, 'mark' => DependencyResolutionMark::None];
        }, $input);

        /**
         * @param array-key $systemClass
         * @return void
         */
        $visit = static function (mixed $systemClass) use (&$visit, &$marked, &$list): void {
            $nodeInfo = $marked[$systemClass];

            if ($nodeInfo['mark'] === DependencyResolutionMark::Permanent) {
                return;
            }

            if ($nodeInfo['mark'] === DependencyResolutionMark::Temporary) {
                throw new LogicException('Cycle in dependency resolution');
            }

            $marked[$systemClass]['mark'] = DependencyResolutionMark::Temporary;

            foreach ($nodeInfo['dependencies'] as $dependencyClass) {
                if (!isset($marked[$dependencyClass])) {
                    throw new LogicException("'$systemClass' depends on '$dependencyClass' which is not registered");
                }
                $visit($dependencyClass);
            }

            $marked[$systemClass]['mark'] = DependencyResolutionMark::Permanent;
            $list[] = $systemClass;
        };

        while ($class = array_find_key($marked, fn($n) => $n['mark'] === DependencyResolutionMark::None)) {
            $visit($class);
        }

        return $list;
    }
}
