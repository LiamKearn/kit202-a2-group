<?php
declare(strict_types=1);

namespace Magnesium\Repository;

defined('INTERNAL') || die;

use LogicException;
use Magnesium\Model\Article;
use Magnesium\Model\Tag;
use Magnesium\Repository\Data\Join;
use Magnesium\Repository\Data\Ordering;
use Magnesium\Repository\Data\Query;
use Magnesium\Repository\Data\SortDirection;
use Magnesium\Repository\Data\Where\WhereBinOp;
use Magnesium\Repository\Data\Where\WhereClause;
use PDO;

/**
 * @extends AbstractRepository<Tag>
 */
final class TagRepository extends AbstractRepository
{
    private const ARTICLE_TAG_TABLE_NAME = 'ArticleTag';

    public static function modelClass(): string
    {
        return Tag::class;
    }

    public static function tableName(): string
    {
        return 'Tag';
    }

    /**
     * @param Article $article
     * @return Array<Tag>
     */
    public function tagsForArticle(Article $article): array
    {
        $tableName = self::tableName();

        $query = new Query(
            table: $tableName,
            select: ['t.*'],
            alias: 't',
            joins: [
                new Join('ArticleTag', 'at', onExpression: new WhereClause('at.tag_id', WhereBinOp::EQUAL_TO, 't.id')),
            ],
            where: new WhereClause('at.article_id', WhereBinOp::EQUAL_TO, $article->id),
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
    public function upsertTags(int $articleId, array $tags): void
    {
        $tableName = self::tableName();

        $placeholders = implode(',', array_fill(0, count($tags), '?'));
        $existingStmt = $this->db->connection->prepare(<<<SQL
SELECT
    *
FROM
	{$tableName}
WHERE
	name in ($placeholders)
SQL,
        );
        $existingStmt->setFetchMode(PDO::FETCH_ASSOC);
        $existingStmt->execute($tags);
        $existingTags = array_map(self::mapToModel(...), $existingStmt->fetchAll());
        $existingTagNames = array_column($existingTags, 'name');

        // array_filter preserves keys (even for lists ie positional keys), HOWEVER PDO reads even positional keys meaning we need to reset them after filtering:
        $tagsToInsert = array_values(array_filter($tags, static fn($tag) => !in_array($tag, $existingTagNames, true)));

        if (count($tagsToInsert) > 0) {
            $formattedInsertInfo = $this->formatInsert(['name']);
            $insertionPlaceholders = implode(',', array_fill(0, count($tagsToInsert), '(?)'));
            $stmt = $this->db->connection->prepare(<<<SQL
INSERT INTO {$tableName}
    {$formattedInsertInfo['fieldSet']}
VALUES
    {$insertionPlaceholders}
SQL,
            );
            $stmt->execute($tagsToInsert);

            // This complication is because of: https://www.php.net/manual/en/pdo.lastinsertid.php#122009
            $firstInsertedTagID = (int)$this->db->connection->lastInsertId();
            $lastInsertedTagID = $this->get(orderBy: new Ordering('id', SortDirection::DESCENDING))?->id;
            if ($lastInsertedTagID === null) {
                // Abort article transaction.
                throw new LogicException('Can\'t find last ID');
            }

            for ($i = $firstInsertedTagID; $i <= $lastInsertedTagID; $i++) {
                $this->insertArticleTag($articleId, $i);
            }
        }

        foreach ($existingTags as $existingTag) {
            $this->insertArticleTag($articleId, $existingTag->id);
        }
    }

    private function insertArticleTag(int $articleId, int $tagId): void
    {
        $tableName = self::ARTICLE_TAG_TABLE_NAME;

        $stmt = $this->db->connection->prepare(<<<SQL
INSERT INTO {$tableName}
    (article_id, tag_id)
VALUES
    (:article_id, :tag_id)
SQL,
        );

        $stmt->execute(['article_id' => $articleId, 'tag_id' => $tagId]);
    }
}