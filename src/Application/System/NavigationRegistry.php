<?php
declare(strict_types=1);

namespace Magnesium\Application\System;

defined('INTERNAL') || die;

use Magnesium\Application\DependsOnSystemAttribute;
use Magnesium\Routing\NavigationEntry;
use Magnesium\Routing\Route;

#[DependsOnSystemAttribute(AuthorizationSystem::class)]
final class NavigationRegistry extends AbstractApplicationSystem
{
    /** @var array<string, NavigationEntry> $navigationEntries Route's path to entry */
    public array $navigationEntries;

    /** @param array<NavigationEntry> $entries */
    public function __construct(
        array $entries,
    )
    {
        $this->navigationEntries = array_reduce(
            $entries,
            static fn(array $acc, NavigationEntry $entry) => $acc + [$entry->route->path => $entry],
            [],
        );
    }

    /**
     * @return array<string, array{ isActive: bool, name: string }> Route's path to information for view model
     */
    public function toNavigationItemsWithActiveRoute(Route $route): array
    {
        $authorizationSystem = AuthorizationSystem::injected();

        // array_map_not_null would be a nice utility function.
        return array_map(
            static fn(NavigationEntry $entry) => ['isActive' => $entry->route === $route, 'name' => $entry->name],
            array_filter(
                $this->navigationEntries,
                static fn(NavigationEntry $entry) => $entry->showInMenu && $authorizationSystem->userHasAtLeastRole($entry->minimumRoleToView),
            ),
        );
    }
}