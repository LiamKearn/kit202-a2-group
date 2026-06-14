<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\PageViewModel $vm */
?>
<!DOCTYPE html>
<html lang="en">

<!--suppress HtmlRequiredTitleElement Included as part of meta -->
<head>
    <?= ($vm->renderChild)($vm->metaViewModel) ?>
    <?= ($vm->renderChild)($vm->includesViewModel) ?>
</head>

<body>
<?= ($vm->renderChild)($vm->navigationViewModel) ?>

<?php if ($vm->primaryChild !== null) : ?>
    <?= ($vm->renderChild)($vm->primaryChild) ?>
<?php endif; ?>

<?= ($vm->renderChild)($vm->footerViewModel) ?>
</body>

</html>
