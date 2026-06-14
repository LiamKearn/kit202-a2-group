<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Partial;

defined('INTERNAL') || die;

use Closure;
use LogicException;
use Magnesium\ViewModel\AbstractViewModel;
use Magnesium\ViewModel\Data\IncludeType;

final class IncludesViewModel extends AbstractViewModel
{
    /** @var array<string, IncludeType> $includePaths */
    private array $includePaths;

    /**
     * @param Closure(string): string $makeRel
     * @param array<string, IncludeType> $includePaths
     */
    public function __construct(
        private readonly Closure $makeRel,
        array                    $includePaths,
    )
    {
        $this->includePaths = array_combine(
            array_map(static fn($path) => $makeRel($path), array_keys($includePaths)),
            array_values($includePaths),
        );
    }

    /**
     * @return Array<string, IncludeType>
     */
    public function getIncludePaths(): array
    {
        return $this->includePaths;
    }

    /**
     * NOTE: Automatically made relative to webroot
     * @return ($throwIfNotFound is true ? self|never : self)
     */
    public function addIncludePath(string $includePath, IncludeType $includeType, bool $throwIfNotFound = true): self
    {
        // @phpstan-ignore-next-line
        if ($throwIfNotFound && !file_exists(BASE_PATH . DIRECTORY_SEPARATOR . $includePath)) {
            throw new LogicException("Include path '$includePath' not found");
        }

        // Make relative to webroot.
        $includePath = ($this->makeRel)($includePath);

        $this->includePaths[$includePath] = $includeType;
        return $this;
    }

    private const TEMPLATE_NAME = 'partials' . DIRECTORY_SEPARATOR . 'includes';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}