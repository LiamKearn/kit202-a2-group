<?php
declare(strict_types=1);

defined('INTERNAL') || PHP_SAPI === 'cli' || die;

// To compile simply run from cli like so: `php mum_can_we_have_composer_no_we_have_from_walmart.php`
// This will load stuff faster but won't update automatically when you add new classes in development.
// Delete the file to return to development mode.

// ====================================================================================
//                                   START CONFIG
// ====================================================================================

$requireFiles = [
    'src/Utility/polyfill.php',
    'src/Utility/sanitise.php',
];
$config = [
    'Magnesium\\' => 'src/',
    'Magnesium\\Application\\' => 'src/Application',
    'Magnesium\\Application\\System\\' => 'src/Application/System',
    'Magnesium\\Application\\Data\\' => 'src/Application/Data',
    'Magnesium\\Controller\\' => 'src/Controller',
    'Magnesium\\Model\\' => 'src/Model',
    'Magnesium\\Model\\Data\\' => 'src/Model/Data',
    'Magnesium\\Repository\\' => 'src/Repository',
    'Magnesium\\Repository\\Data' => 'src/Repository/Data',
    'Magnesium\\Repository\\Data\\Where\\' => 'src/Repository/Data/Where',
    'Magnesium\\Routing\\' => 'src/Routing',
    'Magnesium\\Routing\\HTTP\\' => 'src/Routing/HTTP',
    'Magnesium\\Utility\\' => 'src/Utility',
    'Magnesium\\ViewModel\\' => 'src/ViewModel',
    'Magnesium\\ViewModel\\Page\\' => 'src/ViewModel/Page',
    'Magnesium\\ViewModel\\Partial\\' => 'src/ViewModel/Partial',
    'Magnesium\\ViewModel\\Field\\' => 'src/ViewModel/Field',
    'Magnesium\\ViewModel\\Data\\' => 'src/ViewModel/Data',
];

// ====================================================================================
//                                     END CONFIG
// ====================================================================================

/**
 * TODO: Handle this case during trie construction:
 * ```php
 * $config = [
 * 'Root\\' => 'src/',
 * //    'Root\\IDontExist' => 'src/',
 * 'Root\\IDontExist\\ButIDo' => 'src/',
 * ];
 * ```
 */

// Yes I know a trie is 1000% slower than just a flatmap hashmap (php array internals) lookup but that isn't as fun and
// a trie is far better to work with since it maps directly to the namespace component if we need to do any extension later.

$namespaceTrie = array_reduce(array_keys($config), static function (array $trie, string $namespace) use ($config) {
    $cwd = $config[$namespace];
    $components = explode("\\", trim($namespace, "\\"));
    $cursor = &$trie;
    foreach ($components as $component) {
        $cursor['subNamespaces'] = $cursor['subNamespaces'] ?? [];
        $cursor['subNamespaces'][$component] = $cursor['subNamespaces'][$component] ?? [
            'src' => $cwd,
        ];
        $cursor = &$cursor['subNamespaces'][$component];
    }
    return $trie;
}, []);

$gatherClassesForNamespace = function (array &$namespace) use (&$gatherClassesForNamespace): void {
    $directories = new RecursiveDirectoryIterator($namespace['src'], FilesystemIterator::SKIP_DOTS);
    $nameSpaceRelevantPHPFileIteratorFilter = new class($directories) extends RecursiveFilterIterator {
        /** @var array<string> $avoid */
        public static array $avoid;

        public function accept(): bool
        {
            /** @var SplFileInfo $info */
            $info = $this->current();
            $validFile = $info->isFile() && $info->getExtension() === 'php';
            $validDir = $info->isDir() && !in_array($info->getPathname(), $this::$avoid, true);
            return $validFile || $validDir;
        }
    };
    // Is it weird I think I've been here before like 5 years ago? https://stackoverflow.com/a/49038436
    $nameSpaceRelevantPHPFileIteratorFilter::$avoid = array_column($namespace['subNamespaces'] ?? [], 'src');
    foreach (new RecursiveIteratorIterator($nameSpaceRelevantPHPFileIteratorFilter) as $file) {
        $namespace['classes'][] = $file->getPathname();
    }
    foreach ($namespace['subNamespaces'] ?? [] as $k => $_) {
        $gatherClassesForNamespace($namespace['subNamespaces'][$k]);
    }
};

// TODO: We could bake this using a CLI and `echo var_export($namespaceTrie);`, similar to composer optimise or whatever
// TODO: Could also have flat class map then?

// Assumption of a single root namespace, should be easy to remove if needed I guess.
$gatherClassesForNamespace($namespaceTrie['subNamespaces'][key($namespaceTrie['subNamespaces'])]);

if (PHP_SAPI === 'cli') {
    $me = basename(__FILE__);
    ob_start();
    var_export($namespaceTrie);
    $namespaceTrieRendering = ob_get_clean();

    ob_start();
    var_export($requireFiles);
    $requireFiles = ob_get_clean();

    ob_start();
    echo <<<PHP
<?php
declare(strict_types=1);

// GENERATED FILE DO NOT EDIT, generated from {$me}

/**
* @throws Exception
 */
function mum_we_have_autoloader(string \$class): void
{
    static \$namespaceTrie = $namespaceTrieRendering;

    \$components = explode("\\\", trim(\$class, "\\\"));
    \$className = array_pop(\$components);
    if (empty(\$components)) {
        return;
    }
    \$cursor = \$namespaceTrie;
    foreach (\$components as \$component) {
        \$cursor = \$cursor['subNamespaces'][\$component];
    }
    if (\$cursor === null) {
        throw new Exception(<<<TXT
Exception whilst autoloading \$class.
TXT,
        );
    }
    \$file = \$cursor['src'] . DIRECTORY_SEPARATOR . \$className . '.php';
    require_once \$file;
}

spl_autoload_register(mum_we_have_autoloader(...));

foreach ($requireFiles as \$requireFile) {
    require_once \$requireFile;
}
PHP;
    $compiledFile = ob_get_clean();
    file_put_contents(__DIR__ . DIRECTORY_SEPARATOR . 'autoload_compiled.php', $compiledFile);
    exit(0);
}

spl_autoload_register(static function (string $class) use ($namespaceTrie): void {
    $components = explode("\\", trim($class, "\\"));
    $className = array_pop($components);
    if (empty($components)) {
        return;
    }
    $cursor = $namespaceTrie;
    foreach ($components as $component) {
        $cursor = $cursor['subNamespaces'][$component];
    }
    if ($cursor === null) {
        throw new Exception(<<<TXT
Exception whilst autoloading $class.
TXT,
        );
    }
    $file = $cursor['src'] . DIRECTORY_SEPARATOR . $className . '.php';
    require_once $file;
});

foreach ($requireFiles as $requireFile) {
    require_once $requireFile;
}
