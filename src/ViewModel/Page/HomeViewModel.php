<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Page;

use Magnesium\ViewModel\AbstractViewModel;
use Magnesium\ViewModel\PageViewModel;
use Magnesium\ViewModel\Partial\ArticleListViewModel;

defined('INTERNAL') || die;

/**
 * @property PageViewModel $parent
 */
class HomeViewModel extends AbstractViewModel
{
    public function __construct(
        public readonly ArticleListViewModel $articleListViewModel,
    )
    {
    }

    private const TEMPLATE_NAME = 'pages' . DIRECTORY_SEPARATOR . 'home';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}