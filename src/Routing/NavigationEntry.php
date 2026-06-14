<?php
declare(strict_types=1);

namespace Magnesium\Routing;

use Magnesium\Application\Data\Role;

defined('INTERNAL') || die;

/**
 * Pretty much just a route with a name and will automatically register page navigation
 */
final readonly class NavigationEntry
{
    public function __construct(
        public Route  $route,
        public string $name,
        public bool   $showInMenu = true,
        public Role   $minimumRoleToView = Role::GUEST,
    )
    {
    }
}