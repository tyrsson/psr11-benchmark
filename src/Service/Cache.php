<?php

declare(strict_types=1);

namespace Tyrsson\RepoTemplate\Service;

/**
 * A simple cache service
 */
class Cache
{
    private array $cache = [];

    public function set(string $key, mixed $value, int $ttl = 3600): void
    {
        $this->cache[$key] = [
            'value' => $value,
            'expires' => time() + $ttl,
        ];
    }

    public function get(string $key): mixed
    {
        if (!isset($this->cache[$key])) {
            return null;
        }

        if ($this->cache[$key]['expires'] < time()) {
            unset($this->cache[$key]);
            return null;
        }

        return $this->cache[$key]['value'];
    }

    public function has(string $key): bool
    {
        return isset($this->cache[$key]) && $this->cache[$key]['expires'] >= time();
    }
}
