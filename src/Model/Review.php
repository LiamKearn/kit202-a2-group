<?php
declare(strict_types=1);

namespace Magnesium\Model;

use DateTimeImmutable;
use Magnesium\Repository\ArticleRepository;
use Magnesium\Repository\Data\Where\WhereBinOp;
use Magnesium\Repository\Data\Where\WhereClause;
use Magnesium\Repository\UserRepository;

defined('INTERNAL') || die;

final readonly class Review extends AbstractModel
{
    public function __construct(
        public int               $id,
        public int               $article_id,
        public int               $user_id,
        public string            $text,
        public int               $rating,
        public DateTimeImmutable $created,
    )
    {
    }

    public function author(): ?User
    {
        return UserRepository::injected()->get(where: new WhereClause('id', WhereBinOp::EQUAL_TO, $this->user_id));
    }

    public function article(): ?Article
    {
        return ArticleRepository::injected()->get(where: new WhereClause('id', WhereBinOp::EQUAL_TO, $this->article_id));
    }
}