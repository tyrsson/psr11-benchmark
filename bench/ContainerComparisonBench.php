<?php

declare(strict_types=1);

namespace TyrssonBenchmark\RepoTemplate;

use Laminas\ServiceManager\ServiceManager;
use League\Container\Container;
use League\Container\ReflectionContainer;
use PhpBench\Attributes\AfterMethods;
use PhpBench\Attributes\BeforeMethods;
use PhpBench\Attributes\Groups;
use PhpBench\Attributes\Iterations;
use PhpBench\Attributes\Revs;
use PhpBench\Attributes\Warmup;
use Psr\Container\ContainerInterface;
use Tyrsson\RepoTemplate\Factory\RepositoryFactory;
use Tyrsson\RepoTemplate\Factory\UserServiceFactory;
use Tyrsson\RepoTemplate\Service\Cache;
use Tyrsson\RepoTemplate\Service\DatabaseConnection;
use Tyrsson\RepoTemplate\Service\Logger;
use Tyrsson\RepoTemplate\Service\Repository;
use Tyrsson\RepoTemplate\Service\SimpleService;
use Tyrsson\RepoTemplate\Service\UserService;

/**
 * Compare League Container vs Laminas ServiceManager side-by-side
 *
 * This benchmark suite provides direct comparisons between the two containers
 * with identical service configurations and usage patterns.
 */
#[BeforeMethods('setUp')]
#[AfterMethods('tearDown')]
class ContainerComparisonBench
{
    private Container $leagueContainer;
    private ServiceManager $laminasContainer;

    public function setUp(): void
    {
        $this->setupLeagueContainer();
        $this->setupLaminasContainer();
    }

    public function tearDown(): void
    {
        // Cleanup if needed
        unset($this->leagueContainer, $this->laminasContainer);
    }

    private function setupLeagueContainer(): void
    {
        $this->leagueContainer = new Container();

        // Enable auto-wiring
        $this->leagueContainer->delegate(new ReflectionContainer());

        // Register services
        $this->leagueContainer->add(SimpleService::class);
        $this->leagueContainer->add(DatabaseConnection::class);
        $this->leagueContainer->add(Logger::class);
        $this->leagueContainer->add(Cache::class);
        $this->leagueContainer->add(Repository::class, function () {
            $factory = new RepositoryFactory();
            return $factory($this->leagueContainer);
        });
        $this->leagueContainer->add(UserService::class, function () {
            $factory = new UserServiceFactory();
            return $factory($this->leagueContainer);
        });

        // Shared services
        $this->leagueContainer->addShared('shared.logger', Logger::class);
        $this->leagueContainer->addShared('shared.cache', Cache::class);
    }

    private function setupLaminasContainer(): void
    {
        $this->laminasContainer = new ServiceManager([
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
     * League: Container initialization
     */
    #[Groups(['initialization'])]
    #[Revs(100)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLeagueContainerInitialization(): void
    {
        $container = new Container();
        $container->delegate(new ReflectionContainer());

        $container->add(SimpleService::class);
        $container->add(DatabaseConnection::class);
        $container->add(Logger::class);
        $container->add(Cache::class);
        $container->add(Repository::class, function ($c) {
            $factory = new RepositoryFactory();
            return $factory($c);
        });
        $container->add(UserService::class, function ($c) {
            $factory = new UserServiceFactory();
            return $factory($c);
        });
    }

    /**
     * Laminas: Container initialization
     */
    #[Groups(['initialization'])]
    #[Revs(100)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLaminasContainerInitialization(): void
    {
        $container = new ServiceManager([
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
        ]);
    }

    /**
     * League: Simple service retrieval
     */
    #[Groups(['simple'])]
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLeagueSimpleService(): void
    {
        $service = $this->leagueContainer->get(SimpleService::class);
        $service->execute();
    }

    /**
     * Laminas: Simple service retrieval
     */
    #[Groups(['simple'])]
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLaminasSimpleService(): void
    {
        $service = $this->laminasContainer->get(SimpleService::class);
        $service->execute();
    }

    /**
     * League: Service with dependencies
     */
    #[Groups(['dependencies'])]
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLeagueServiceWithDependencies(): void
    {
        $service = $this->leagueContainer->get(Repository::class);
        $service->findAll();
    }

    /**
     * Laminas: Service with dependencies
     */
    #[Groups(['dependencies'])]
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLaminasServiceWithDependencies(): void
    {
        $service = $this->laminasContainer->get(Repository::class);
        $service->findAll();
    }

    /**
     * League: Complex nested dependencies
     */
    #[Groups(['complex'])]
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLeagueComplexService(): void
    {
        $service = $this->leagueContainer->get(UserService::class);
        $service->getUser(1);
    }

    /**
     * Laminas: Complex nested dependencies
     */
    #[Groups(['complex'])]
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLaminasComplexService(): void
    {
        $service = $this->laminasContainer->get(UserService::class);
        $service->getUser(1);
    }

    /**
     * League: Singleton/shared service
     */
    #[Groups(['singleton'])]
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLeagueSharedService(): void
    {
        $logger1 = $this->leagueContainer->get('shared.logger');
        $logger2 = $this->leagueContainer->get('shared.logger');
        $logger3 = $this->leagueContainer->get('shared.logger');
    }

    /**
     * Laminas: Singleton/shared service
     */
    #[Groups(['singleton'])]
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLaminasSharedService(): void
    {
        $logger1 = $this->laminasContainer->get('shared.logger');
        $logger2 = $this->laminasContainer->get('shared.logger');
        $logger3 = $this->laminasContainer->get('shared.logger');
    }

    /**
     * League: Service existence check
     */
    #[Groups(['has'])]
    #[Revs(2000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLeagueHasService(): void
    {
        $this->leagueContainer->has(SimpleService::class);
        $this->leagueContainer->has(UserService::class);
        $this->leagueContainer->has('NonExistentService');
    }

    /**
     * Laminas: Service existence check
     */
    #[Groups(['has'])]
    #[Revs(2000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLaminasHasService(): void
    {
        $this->laminasContainer->has(SimpleService::class);
        $this->laminasContainer->has(UserService::class);
        $this->laminasContainer->has('NonExistentService');
    }

    /**
     * League: Mixed workload scenario
     */
    #[Groups(['mixed'])]
    #[Revs(500)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLeagueMixedWorkload(): void
    {
        // Check existence
        $this->leagueContainer->has(SimpleService::class);

        // Get simple service
        $simple = $this->leagueContainer->get(SimpleService::class);

        // Get complex service
        $user = $this->leagueContainer->get(UserService::class);
        $user->getUser(1);

        // Get shared service multiple times
        $logger1 = $this->leagueContainer->get('shared.logger');
        $logger2 = $this->leagueContainer->get('shared.logger');
    }

    /**
     * Laminas: Mixed workload scenario
     */
    #[Groups(['mixed'])]
    #[Revs(500)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLaminasMixedWorkload(): void
    {
        // Check existence
        $this->laminasContainer->has(SimpleService::class);

        // Get simple service
        $simple = $this->laminasContainer->get(SimpleService::class);

        // Get complex service
        $user = $this->laminasContainer->get(UserService::class);
        $user->getUser(1);

        // Get shared service multiple times
        $logger1 = $this->laminasContainer->get('shared.logger');
        $logger2 = $this->laminasContainer->get('shared.logger');
    }

    /**
     * League: Factory-based service creation
     */
    #[Groups(['factory'])]
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLeagueFactoryService(): void
    {
        $repository = $this->leagueContainer->get(Repository::class);
        $userService = $this->leagueContainer->get(UserService::class);
    }

    /**
     * Laminas: Factory-based service creation
     */
    #[Groups(['factory'])]
    #[Revs(1000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchLaminasFactoryService(): void
    {
        $repository = $this->laminasContainer->get(Repository::class);
        $userService = $this->laminasContainer->get(UserService::class);
    }
}
