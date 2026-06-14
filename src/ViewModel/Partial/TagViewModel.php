<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Partial;

use Magnesium\ViewModel\AbstractViewModel;

defined('INTERNAL') || die;

/**
 * @property ArticleViewModel $parent
 */
final class TagViewModel extends AbstractViewModel
{
    public function __construct(
        public string $name,
    )
    {
    }

    private const TEMPLATE_NAME = 'partials' . DIRECTORY_SEPARATOR . 'tag';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}