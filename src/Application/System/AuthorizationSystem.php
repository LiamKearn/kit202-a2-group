<?php
declare(strict_types=1);

namespace Magnesium\Application\System;

use Magnesium\Application\Data\Role;

defined('INTERNAL') || die;

final class AuthorizationSystem extends AbstractApplicationSystem
{
    public function __construct(
        private readonly AuthenticationSystem $authenticationSystem,
    )
    {
    }

    public function userHasAtLeastRole(Role $role): bool
    {
        return Role::fromUser($this->authenticationSystem->userIfSignedIn)->value >= $role->value;
    }
}