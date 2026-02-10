<?php

declare(strict_types=1);

namespace TyrssonBenchmark\RepoTemplate;

use Laminas\ServiceManager\ServiceManager;
use PhpBench\Attributes\BeforeMethods;
use PhpBench\Attributes\Iterations;
use PhpBench\Attributes\Revs;
use PhpBench\Attributes\Warmup;
use Tyrsson\RepoTemplate\Factory\RepositoryFactory;
use Tyrsson\RepoTemplate\Factory\UserServiceFactory;
use Tyrsson\RepoTemplate\Service\Cache;
use Tyrsson\RepoTemplate\Service\DatabaseConnection;
use Tyrsson\RepoTemplate\Service\Logger;
use Tyrsson\RepoTemplate\Service\Repository;
use Tyrsson\RepoTemplate\Service\SimpleService;
use Tyrsson\RepoTemplate\Service\UserService;

/**
 * Benchmarks for Laminas ServiceManager
 */
#[BeforeMethods('setUp')]
class LaminasServiceManagerBench
{
    private ServiceManager $container;

    public function setUp(): void
    {
        $this->container = new ServiceManager([
            'services' => [],
            'invokables' => [
                SimpleService::class => SimpleService::class,
                DatabaseConnection::class => DatabaseConnection::class,
                Logger::class => Logger::class,
                Cache::class => Cache::class,
            ],
            'factories' => [
                Repository::class => RepositoryFactory::class,
                UserService::class => UserServiceFactory::class,
            ],
            'shared' => [
                'shared.logger' => true,
                'shared.cache' => true,
            ],
            'aliases' => [
                'shared.logger' => Logger::class,
                'shared.cache' => Cache::class,
            ],
        ]);
    }

    /**
     * Benchmark: Get simple service (no dependencies)
     */
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchGetSimpleService(): void
    {
        $service = $this->container->get(SimpleService::class);
        $service->execute();
    }

    /**
     * Benchmark: Get service with dependencies
     */
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchGetServiceWithDependencies(): void
    {
        $service = $this->container->get(Repository::class);
        $service->findAll();
    }

    /**
     * Benchmark: Get service with nested dependencies
     */
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchGetServiceWithNestedDependencies(): void
    {
        $service = $this->container->get(UserService::class);
        $service->getUser(1);
    }

    /**
     * Benchmark: Get shared/singleton service
     */
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchGetSharedService(): void
    {
        $logger = $this->container->get('shared.logger');
        $logger->log('Test message');
    }

    /**
     * Benchmark: Check if service exists
     */
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchHasService(): void
    {
        $this->container->has(SimpleService::class);
        $this->container->has(UserService::class);
        $this->container->has('NonExistentService');
    }

    /**
     * Benchmark: Multiple service resolutions
     */
    #[Revs(500)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchMultipleServiceResolutions(): void
    {
        $this->container->get(SimpleService::class);
        $this->container->get(Logger::class);
        $this->container->get(Cache::class);
        $this->container->get(DatabaseConnection::class);
        $this->container->get(Repository::class);
        $this->container->get(UserService::class);
    }

    /**
     * Benchmark: Repeated singleton access
     */
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchRepeatedSingletonAccess(): void
    {
        $logger1 = $this->container->get('shared.logger');
        $logger2 = $this->container->get('shared.logger');
        $logger3 = $this->container->get('shared.logger');
    }

    /**
     * Benchmark: Auto-wiring resolution
     */
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchAutoWiring(): void
    {
        // Laminas ServiceManager will attempt to instantiate if not explicitly configured
        $db = $this->container->get(DatabaseConnection::class);
        $db->connect();
    }
}
