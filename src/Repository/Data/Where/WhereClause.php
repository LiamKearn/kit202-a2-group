<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data\Where;

defined('INTERNAL') || die;

use Magnesium\Repository\Data\ParameterProvidingInterface;
use Magnesium\Repository\Data\ToSQLInterface;
use PDO;
use PDOStatement;

final readonly class WhereClause implements ParameterProvidingInterface, ToSQLInterface
{
    public function __construct(
        public string     $field,
        public WhereBinOp $operator,
        public string|int $value,
    )
    {
    }

    private function parameterName(): string
    {
        return ':_q_' . str_replace('.', '_', $this->field);

    }

    private function escapedFieldName(): string
    {
        return implode(
            '.',
            array_map(
                static fn(string $part) => "`$part`",
                explode('.', $this->field),
            ),
        );
    }

    public function toSQL(): string
    {
        return "{$this->escapedFieldName()} {$this->operator->value} {$this->parameterName()}";
    }

    /**
     * @return string As raw UN-PARAMETRIZED SQL for use directly in the query
     */
    public function toSQLUnsafe(): string
    {
        return "{$this->escapedFieldName()} {$this->operator->value} $this->value";
    }

    public function provideParameters(PDOStatement $statement): void
    {
        $parameterType = PDO::PARAM_STR;
        if (is_int($this->value)) {
            $parameterType = PDO::PARAM_INT;
        }
        $value = $this->value;
        $statement->bindParam($this->parameterName(), $value, $parameterType);
    }
}