<?php
declare(strict_types=1);

namespace Magnesium\Model\Data;

defined('INTERNAL') || die;

enum ArticleType: string
{
    case ARTICLE = 'article';
    case DEVLOG = 'devlog';
}