<?php
declare(strict_types=1);

namespace Magnesium\Routing;

defined('INTERNAL') || die;

use Closure;
use Magnesium\Application\Data\Role;
use Magnesium\Routing\HTTP\HTTPMethod;
use Magnesium\Routing\HTTP\HTTPRequest;
use Magnesium\Routing\HTTP\HTTPResponse;

final readonly class Route
{
    /**
     * @param Closure(HTTPRequest, self): HTTPResponse $action
     */
    public function __construct(
        public HTTPMethod $method,
        public string     $path,
        public Closure    $action,
        public Role       $minimumRequiredRole,
    )
    {
    }

    public function match(HTTPRequest $request): bool
    {
        if ($request->method !== $this->method) {
            return false;
        }

        if ($request->rawPath !== $this->path) {
            return false;
        }

        return true;
    }
}