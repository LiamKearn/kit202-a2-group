<?php
declare(strict_types=1);

namespace Magnesium\Utility;

defined('INTERNAL') || die;

use Magnesium\Application\System\AbstractApplicationSystem;
use Magnesium\Application\System\AuthenticationSystem;
use Magnesium\Application\System\ConfigurationSystem;
use Magnesium\Application\System\NavigationRegistry;
use Magnesium\Routing\Route;
use Magnesium\ViewModel\AbstractViewModel;
use Magnesium\ViewModel\Data\IncludeType;
use Magnesium\ViewModel\PageViewModel;
use Magnesium\ViewModel\Partial\FooterViewModel;
use Magnesium\ViewModel\Partial\IncludesViewModel;
use Magnesium\ViewModel\Partial\MetaViewModel;
use Magnesium\ViewModel\Partial\NavigationViewModel;

/**
 * Finds the matching navigation entry from the registry for the provided route and returns a page view model with share content like navigation
 */
class PageViewModelProvider extends AbstractApplicationSystem
{
    public function __construct(
        private readonly ConfigurationSystem  $configurationSystem,
        private readonly AuthenticationSystem $authenticationSystem,
        private readonly NavigationRegistry   $navigationRegistry,
    )
    {
    }

    public function forRouteWithChild(Route $route, ?AbstractViewModel $primaryChild): PageViewModel
    {
        return new PageViewModel(
            primaryChild: $primaryChild,
            metaViewModel: new MetaViewModel(
                pageTitle: $this->navigationRegistry->navigationEntries[$route->path]->name,
            ),
            includesViewModel: new IncludesViewModel(
                makeRel: $this->configurationSystem->rel(...),
                includePaths: [
                    '/resources/js/scroll-to-top.js' => IncludeType::JAVASCRIPT,
                    '/resources/styles/style.css' => IncludeType::STYLESHEET,
                ],
            ),
            navigationViewModel: new NavigationViewModel(
                userIsLoggedIn: $this->authenticationSystem->userIfSignedIn !== null,
                userDisplayName: $this->authenticationSystem->userIfSignedIn?->display_name ?? null,
                navigationItems: $this->navigationRegistry->toNavigationItemsWithActiveRoute($route),
                logoPath: $this->configurationSystem->rel('/resources/assets/logo.svg'),
                signInLink: $this->configurationSystem->rel('/signin.php'),
                signOutLink: $this->configurationSystem->rel('/signout.php'),
            ),
            footerViewModel: new FooterViewModel(),
        );
    }

}