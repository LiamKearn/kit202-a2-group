<?php
declare(strict_types=1);

namespace Magnesium\ViewModel;

use Magnesium\ViewModel\Partial\FooterViewModel;
use Magnesium\ViewModel\Partial\IncludesViewModel;
use Magnesium\ViewModel\Partial\MetaViewModel;
use Magnesium\ViewModel\Partial\NavigationViewModel;

defined('INTERNAL') || die;

/**
 * @property null $parent
 */
final class PageViewModel extends AbstractViewModel
{
    public function __construct(
        public ?AbstractViewModel           $primaryChild,
        public readonly MetaViewModel       $metaViewModel,
        public readonly IncludesViewModel   $includesViewModel,
        public readonly NavigationViewModel $navigationViewModel,
        public readonly FooterViewModel     $footerViewModel,
    )
    {
    }

    private const TEMPLATE_NAME = 'page';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}