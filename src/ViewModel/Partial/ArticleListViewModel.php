<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Partial;

defined('INTERNAL') || die;

use Magnesium\ViewModel\AbstractViewModel;
use Magnesium\ViewModel\Page\AboutUsViewModel;
use Magnesium\ViewModel\Page\HomeViewModel;
use Magnesium\ViewModel\Page\PastStoriesViewModel;

/**
 * @property HomeViewModel|AboutUsViewModel|PastStoriesViewModel $parent
 * @property array<ArticleViewModel> $articleViewModels
 */
final class ArticleListViewModel extends AbstractViewModel
{
    /**
     * @param array<ArticleViewModel> $articleViewModels
     */
    public function __construct(
        public readonly ?string $currentFilteredTag,
        public readonly array   $articleViewModels,
    )
    {
    }

    private const TEMPLATE_NAME = 'partials' . DIRECTORY_SEPARATOR . 'article_list';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}