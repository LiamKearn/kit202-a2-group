<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data;

defined('INTERNAL') || die;

enum JoinType: string
{
    case JOIN = 'JOIN';
    case LEFT = 'LEFT JOIN';
}