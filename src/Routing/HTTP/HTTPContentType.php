<?php
declare(strict_types=1);

namespace Magnesium\Routing\HTTP;

defined('INTERNAL') || die;

enum HTTPContentType: string
{
    case JSON = 'application/json';
    case HTML_UTF8 = 'text/html; charset=utf-8';
    case PLAIN = 'text/plain';
}