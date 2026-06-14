<?php
declare(strict_types=1);

namespace Magnesium\Routing\HTTP;

defined('INTERNAL') || die;

enum HTTPHeader: string
{
    case LOCATION = 'Location';
    case CONTENT_TYPE = 'Content-Type';
}