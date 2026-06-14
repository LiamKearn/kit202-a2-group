<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Field\AutocompleteFieldViewModel $vm */
?>
<div class="form-element autocomplete-field">
    <label for="autocomplete-selection"><?= $vm->formElementLabel ?></label>
    <div class="new-item-button">
        <input maxlength="50" id="autocomplete-selection" class="autocomplete-selector"
               data-item-noun="<?= $vm->itemNoun ?>" placeholder="Autocomplete or add <?= strtolower($vm->itemNoun) ?>"
               autocomplete="off" list="existing-items">
        <button class="add-item" type="button">Add</button>
    </div>
    <input class="submitted-items" type="hidden" name="<?= $vm->formElementName ?>">
    <ul class="selected-items tags"></ul>
    <datalist id="existing-items">
        <?php foreach ($vm->existingItems as $item) : ?>
            <option value="<?= e($item) ?>"></option>
        <?php endforeach; ?>
    </datalist>
</div>
