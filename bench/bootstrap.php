<?php

declare(strict_types=1);

// PHPBench bootstrap file
// This file is loaded before benchmarks are executed

$autoloader = require __DIR__ . '/../vendor/autoload.php';

// Ensure all required classes are available
if (!class_exists(\League\Container\Container::class)) {
    throw new RuntimeException('League Container not found. Run: composer install');
}

if (!class_exists(\Laminas\ServiceManager\ServiceManager::class)) {
    throw new RuntimeException('Laminas ServiceManager not found. Run: composer install');
}

return $autoloader;
