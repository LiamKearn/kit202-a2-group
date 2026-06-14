<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Page;

use Magnesium\ViewModel\AbstractViewModel;
use Magnesium\ViewModel\Field\AutocompleteFieldViewModel;
use Magnesium\ViewModel\Field\HTMLEditorFieldViewModel;
use Magnesium\ViewModel\PageViewModel;

defined('INTERNAL') || die;

/**
 * @property PageViewModel $parent
 */
class NewStoryViewModel extends AbstractViewModel
{
    public function __construct(
        public string                     $CSRFToken,
        public string                     $newStorySubmissionEndpoint,
        public AutocompleteFieldViewModel $tagSelectionAutocompleteField,
        public HTMLEditorFieldViewModel   $contentHTMLField,
    )
    {
    }

    private const TEMPLATE_NAME = 'pages' . DIRECTORY_SEPARATOR . 'new_story';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}