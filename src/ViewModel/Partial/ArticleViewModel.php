<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Partial;

defined('INTERNAL') || die;

use Magnesium\Model\Data\ArticleDisplayType;
use Magnesium\ViewModel\AbstractViewModel;


/**
 * @property  ArticleListViewModel $parent
 */
final class ArticleViewModel extends AbstractViewModel
{
    /**
     * @param array<TagViewModel> $tagViewModels
     * @param array<ReviewViewModel> $reviewViewModels
     */
    public function __construct(
        public readonly ArticleDisplayType $articleType,
        public readonly ?string            $headline,
        public readonly ?string            $subhead,
        public readonly string             $publicationDatetime,
        public readonly string             $publicationRendered,
        public readonly bool               $shouldRenderEdited,
        public readonly string             $editedDatetime,
        public readonly string             $editedRendered,
        public readonly string             $authorNamesCSV,
        public readonly string             $content,
        public readonly array              $tagViewModels,
        public readonly bool               $shouldRenderReviews,
        public readonly array              $reviewViewModels,
    )
    {
    }

    private const OPEN_TEMPLATE_NAME = 'partials' . DIRECTORY_SEPARATOR . 'open_article';
    private const COLLAPSED_TEMPLATE_NAME = 'partials' . DIRECTORY_SEPARATOR . 'closed_article';

    public function templateName(): string
    {
        return match ($this->articleType) {
            ArticleDisplayType::OPEN => self::OPEN_TEMPLATE_NAME,
            ArticleDisplayType::COLLAPSE => self::COLLAPSED_TEMPLATE_NAME,
        };
    }
}