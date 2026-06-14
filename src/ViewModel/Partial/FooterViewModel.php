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
class FooterViewModel extends AbstractViewModel
{
    private const TEMPLATE_NAME = 'partials' . DIRECTORY_SEPARATOR . 'footer';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}