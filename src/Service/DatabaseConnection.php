<?php

declare(strict_types=1);

namespace Tyrsson\RepoTemplate\Service;

/**
 * Simulates a database connection service
 */
class DatabaseConnection
{
    public function __construct(
        private readonly string $host = 'localhost',
        private readonly int $port = 3306
    ) {
    }

    public function connect(): string
    {
        return sprintf('Connected to %s:%d', $this->host, $this->port);
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function getPort(): int
    {
        return $this->port;
    }
}
