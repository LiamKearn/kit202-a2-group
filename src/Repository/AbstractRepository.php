<?php
declare(strict_types=1);

namespace Magnesium\Repository;

defined('INTERNAL') || die;

use Magnesium\Application\System\AbstractApplicationSystem;
use Magnesium\Application\System\DatabaseSystem;
use Magnesium\Model\AbstractModel;
use Magnesium\Repository\Data\Join;
use Magnesium\Repository\Data\LimitOffset;
use Magnesium\Repository\Data\Ordering;
use Magnesium\Repository\Data\Query;
use Magnesium\Repository\Data\Where\WhereClause;
use Magnesium\Repository\Data\Where\WhereExpression;
use PDO;
use PDOStatement;

/**
 * @template T of AbstractModel
 */
abstract class AbstractRepository extends AbstractApplicationSystem
{
    /**
     * @return class-string<T>
     */
    abstract public static function modelClass(): string;

    abstract public static function tableName(): string;

    public function __construct(
        protected readonly DatabaseSystem $db,
    )
    {
    }

    /**
     * @param array<string> $fields
     * @return array{ fieldSet: string, placeholders: string }
     */
    protected function formatInsert(array $fields, int $numberOfValues = 1): array
    {
        $csv = implode(', ', $fields);
        $placeholder = array_map(static fn($f) => ":$f", $fields);
        $csvPlaceholder = implode(', ', $placeholder);
        $rowPlaceholder = array_fill(0, $numberOfValues, "($csvPlaceholder)");
        return [
            'fieldSet' => "($csv)",
            'placeholders' => implode(', ', $rowPlaceholder),
        ];
    }

    protected function buildStmt(
        Query $query,
    ): PDOStatement
    {
        $stmt = $this->db->connection->prepare($query->toStmtString());
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $query->provideParameters($stmt);
        return $stmt;
    }

    /**
     * @param ?string $alias Alias for the current table, MUST BE PROVIDED IF JOINING
     * @param ?Ordering $orderBy Note that {@see Ordering::$field} in this NOT parameterized (for internal use only)
     * @param array<Join> $joins Array of tables to join
     * @return ?T
     */
    public function get(
        ?string                          $alias = null,
        WhereExpression|WhereClause|null $where = null,
        ?Ordering                        $orderBy = null,
        array                            $joins = [],
    ): ?AbstractModel
    {
        $query = new Query(
            table: static::tableName(),
            select: ['*'],
            alias: $alias,
            joins: $joins,
            where: $where,
            orderBy: $orderBy,
            limitOffset: new LimitOffset(limit: 1),
        );

        $stmt = $this->buildStmt($query);

        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            return null;
        }

        return $this->mapToModel($stmt->fetch());
    }

    /**
     * @param ?string $alias Alias for the current table, MUST BE PROVIDED IF JOINING
     * @param ?Ordering $orderBy Note that {@see Ordering::$field} in this NOT parameterized (for internal use only)
     * @param array<Join> $joins Array of tables to join
     * @return array<T>
     */
    public function getAll(
        ?string                          $alias = null,
        WhereExpression|WhereClause|null $where = null,
        ?Ordering                        $orderBy = null,
        ?LimitOffset                     $limitOffset = null,
        array                            $joins = [],
    ): array
    {
        $query = new Query(
            table: static::tableName(),
            select: ['*'],
            alias: $alias,
            joins: $joins,
            where: $where,
            orderBy: $orderBy,
            limitOffset: $limitOffset,
        );

        $stmt = $this->buildStmt($query);

        $stmt->execute();

        return array_map(static::mapToModel(...), $stmt->fetchAll());
    }

    /**
     * @param array<string, string> $fetchResult
     * @return T
     */
    protected function mapToModel(array $fetchResult): AbstractModel
    {
        return new (static::modelClass())(...$fetchResult);
    }
}