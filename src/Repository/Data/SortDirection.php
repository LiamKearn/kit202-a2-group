<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data;

defined('INTERNAL') || die;

enum SortDirection: string
{
    case ASCENDING = 'ASC';
    case DESCENDING = 'DESC';
}