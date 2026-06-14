<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data\Where;

defined('INTERNAL') || die;

enum WhereBinOp: string
{
    case EQUAL_TO = '=';
    case NOT_EQUAL_TO = '!=';
    case GREATER_THAN = '>';
    case LESS_THAN = '<';
    case GREATER_THAN_OR_EQUAL_TO = '>=';
    case LESS_THAN_OR_EQUAL_TO = '<=';
}