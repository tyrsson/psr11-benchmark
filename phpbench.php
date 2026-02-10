<?php

/**
 * PHPBench configuration file
 *
 * Run benchmarks with: vendor/bin/phpbench run --report=default
 *
 * Available groups:
 * - initialization: Container setup benchmarks
 * - simple: Simple service resolution
 * - dependencies: Services with dependencies
 * - complex: Complex nested dependencies
 * - singleton: Shared/singleton services
 * - has: Service existence checks
 * - mixed: Mixed workload scenarios
 * - factory: Factory-based services
 *
 * Run specific group: vendor/bin/phpbench run --group=simple
 * Compare results: vendor/bin/phpbench run --report=aggregate
 */

return [
    'runner.bootstrap' => __DIR__ . '/bench/bootstrap.php',
    'runner.path' => 'bench',
    'runner.php_config' => [
        'memory_limit' => '512M',
    ],
    'report.generators' => [
        'default' => [
            'generator' => 'table',
            'cols' => ['benchmark', 'subject', 'set', 'revs', 'its', 'mem_peak', 'best', 'mean', 'mode', 'worst', 'stdev', 'rstdev', 'diff'],
            'break' => ['benchmark'],
            'sort' => ['benchmark', 'subject'],
        ],
        'aggregate' => [
            'generator' => 'table',
            'cols' => ['benchmark', 'subject', 'mean', 'diff', 'rstdev'],
            'break' => ['benchmark'],
            'sort' => ['mean'],
        ],
        'comparison' => [
            'generator' => 'table',
            'cols' => ['benchmark', 'subject', 'groups', 'mean', 'diff'],
            'break' => ['groups'],
            'sort' => ['groups', 'mean'],
        ],
    ],
];
