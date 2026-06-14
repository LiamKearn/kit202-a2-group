<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Page\PastStoriesViewModel $vm */
?>
<main id="past">

    <section class="stories">
        <h2>Past Stories</h2>

        <?= ($vm->renderChild)($vm->articleListViewModel) ?>
    </section>
</main>
