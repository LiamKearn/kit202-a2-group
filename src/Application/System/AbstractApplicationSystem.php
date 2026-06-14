<?php
declare(strict_types=1);

namespace Magnesium\Application\System;

defined('INTERNAL') || die;

use LogicException;
use Magnesium\Application\Application;

abstract class AbstractApplicationSystem
{
    /**
     * @param bool $throwIfNotFound
     * @return ($throwIfNotFound is true ? static|never : ?static)
     */
    public static function injected(bool $throwIfNotFound = true): ?static
    {
        $system = Application::injected()->getSystem(static::class);

        if ($throwIfNotFound && $system === null) {
            $me = static::class;
            throw new LogicException("Can't find requested application system '$me'");
        }

        return $system;
    }

    public function start(): void
    {
    }

    public function stop(): void
    {
    }
}