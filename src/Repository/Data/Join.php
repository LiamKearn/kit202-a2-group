<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data;

use Magnesium\Repository\Data\Where\WhereClause;
use Magnesium\Repository\Data\Where\WhereExpression;
use PDOStatement;

defined('INTERNAL') || die;

final readonly class Join implements ToSQLInterface
{
    /**
     * @param string|Query $source The table name or subquery for the join.
     * @param WhereExpression|WhereClause|null $onExpression This expression is NOT PARAMETERIZED
     */
    public function __construct(
        public string|Query                     $source,
        public string                           $alias,
        public WhereExpression|WhereClause|null $onExpression = null,
        public JoinType                         $joinType = JoinType::JOIN,
    )
    {
    }

    public function toSQL(): string
    {
        if ($this->source instanceof Query) {
            return <<<SQL
{$this->joinType->value} ({$this->source->toStmtString()}) as $this->alias ON {$this->onExpression->toSQLUnsafe()}
SQL;
        }

        return <<<SQL
{$this->joinType->value} $this->source as $this->alias ON {$this->onExpression->toSQLUnsafe()}
SQL;
    }

    public function provideParameters(PDOStatement $statement): void
    {
        if ($this->source instanceof Query) {
            $this->source->provideParameters($statement);
        }
    }
}