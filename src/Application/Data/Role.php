<?php
declare(strict_types=1);

namespace Magnesium\Application\Data;

defined('INTERNAL') || die;

use Magnesium\Model\Data\UserRole;
use Magnesium\Model\User;

enum Role: int
{
    case GUEST = 1;
    case SUBSCRIBER = 2;
    case CONTRIBUTOR = 3;

    public static function fromUser(?User $user): self
    {
        return match ($user->userRole ?? null) {
            UserRole::SUBSCRIBER => self::SUBSCRIBER,
            UserRole::CONTRIBUTOR => self::CONTRIBUTOR,
            null => self::GUEST,
        };
    }
}