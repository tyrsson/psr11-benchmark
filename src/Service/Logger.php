<?php

declare(strict_types=1);

namespace Tyrsson\RepoTemplate\Service;

/**
 * A simple logger service
 */
class Logger
{
    private array $logs = [];

    public function log(string $message): void
    {
        $this->logs[] = [
            'timestamp' => time(),
            'message' => $message,
        ];
    }

    public function getLogs(): array
    {
        return $this->logs;
    }
}
