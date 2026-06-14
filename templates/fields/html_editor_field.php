<?php
declare(strict_types=1);
defined('INTERNAL') || die;
/** @noinspection PhpFullyQualifiedNameUsageInspection */
/** @var \Magnesium\ViewModel\Field\HTMLEditorFieldViewModel $vm */
?>
<div class="form-element html-editor-field">
    <label for="<?= $vm->formElementName ?>"><?= $vm->formElementLabel ?></label>
    <div id="editor" contenteditable></div>
    <!--suppress HtmlFormInputWithoutLabel -->
    <textarea class="submitted" hidden name="<?= $vm->formElementName ?>"></textarea>
    <button type="button" class="switch-raw">Switch to HTML Editor</button>
</div>
