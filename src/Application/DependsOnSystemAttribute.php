<?php /** @noinspection PhpMultipleClassDeclarationsInspection */
declare(strict_types=1);

namespace Magnesium\Application;

defined('INTERNAL') || die;

use Attribute;
use Magnesium\Application\System\AbstractApplicationSystem;

#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
class DependsOnSystemAttribute
{
    /** @param class-string<AbstractApplicationSystem> $className */
    public function __construct(string $className)
    {
    }
}