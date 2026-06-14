<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Partial\ArticleListViewModel $vm */
?>

<div>
    <?php if ($vm->currentFilteredTag !== null): ?>
        <p>Current Tag Filter (Click to clear):</p>
        <ul class="tags">
            <li><a href="?"><?= e($vm->currentFilteredTag) ?></a></li>
        </ul>
    <?php endif; ?>

    <?php foreach ($vm->articleViewModels as $articleViewModel): ?>
        <?= ($vm->renderChild)($articleViewModel) ?>
    <?php endforeach ?>
</div>