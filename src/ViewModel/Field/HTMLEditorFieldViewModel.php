<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Field;

use Magnesium\ViewModel\AbstractViewModel;

defined('INTERNAL') || die;

// View Models should be final but not readonly, all constructor properties should be readonly.
// Avoid any properties outside the constructor, these are DTOs and are not intended to house any logic.
final class HTMLEditorFieldViewModel extends AbstractViewModel
{
    /**
     * @param string $formElementLabel The label for this form element
     * @param string $formElementName Form element name for submission
     */
    public function __construct(
        public readonly string $formElementLabel,
        public readonly string $formElementName,
    )
    {
    }

    private const TEMPLATE_NAME = 'fields' . DIRECTORY_SEPARATOR . 'html_editor_field';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}