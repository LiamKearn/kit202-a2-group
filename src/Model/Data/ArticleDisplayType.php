<?php
declare(strict_types=1);

namespace Magnesium\Model\Data;

defined('INTERNAL') || die;

enum ArticleDisplayType
{
    case OPEN;
    case COLLAPSE;
}