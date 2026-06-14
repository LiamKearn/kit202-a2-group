<?php
declare(strict_types=1);

namespace Magnesium\Application\Data;

defined('INTERNAL') || die;

enum DependencyResolutionMark
{
    case Temporary;
    case Permanent;
    case None;
}
