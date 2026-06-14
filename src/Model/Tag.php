<?php
declare(strict_types=1);

namespace Magnesium\Model;

defined('INTERNAL') || die;

final readonly class Tag extends AbstractModel
{
    public function __construct(
        public int    $id,
        public string $name,
    )
    {
    }
}