<?php
declare(strict_types=1);

namespace Magnesium\Application\System;

defined('INTERNAL') || die;

class ConfigurationSystem extends AbstractApplicationSystem
{
    public function __construct(
        readonly public int     $frontPageArticleCount,
        readonly public string  $databaseDSN,
        readonly public string  $databaseUser,
        readonly public string  $databasePassword,
        readonly public ?string $webRoot,
    )
    {
    }

    /**
     * @param string $path A path to make relative to the webroot
     * @return string The path relative to the webroot
     */
    public function rel(string $path): string
    {
        if ($this->webRoot === null) {
            return $path;
        }

        return $this->webRoot . $path;
    }
}