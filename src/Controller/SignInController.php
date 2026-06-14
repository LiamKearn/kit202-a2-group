<?php
declare(strict_types=1);

namespace Magnesium\Controller;

defined('INTERNAL') || die;

use Magnesium\Application\System\AuthenticationSystem;
use Magnesium\Application\System\ConfigurationSystem;
use Magnesium\Application\System\TemplateRendererSystem;
use Magnesium\Model\Data\UserRole;
use Magnesium\Model\User;
use Magnesium\Repository\Data\Where\WhereBinOp;
use Magnesium\Repository\Data\Where\WhereClause;
use Magnesium\Repository\UserRepository;
use Magnesium\Routing\HTTP\HTTPContentType;
use Magnesium\Routing\HTTP\HTTPHeader;
use Magnesium\Routing\HTTP\HTTPRequest;
use Magnesium\Routing\HTTP\HTTPResponse;
use Magnesium\Routing\HTTP\HTTPResponseCode;
use Magnesium\Routing\Route;
use Magnesium\Utility\PageViewModelProvider;
use Magnesium\ViewModel\Data\IncludeType;
use Magnesium\ViewModel\Page\SignInViewModel;

class SignInController extends AbstractController
{
    public function __construct(
        private readonly ConfigurationSystem    $configurationSystem,
        private readonly AuthenticationSystem   $authenticationSystem,
        private readonly UserRepository         $userRepository,
        private readonly TemplateRendererSystem $templateRendererService,
        private readonly PageViewModelProvider  $pageViewModelProvider,
    )
    {
    }

    public function handle(HTTPRequest $request, Route $matchedRoute): HTTPResponse
    {
        // Already signed-in users don't need to access this page.
        if ($this->authenticationSystem->userIfSignedIn !== null) {
            return new HTTPResponse(
                code: HTTPResponseCode::FOUND,
                headers: [
                    HTTPHeader::LOCATION->value => $this->configurationSystem->webRoot ?? '/',
                ],
            );
        }

        $vm = $this->pageViewModelProvider->forRouteWithChild(
            route: $matchedRoute,
            primaryChild: new SignInViewModel(
                CSRFToken: $this->authenticationSystem->CSRFToken,
                signInSubmissionEndpoint: $this->configurationSystem->rel('/signin.php?type=signin'),
                signUpSubmissionEndpoint: $this->configurationSystem->rel('/signin.php?type=signup'),
            ),
        );

        // There is a somewhat implicit ordering between forms and signin, we need the forms event listener to be registered first. We probably can't use the async script loading here.
        $vm->includesViewModel->addIncludePath('/resources/js/form-validation.js', IncludeType::JAVASCRIPT);
        $vm->includesViewModel->addIncludePath('/resources/js/form_handlers/signin.js', IncludeType::JAVASCRIPT);

        return new HTTPResponse(
            HTTPResponseCode::OK,
            $this->templateRendererService->renderViewModelsTemplate($vm),
            headers: [
                HTTPHeader::CONTENT_TYPE->value => HTTPContentType::HTML_UTF8->value,
            ],
        );
    }

    public function signin(HTTPRequest $request): HTTPResponse
    {
        if (!isset($request->headers['X-Requested-With']) || $request->headers['X-Requested-With'] !== 'XMLHttpRequest') {
            return new HTTPResponse(HTTPResponseCode::FORBIDDEN);
        }

        if (!isset($request->postVars['csrf-token']) || !hash_equals($request->postVars['csrf-token'], $this->authenticationSystem->CSRFToken)) {
            return new HTTPResponse(HTTPResponseCode::UNAUTHORIZED);
        }

        // At least an email is required.
        if (!isset($request->postVars['signin-email'])) {
            return new HTTPResponse(HTTPResponseCode::BAD_REQUEST, 'no-email');
        }

        // Attempt to find the requested user.
        $user = $this->userRepository->get(where: new WhereClause('email', WhereBinOp::EQUAL_TO, $request->postVars['signin-email']));

        // If the password isn't set we let the frontend know if the user exists or not.
        if (!isset($request->postVars['signin-password'])) {
            return new HTTPResponse(
                HTTPResponseCode::OK,
                ($user === null) ? 'user-not-found' : 'user-exists',
                headers: [
                    HTTPHeader::CONTENT_TYPE->value => HTTPContentType::PLAIN->value,
                ],
            );
        }

        // Password is set but the user doesn't exist.
        if ($user === null) {
            return new HTTPResponse(HTTPResponseCode::BAD_REQUEST);
        }

        // TODO: Abstract
        $verified = $user->password_verify($request->postVars['signin-password']);
        if (!$verified) {
            return new HTTPResponse(HTTPResponseCode::UNAUTHORIZED, 'password-incorrect');
        }

        // TODO: Abstract
        session_regenerate_id(true);
        $_SESSION['email'] = $user->email;

        return new HTTPResponse(
            HTTPResponseCode::OK,
            'ok',
        );
    }

    public function signup(HTTPRequest $request): HTTPResponse
    {
        if (!isset($request->headers['X-Requested-With']) || $request->headers['X-Requested-With'] !== 'XMLHttpRequest') {
            return new HTTPResponse(HTTPResponseCode::FORBIDDEN);
        }

        if (!isset($request->postVars['csrf-token']) || !hash_equals($request->postVars['csrf-token'], $this->authenticationSystem->CSRFToken)) {
            return new HTTPResponse(HTTPResponseCode::UNAUTHORIZED);
        }

        if (!isset($request->postVars['email'])) {
            return new HTTPResponse(HTTPResponseCode::BAD_REQUEST, 'no-email');
        }
        $email = $request->postVars['email'];

        $user = $this->userRepository->get(where: new WhereClause('email', WhereBinOp::EQUAL_TO, $email));

        // TODO: Way better validation needed. eg. length etc to mirror frontend.
        if ($user !== null) {
            return new HTTPResponse(
                HTTPResponseCode::BAD_REQUEST,
                'existing-user',
            );
        }

        if (!isset($request->postVars['name'])) {
            return new HTTPResponse(
                HTTPResponseCode::BAD_REQUEST,
                'no-name',
            );
        }

        if (!isset($request->postVars['password'])) {
            return new HTTPResponse(
                HTTPResponseCode::BAD_REQUEST,
                'password',
            );
        }
        $password = $request->postVars['password'];

        if (!isset($request->postVars['confirm-password'])) {
            return new HTTPResponse(
                HTTPResponseCode::BAD_REQUEST,
                'no-confirm-password',
            );
        }
        $confirmPassword = $request->postVars['confirm-password'];

        if ($password !== $confirmPassword) {
            return new HTTPResponse(
                HTTPResponseCode::BAD_REQUEST,
                'password-mismatch',
            );
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $user = new User(
            id: 0,
            email: $email,
            password_hash: $hashedPassword,
            display_name: $request->postVars['name'],
            userRole: UserRole::SUBSCRIBER,
        );

        $result = $this->userRepository->insertUser($user);

        return new HTTPResponse(
            ($result) ? HTTPResponseCode::OK : HTTPResponseCode::INTERNAL_SERVER_ERROR,
        );
    }
}