<?php

declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Partial\ArticleViewModel $vm */
?>
<article class="story">
    <header>
        <?php if ($vm->headline !== null) : ?>
            <h3><?= e($vm->headline) ?></h3>
        <?php endif; ?>

        <?php if ($vm->subhead !== null) : ?>
            <p class="subhead"><?= e($vm->subhead) ?></p>
        <?php endif; ?>

        <p class="date">Published at:
            <time datetime="<?= $vm->publicationDatetime ?>"><?= $vm->publicationRendered ?></time>
        </p>

        <p class="author">Authors:
            <?= e($vm->authorNamesCSV) ?>
        </p>
        <?php if ($vm->shouldRenderEdited): ?>
            <small class="date">Last edited:
                <time datetime="<?= $vm->editedDatetime ?>"><?= $vm->editedRendered ?></time>
            </small>
        <?php endif; ?>
    </header>
    <details class="partial-content">
        <summary>
            <span class="is-open">Read Less</span>
            <span class="is-closed">Read More</span>
        </summary>
        <div class="details-content-wrapper">
            <div class="article-content unrendered"><?= e($vm->content) ?></div>
        </div>
    </details>
    <ul class="tags">
        <?php foreach ($vm->tagViewModels as $tagViewModel): ?>
            <?= ($vm->renderChild)($tagViewModel) ?>
        <?php endforeach ?>
    </ul>

    <?php if ($vm->shouldRenderReviews): ?>
        <section class="reviews">
            <h4>Reviews</h4>

            <?php foreach ($vm->reviewViewModels as $reviewViewModel): ?>
                <?= ($vm->renderChild)($reviewViewModel) ?>
            <?php endforeach ?>
        </section>
    <?php endif; ?>
</article>