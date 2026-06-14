<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data\Where;

defined('INTERNAL') || die;

use Magnesium\Repository\Data\ParameterProvidingInterface;
use Magnesium\Repository\Data\ToSQLInterface;
use PDOStatement;

final readonly class WhereExpression implements ParameterProvidingInterface, ToSQLInterface
{
    /**
     * @param WhereCondition $condition
     * @param array<WhereClause|WhereExpression> $children
     */
    public function __construct(
        private WhereCondition $condition,
        private array          $children,
    )
    {
    }

    /**
     * @return string The entire expression as a where clause for use in SQL
     */
    public function toSQL(): string
    {
        $buffer = '(';

        $childrenCount = count($this->children);
        foreach ($this->children as $i => $child) {
            $buffer .= $child->toSQL();
            if ($i !== ($childrenCount - 1)) {
                $buffer .= " {$this->condition->value} ";
            }
        }

        $buffer .= ')';

        return $buffer;
    }

    /**
     * @return string As raw UN-PARAMETRIZED SQL for use directly in the query
     */
    public function toSQLUnsafe(): string
    {
        $buffer = '(';

        $childrenCount = count($this->children);
        foreach ($this->children as $i => $child) {
            $buffer .= $child->toSQLUnsafe();
            if ($i !== ($childrenCount - 1)) {
                $buffer .= " {$this->condition->value} ";
            }
        }

        $buffer .= ')';

        return $buffer;
    }


    public function provideParameters(PDOStatement $statement): void
    {
        foreach ($this->children as $child) {
            $child->provideParameters($statement);
        }
    }
}