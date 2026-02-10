<?php

declare(strict_types=1);

namespace Tyrsson\RepoTemplate\Service;

/**
 * A repository service with dependencies
 */
class Repository
{
    public function __construct(
        private readonly DatabaseConnection $connection,
        private readonly Logger $logger
    ) {
    }

    public function findAll(): array
    {
        $this->logger->log('Fetching all records');
        return ['record1', 'record2', 'record3'];
    }

    public function getConnection(): DatabaseConnection
    {
        return $this->connection;
    }

    public function getLogger(): Logger
    {
        return $this->logger;
    }
}
