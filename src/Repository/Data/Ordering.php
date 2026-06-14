<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data;

defined('INTERNAL') || die;

/**
 * Not that this is NOT parameterized
 */
final readonly class Ordering implements ToSQLInterface
{
    /**
     * @param string $field Note that this is NOT parameterized (for internal use only)
     */
    public function __construct(
        public string        $field,
        public SortDirection $sortDirection,
    )
    {
    }

    public function toSQL(): string
    {
        return <<<TXT
ORDER BY
    $this->field {$this->sortDirection->value}
TXT;
    }
}

