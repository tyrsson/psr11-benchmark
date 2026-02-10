<?php

declare(strict_types=1);

namespace Tyrsson\RepoTemplate\Service;

/**
 * A complex service with multiple dependencies
 */
class UserService
{
    public function __construct(
        private readonly Repository $repository,
        private readonly Cache $cache,
        private readonly Logger $logger
    ) {
    }

    public function getUser(int $id): array
    {
        $cacheKey = 'user_' . $id;

        if ($this->cache->has($cacheKey)) {
            $this->logger->log('User fetched from cache');
            return $this->cache->get($cacheKey);
        }

        $this->logger->log('User fetched from repository');
        $user = ['id' => $id, 'name' => 'User ' . $id];
        $this->cache->set($cacheKey, $user);

        return $user;
    }

    public function getRepository(): Repository
    {
        return $this->repository;
    }

    public function getCache(): Cache
    {
        return $this->cache;
    }

    public function getLogger(): Logger
    {
        return $this->logger;
    }
}
