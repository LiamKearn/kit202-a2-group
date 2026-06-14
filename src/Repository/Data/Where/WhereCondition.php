<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data\Where;

defined('INTERNAL') || die;

enum WhereCondition: string
{
    case AND = 'AND';
    case OR = 'OR';
}