<?php
declare(strict_types=1);

namespace Magnesium\Repository\Data;

defined('INTERNAL') || die;

use PDOStatement;

interface ParameterProvidingInterface
{
    /**
     * Provides the required parameter values for use in parameter binding
     */
    public function provideParameters(PDOStatement $statement): void;
}