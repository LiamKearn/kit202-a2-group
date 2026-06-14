<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Page;

use Magnesium\ViewModel\AbstractViewModel;
use Magnesium\ViewModel\PageViewModel;

defined('INTERNAL') || die;

/**
 * @property PageViewModel $parent
 */
class SignInViewModel extends AbstractViewModel
{
    public function __construct(
        public string $CSRFToken,
        public string $signInSubmissionEndpoint,
        public string $signUpSubmissionEndpoint,
    )
    {
    }

    private const TEMPLATE_NAME = 'pages' . DIRECTORY_SEPARATOR . 'sign_in';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}