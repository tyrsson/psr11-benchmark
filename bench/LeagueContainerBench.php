<?php

declare(strict_types=1);

namespace TyrssonBenchmark\RepoTemplate;

use League\Container\Container;
use League\Container\ReflectionContainer;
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
 * Benchmarks for League Container
 */
#[BeforeMethods('setUp')]
class LeagueContainerBench
{
    private Container $container;

    public function setUp(): void
    {
        $this->container = new Container();

        // Enable auto-wiring for automatic dependency resolution
        $this->container->delegate(
            new ReflectionContainer()
        );

        // Register services
        $this->container->add(SimpleService::class);
        $this->container->add(DatabaseConnection::class);
        $this->container->add(Logger::class);
        $this->container->add(Cache::class);

        // Register services with factories (using closures)
        $this->container->add(Repository::class, function () {
            $factory = new RepositoryFactory();
            return $factory($this->container);
        });
        $this->container->add(UserService::class, function () {
            $factory = new UserServiceFactory();
            return $factory($this->container);
        });

        // Register singleton services
        $this->container->addShared('shared.logger', Logger::class);
        $this->container->addShared('shared.cache', Cache::class);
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
        // These services are not explicitly registered but will be autowired
        $db = $this->container->get(DatabaseConnection::class);
        $db->connect();
    }
}
