<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data;

use LogicException;
use Magnesium\Repository\Data\Where\WhereClause;
use Magnesium\Repository\Data\Where\WhereExpression;
use PDOStatement;

defined('INTERNAL') || die;

// TODO: Should just have a custom PDO statement class atp (I remember reading about support for that earlier).
final readonly class Query
{
    /**
     * @param list<string> $select
     * @param ?string $alias Alias for the current table, MUST BE PROVIDED IF JOINING
     * @param ?Ordering $orderBy Note that {@see Ordering::$field} in this NOT parameterized (for internal use only)
     * @param array<Join> $joins Array of tables to join
     */
    public function __construct(
        public string                           $table,
        public array                            $select = ['*'],
        public bool                             $distinct = false,
        public ?string                          $alias = null,
        public array                            $joins = [],
        public WhereExpression|WhereClause|null $where = null,
        public ?Ordering                        $orderBy = null,
        public ?LimitOffset                     $limitOffset = null,
    )
    {
    }

    public function toStmtString(): string
    {
        if ($this->alias === null && count($this->joins) > 0) {
            throw new LogicException('Must provide an alias for the default table when joining');
        }

        $selectModifiers = $this->distinct ? ' DISTINCT' : '';
        $tableSelect = implode(",\n\t", $this->select);
        $tableName = $this->alias !== null ? "$this->table as $this->alias" : $this->table;

        $stmtString = <<<SQL
SELECT {$selectModifiers}
    $tableSelect
FROM
    $tableName
SQL;
        foreach ($this->joins as $join) {
            $stmtString .= "\n";
            $stmtString .= $join->toSQL();
        }

        if ($this->where !== null) {
            $stmtString .= "\n";
            $stmtString .= <<<SQL
WHERE
    {$this->where->toSQL()}
SQL;
        }

        if ($this->orderBy !== null) {
            $stmtString .= "\n";
            $stmtString .= $this->orderBy->toSQL();
        }

        if ($this->limitOffset !== null) {
            $stmtString .= "\n";
            $stmtString .= $this->limitOffset->toSQL();
        }

        return $stmtString;
    }

    public function provideParameters(PDOStatement $statement): void
    {
        foreach ($this->joins as $join) {
            $join->provideParameters($statement);
        }
        $this->limitOffset?->provideParameters($statement);
        $this->where?->provideParameters($statement);
    }
}