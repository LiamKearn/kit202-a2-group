<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Partial\ReviewViewModel $vm */
?>
<div class="review">
    <p>
        <strong>Rating:</strong>
        <?= $vm->rating ?>/5
    </p>

    <p>
        <?= e($vm->reviewText) ?>
    </p>

    <small>
        <span>Author: <?= e($vm->authorName) ?></span>
        <time datetime="<?= $vm->createdDatetime ?>">
            <?= $vm->createdRendered ?>
        </time>
    </small>
</div>