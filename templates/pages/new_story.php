<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Page\NewStoryViewModel $vm */
?>
<main id="new">
    <section id="story-form">
        <h2>Write a New Story</h2>

        <form name="signin" method="post" action="<?= $vm->newStorySubmissionEndpoint ?>" novalidate>

            <fieldset class="span-2">
                <div class="form-element">
                    <label for="headline">Headline:</label>
                    <input autocomplete="off" type="text" id="headline" name="headline"
                           placeholder="Headline">
                </div>

                <div class="form-element">
                    <label for="subhead">Subhead:</label>
                    <input autocomplete="off" type="text" id="subhead" name="subhead"
                           placeholder="Subhead">
                </div>

                <?= ($vm->renderChild)($vm->tagSelectionAutocompleteField) ?>

                <?= ($vm->renderChild)($vm->contentHTMLField) ?>

                <div class="split-equal">
                    <button class="danger" type="reset">Reset</button>
                    <button class="primary" type="submit">Publish</button>
                </div>

                <input type="hidden" name="csrf-token" value="<?= htmlspecialchars($vm->CSRFToken) ?>">
            </fieldset>
        </form>
    </section>
</main>
