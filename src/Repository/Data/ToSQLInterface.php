<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data;

defined('INTERNAL') || die;

interface ToSQLInterface
{
    /**
     * @return string As raw parametrized SQL for use in the query
     */
    public function toSQL(): string;
}