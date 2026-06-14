<?php
declare(strict_types=1);

use Magnesium\Application\Application;
use Magnesium\Application\Data\Role;
use Magnesium\Application\System\AuthenticationSystem;
use Magnesium\Application\System\AuthorizationSystem;
use Magnesium\Application\System\ConfigurationSystem;
use Magnesium\Application\System\DatabaseSystem;
use Magnesium\Application\System\NavigationRegistry;
use Magnesium\Application\System\SessionSystem;
use Magnesium\Application\System\TemplateRendererSystem;
use Magnesium\Controller\AboutUsController;
use Magnesium\Controller\HomeController;
use Magnesium\Controller\NewStoryController;
use Magnesium\Controller\PastStoriesController;
use Magnesium\Controller\SignInController;
use Magnesium\Repository\ArticleRepository;
use Magnesium\Repository\ReviewRepository;
use Magnesium\Repository\TagRepository;
use Magnesium\Repository\UserRepository;
use Magnesium\Routing\HTTP\HTTPMethod;
use Magnesium\Routing\HTTP\HTTPRequest;
use Magnesium\Routing\HTTP\HTTPResponse;
use Magnesium\Routing\HTTP\HTTPResponseCode;
use Magnesium\Routing\NavigationEntry;
use Magnesium\Routing\Route;
use Magnesium\Routing\Router;
use Magnesium\Utility\ArticleViewModelMappingService;
use Magnesium\Utility\PageViewModelProvider;

const INTERNAL = 1;

// Delete this file in development environments, it doesn't update automatically, it can be compiled via CLI `php mum_can_we_have_composer_no_we_have_from_walmart.php`for faster production perf.
$compiledAutoload = __DIR__ . DIRECTORY_SEPARATOR . 'autoload_compiled.php';
if (file_exists($compiledAutoload)) {
    require_once $compiledAutoload;
} else {
    require_once __DIR__ . DIRECTORY_SEPARATOR . 'mum_can_we_have_composer_no_we_have_from_walmart.php';
}

const BASE_PATH = __DIR__;

// TODO: Don't really like this but also don't think we can easily setup env on the remote not do I feel like writing a dotenv parser.
$dsn = 'mysql:';
$dsn .= 'host=127.0.0.1;';
$dsn .= 'dbname=dbname;';
$dsn .= 'charset=utf8mb4';

$config = new ConfigurationSystem(
    frontPageArticleCount: 4,
    databaseDSN: $dsn,
    databaseUser: 'user',
    databasePassword: 'password',
    webRoot: (gethostname() === 'server-hostname') ? '/path/on/the/server/was/a/sub/dir' : null,
);

$navigationRegistry = new NavigationRegistry([
    new NavigationEntry(
        route: new Route(
            HTTPMethod::GET,
            $config->rel('/'),
            fn() => HomeController::injected()->handle(...func_get_args()),
            minimumRequiredRole: Role::GUEST,
        ),
        name: 'Home',
    ),
    new NavigationEntry(
        route: new Route(
            HTTPMethod::GET,
            $config->rel('/about_us.php'),
            fn() => AboutUsController::injected()->handle(...func_get_args()),
            minimumRequiredRole: Role::GUEST,
        ),
        name: 'About Us',
    ),
    new NavigationEntry(
        route: new Route(
            HTTPMethod::GET,
            $config->rel('/new.php'),
            fn() => NewStoryController::injected()->handle(...func_get_args()),
            minimumRequiredRole: Role::CONTRIBUTOR,
        ),
        name: 'New Story',
        minimumRoleToView: Role::CONTRIBUTOR,
    ),
    new NavigationEntry(
        route: new Route(
            HTTPMethod::GET,
            $config->rel('/past.php'),
            fn() => PastStoriesController::injected()->handle(...func_get_args()),
            minimumRequiredRole: Role::SUBSCRIBER,
        ),
        name: 'Past Stories',
        minimumRoleToView: Role::SUBSCRIBER,
    ),
    new NavigationEntry(
        route: new Route(
            HTTPMethod::GET,
            $config->rel('/signin.php'),
            fn() => SignInController::injected()->handle(...func_get_args()),
            minimumRequiredRole: Role::GUEST,
        ),
        name: 'Sign In',
        showInMenu: false,
        minimumRoleToView: Role::GUEST,
    ),
]);

$app = Application::start([
    // Global configuration.
    $config,

    // Registries.
    $navigationRegistry,

    // Systems
    Router::class,
    AuthenticationSystem::class,
    AuthorizationSystem::class,
    DatabaseSystem::class,
    SessionSystem::class,
    TemplateRendererSystem::class,
    NavigationRegistry::class,
    ArticleViewModelMappingService::class,
    PageViewModelProvider::class,

    // Controllers
    HomeController::class,
    AboutUsController::class,
    NewStoryController::class,
    PastStoriesController::class,
    SignInController::class,

    // Repositories
    UserRepository::class,
    ArticleRepository::class,
    TagRepository::class,
    ReviewRepository::class,
]);

$request = new HTTPRequest();

$response = $app->getSystem(Router::class)
    ->addRoute(
        new Route(
            HTTPMethod::POST,
            $config->rel('/signin.php'),
            fn(HTTPRequest $r, Route $matchedRoute) => match ($r->queryParameters['type'] ?? null) {
                'signin' => $app->getSystem(SignInController::class)->signin($r),
                'signup' => $app->getSystem(SignInController::class)->signup($r),
                default => new HTTPResponse(HTTPResponseCode::BAD_REQUEST),
            },
            minimumRequiredRole: Role::GUEST,
        ),
    )
    ->addRoute(
        new Route(
            HTTPMethod::POST,
            $config->rel('/new.php'),
            $app->getSystem(NewStoryController::class)->post(...),
            minimumRequiredRole: Role::CONTRIBUTOR,
        ),
    )
    ->routeRequest($request);

$app->shutdown();

$response->output();