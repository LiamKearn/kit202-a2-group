<?php
declare(strict_types=1);

namespace Magnesium\Application\System;

defined('INTERNAL') || die;

use function session_start;

class SessionSystem extends AbstractApplicationSystem
{
    public function start(): void
    {
        session_set_cookie_params([
            'httponly' => true,
            'secure' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }

    public function stop(): void
    {
    }

    /**
     * @template T
     * @param string $key
     * @param T $default
     * @return ($default is null ? ?mixed : mixed|T)
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return isset($_SESSION[$key]) && $_SESSION[$key] ? $_SESSION[$key] : $default;
    }
}