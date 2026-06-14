<?php
declare(strict_types=1);

namespace Magnesium\ViewModel;

defined('INTERNAL') || die;

use Closure;

abstract class AbstractViewModel
{
    public ?AbstractViewModel $parent;

    /**
     * @var Closure(AbstractViewModel): string
     */
    public Closure $renderChild;

    abstract public function templateName(): string;
}
