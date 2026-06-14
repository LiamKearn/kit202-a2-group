<?php
declare(strict_types=1);

namespace Magnesium\Model;

defined('INTERNAL') || die;

use DateTimeImmutable;
use Magnesium\Model\Data\ArticleType;

final readonly class Article extends AbstractModel
{
    public function __construct(
        public int               $id,
        public DateTimeImmutable $publication,
        public DateTimeImmutable $edited,
        public ?string           $headline,
        public ?string           $subhead,
        public string            $content,
        public ArticleType       $type,
    )
    {
    }
}