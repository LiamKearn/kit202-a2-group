<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Page\HomeViewModel $vm */
?>
<main id="index">
    <header>
        <p>
            We are MAGnesium, your magazine focused on the wonders of the natural world including geology and
            related scientific reporting, we've been publishing exclusively on the Web since 1988.
        </p>
    </header>

    <section class="stories">
        <h2>Our stories</h2>

        <?= ($vm->renderChild)($vm->articleListViewModel) ?>

    </section>
</main>

