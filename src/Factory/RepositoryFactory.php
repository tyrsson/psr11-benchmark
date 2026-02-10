<?php

declare(strict_types=1);

namespace Tyrsson\RepoTemplate\Factory;

use Psr\Container\ContainerInterface;
use Tyrsson\RepoTemplate\Service\DatabaseConnection;
use Tyrsson\RepoTemplate\Service\Logger;
use Tyrsson\RepoTemplate\Service\Repository;

/**
 * Factory for creating Repository instances
 */
class RepositoryFactory
{
    public function __invoke(ContainerInterface $container): Repository
    {
        return new Repository(
            $container->get(DatabaseConnection::class),
            $container->get(Logger::class)
        );
    }
}
