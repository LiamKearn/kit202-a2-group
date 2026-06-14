<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Field;

use Magnesium\ViewModel\AbstractViewModel;

defined('INTERNAL') || die;

final class AutocompleteFieldViewModel extends AbstractViewModel
{
    /**
     * @param string $itemNoun A noun describing the item type for use in the UI.
     * @param string $formElementLabel The label for this form element
     * @param string $formElementName Form element name for submission
     * @param array<string> $existingItems
     */
    public function __construct(
        public readonly string $itemNoun,
        public readonly string $formElementLabel,
        public readonly string $formElementName,
        public readonly array  $existingItems,
    )
    {
    }

    private const TEMPLATE_NAME = 'fields' . DIRECTORY_SEPARATOR . 'autocomplete_field';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}