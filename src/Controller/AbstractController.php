<?php
declare(strict_types=1);

namespace Magnesium\Controller;

defined('INTERNAL') || die;

use Magnesium\Application\System\AbstractApplicationSystem;
use Magnesium\Routing\HTTP\HTTPRequest;
use Magnesium\Routing\HTTP\HTTPResponse;
use Magnesium\Routing\Route;

abstract class AbstractController extends AbstractApplicationSystem
{
    abstract public function handle(HTTPRequest $request, Route $matchedRoute): HTTPResponse;
}