<?php

declare(strict_types=1);

namespace Tyrsson\RepoTemplate\Service;

/**
 * A simple service with no dependencies
 */
class SimpleService
{
    public function execute(): string
    {
        return 'Simple service executed';
    }
}
