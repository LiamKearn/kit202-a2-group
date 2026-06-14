<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Data;

defined('INTERNAL') || die;

enum IncludeType
{
    case JAVASCRIPT;
    case STYLESHEET;
}