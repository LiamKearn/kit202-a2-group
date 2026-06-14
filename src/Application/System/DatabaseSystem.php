<?php
declare(strict_types=1);

namespace Magnesium\Application\System;

defined('INTERNAL') || die;

use PDO;

class DatabaseSystem extends AbstractApplicationSystem
{
    public readonly PDO $connection;

    public function __construct(
        private readonly ConfigurationSystem $configurationSystem,
    )
    {
        $this->connection = new PDO(
            $this->configurationSystem->databaseDSN,
            $this->configurationSystem->databaseUser,
            $this->configurationSystem->databasePassword,
        );
    }
}