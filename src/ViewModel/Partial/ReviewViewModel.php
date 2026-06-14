<?php
declare(strict_types=1);

namespace Magnesium\ViewModel\Partial;

defined('INTERNAL') || die;

use Magnesium\ViewModel\AbstractViewModel;

final class ReviewViewModel extends AbstractViewModel
{
    public function __construct(
        public readonly int    $rating,
        public readonly string $reviewText,
        public readonly string $createdDatetime,
        public readonly string $createdRendered,
        public readonly string $authorName,
    )
    {
    }

    private const TEMPLATE_NAME = 'partials' . DIRECTORY_SEPARATOR . 'review';

    public function templateName(): string
    {
        return self::TEMPLATE_NAME;
    }
}