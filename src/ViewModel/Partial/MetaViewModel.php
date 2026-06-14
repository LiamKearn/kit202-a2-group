<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Partial;

use Magnesium\ViewModel\AbstractViewModel;

defined('INTERNAL') || die;

final class MetaViewModel extends AbstractViewModel
{
    public function __construct(
        public readonly string $pageTitle,
    )
    {
    }

    private const TEMPLATE_NAME = 'partials' . DIRECTORY_SEPARATOR . 'meta';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}