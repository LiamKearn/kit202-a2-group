<?php
declare(strict_types=1);

namespace Magnesium\Routing;

defined('INTERNAL') || die;

use Magnesium\Application\System\AbstractApplicationSystem;
use Magnesium\Application\System\AuthorizationSystem;
use Magnesium\Application\System\NavigationRegistry;
use Magnesium\Routing\HTTP\HTTPRequest;
use Magnesium\Routing\HTTP\HTTPResponse;
use Magnesium\Routing\HTTP\HTTPResponseCode;

class Router extends AbstractApplicationSystem
{
    /** @var array<Route> $routes */
    private array $routes = [];

    public function __construct(
        readonly NavigationRegistry          $navigationRegistry,
        private readonly AuthorizationSystem $authorizationSystem,
    )
    {
        foreach ($navigationRegistry->navigationEntries as $navigationEntry) {
            $this->routes[] = $navigationEntry->route;
        }
    }

    public function addRoute(Route $route): static
    {
        $this->routes[] = $route;

        return $this;
    }

    public function routeRequest(HTTPRequest $request): HTTPResponse
    {
        foreach ($this->routes as $route) {
            if ($route->match($request)) {
                if (!$this->authorizationSystem->userHasAtLeastRole($route->minimumRequiredRole)) {
                    return new HTTPResponse(HTTPResponseCode::FORBIDDEN);
                }

                return ($route->action)($request, $route);
            }
        }

        return new HTTPResponse(HTTPResponseCode::NOT_FOUND, 'Route not found');
    }
}