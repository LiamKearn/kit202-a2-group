<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */

/** @var \Magnesium\ViewModel\Partial\IncludesViewModel $vm */

use Magnesium\ViewModel\Data\IncludeType;

?>

<?php foreach ($vm->getIncludePaths() as $path => $type): ?>
    <!-- This is cursed because switch must not have whitespace between it's first case, see the warning on: https://www.php.net/manual/en/control-structures.alternative-syntax.php -->
    <!-- @formatter:off -->
<?php switch ($type): ?>
<?php case IncludeType::JAVASCRIPT: ?>
    <script src="<?= $path ?>" defer></script>
    <?php break; ?>
<?php case IncludeType::STYLESHEET: ?>
    <link rel="stylesheet" href="<?= $path ?>">
    <?php break; ?>
<?php endswitch; ?>
    <!-- @formatter:on -->
<?php endforeach; ?>
