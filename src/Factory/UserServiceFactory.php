<?php

declare(strict_types=1);

namespace Tyrsson\RepoTemplate\Factory;

use Psr\Container\ContainerInterface;
use Tyrsson\RepoTemplate\Service\Cache;
use Tyrsson\RepoTemplate\Service\Logger;
use Tyrsson\RepoTemplate\Service\Repository;
use Tyrsson\RepoTemplate\Service\UserService;

/**
 * Factory for creating UserService instances
 */
class UserServiceFactory
{
    public function __invoke(ContainerInterface $container): UserService
    {
        return new UserService(
            $container->get(Repository::class),
            $container->get(Cache::class),
            $container->get(Logger::class)
        );
    }
}
