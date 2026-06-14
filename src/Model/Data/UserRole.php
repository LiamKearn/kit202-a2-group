<?php
declare(strict_types=1);

namespace Magnesium\Model\Data;

defined('INTERNAL') || die;

enum UserRole: string
{
    case CONTRIBUTOR = 'contributor';
    case SUBSCRIBER = 'subscriber';
}