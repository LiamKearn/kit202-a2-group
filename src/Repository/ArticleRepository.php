<?php
declare(strict_types=1);

namespace Magnesium\Repository;

defined('INTERNAL') || die;

use DateTimeImmutable;
use Magnesium\Application\System\DatabaseSystem;
use Magnesium\Model\AbstractModel;
use Magnesium\Model\Article;
use Magnesium\Model\Data\ArticleType;
use Magnesium\Model\User;
use Magnesium\Repository\Data\Join;
use Magnesium\Repository\Data\LimitOffset;
use Magnesium\Repository\Data\Ordering;
use Magnesium\Repository\Data\Query;
use Magnesium\Repository\Data\SortDirection;
use Magnesium\Repository\Data\Where\WhereBinOp;
use Magnesium\Repository\Data\Where\WhereClause;
use PDO;
use Throwable;

/**
 * @extends AbstractRepository<Article>
 */
final class ArticleRepository extends AbstractRepository
{
    public function __construct(
        DatabaseSystem                 $db,
        private readonly TagRepository $tagRepository,
    )
    {
        parent::__construct($db);
    }

    private const ARTICLE_USER_TABLE_NAME = 'ArticleUser';

    public static function modelClass(): string
    {
        return Article::class;
    }

    public static function tableName(): string
    {
        return 'Article';
    }

    /** @noinspection PhpUnhandledExceptionInspection */
    protected function mapToModel(array $fetchResult): AbstractModel
    {
        $fetchResult['publication'] = new DateTimeImmutable($fetchResult['publication']);
        $fetchResult['edited'] = new DateTimeImmutable($fetchResult['edited']);
        $fetchResult['type'] = ArticleType::from($fetchResult['type']);

        return parent::mapToModel($fetchResult);
    }

    /**
     * @param LimitOffset $limitOffset
     * @param string|null $tag
     * @return array<Article>
     */
    public function getByPublishedDate(LimitOffset $limitOffset, ?string $tag = null): array
    {
        $query = new Query(
            table: self::tableName(),
            select: ['a.*'],
            distinct: true,
            alias: 'a',
            // Have to use a join with pagination as subquery join since otherwise the limit/offset will be impacted by joined tags.
            joins: [
                new Join(
                    source: new Query(
                        table: self::tableName(),
                        select: ['id'],
                        where: new WhereClause(
                            'type',
                            WhereBinOp::EQUAL_TO,
                            ArticleType::ARTICLE->value,
                        ),
                        orderBy: new Ordering(
                            field: 'publication',
                            sortDirection: SortDirection::DESCENDING,
                        ),
                        limitOffset: $limitOffset,
                    ),
                    alias: 'int_art_page',
                    onExpression: new WhereClause(
                        'int_art_page.id',
                        WhereBinOp::EQUAL_TO,
                        'a.id',
                    ),
                ),
                new Join(
                    source: 'ArticleTag',
                    alias: 'art',
                    onExpression: new WhereClause(
                        'art.article_id',
                        WhereBinOp::EQUAL_TO,
                        'a.id',
                    ),
                ),
                new Join(
                    source: 'Tag',
                    alias: 't',
                    onExpression: new WhereClause(
                        't.id',
                        WhereBinOp::EQUAL_TO,
                        'art.tag_id',
                    ),
                ),
            ],
            where: $tag ? new WhereClause('t.name', WhereBinOp::EQUAL_TO, $tag) : null,
            orderBy: new Ordering(
                field: 'a.publication',
                sortDirection: SortDirection::DESCENDING,
            ),
        );

        $stmt = $this->buildStmt($query);
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $query->provideParameters($stmt);
        $stmt->execute();

        return array_map(self::mapToModel(...), $stmt->fetchAll());
    }

    /**
     * @param array<string> $tags
     */
    public function insertArticle(
        string             $headline,
        string             $subhead,
        string             $content,
        array              $tags,
        User               $user,
        ArticleType        $type = ArticleType::ARTICLE,
        ?DateTimeImmutable $publication = null,
        ?DateTimeImmutable $edited = null,
    ): bool
    {
        $fields = [
            'headline' => $headline,
            'subhead' => $subhead,
            'content' => $content,
            'type' => $type->value,
        ];

        if ($publication !== null) {
            $fields['publication'] = $publication;
        }

        if ($edited !== null) {
            $fields['edited'] = $edited;
        }

        $formattedInsertInfo = $this->formatInsert(array_keys($fields));

        $this->db->connection->beginTransaction();
        try {
            $tableName = self::tableName();
            $stmt = $this->db->connection->prepare(<<<SQL
INSERT INTO {$tableName}
    {$formattedInsertInfo['fieldSet']}
VALUES
    {$formattedInsertInfo['placeholders']}
SQL,
            );
            $stmt->execute($fields);
            $articleId = (int)$this->db->connection->lastInsertId();
            $this->insertArticleUser($articleId, $user);
            $this->tagRepository->upsertTags($articleId, $tags);
        } catch (Throwable) {
            $this->db->connection->rollBack();
            return false;
        }
        $this->db->connection->commit();

        return true;
    }

    // TODO: A abstraction for relations would be cool.
    private function insertArticleUser(int $articleId, User $user): void
    {
        $tableName = self::ARTICLE_USER_TABLE_NAME;
        $stmt = $this->db->connection->prepare(<<<SQL
INSERT INTO {$tableName}
    (article_id, user_id)
VALUES
    (:article_id, :user_id)
SQL,
        );
        $stmt->execute([
            'article_id' => $articleId,
            'user_id' => $user->id,
        ]);
    }
}