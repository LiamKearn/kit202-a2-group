<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Partial;

use Magnesium\ViewModel\AbstractViewModel;
use Magnesium\ViewModel\Page\AboutUsViewModel;
use Magnesium\ViewModel\Page\HomeViewModel;
use Magnesium\ViewModel\Page\NewStoryViewModel;
use Magnesium\ViewModel\Page\PastStoriesViewModel;
use Magnesium\ViewModel\Page\SignInViewModel;

defined('INTERNAL') || die;

/**
 * @property HomeViewModel|AboutUsViewModel|NewStoryViewModel|PastStoriesViewModel|SignInViewModel $parent
 */
class NavigationViewModel extends AbstractViewModel
{
    /**
     * @param array<string, array{ isActive: bool, name: string }> $navigationItems Navigation items to render as list items
     * @param bool $userIsLoggedIn true if any user is logged in
     * @param ?string $userDisplayName The current users display name, null if they're not logged in
     */
    public function __construct(
        public readonly bool    $userIsLoggedIn,
        public readonly ?string $userDisplayName,
        public readonly array   $navigationItems,
        public readonly string  $logoPath,
        public readonly string  $signInLink,
        public readonly string  $signOutLink,
    )
    {
    }

    private const TEMPLATE_NAME = 'partials' . DIRECTORY_SEPARATOR . 'navigation';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}