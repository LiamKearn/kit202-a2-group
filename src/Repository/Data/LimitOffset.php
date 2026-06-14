<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data;

defined('INTERNAL') || die;

use PDO;
use PDOStatement;

final readonly class LimitOffset implements ToSQLInterface, ParameterProvidingInterface
{
    public function __construct(
        public int $offset = 0,
        public int $limit = PHP_INT_MAX,
    )
    {
    }

    public function toSQL(): string
    {
        return <<<TXT
LIMIT
    :INTERNAL_limit
OFFSET
    :INTERNAL_offset
TXT;
    }

    public function provideParameters(PDOStatement $statement): void
    {
        $limit = $this->limit;
        $offset = $this->offset;
        $statement->bindParam(':INTERNAL_limit', $limit, PDO::PARAM_INT);
        $statement->bindParam(':INTERNAL_offset', $offset, PDO::PARAM_INT);
    }
}