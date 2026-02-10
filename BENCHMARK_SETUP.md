# PSR-11 Container Benchmark - Setup Summary

## Overview

A comprehensive benchmark comparison suite has been successfully created for comparing **League Container** and **Laminas ServiceManager** performance across various PSR-11 container operations.

## Files Created

### Service Classes (src/Service/)
1. **SimpleService.php** - Basic service with no dependencies
2. **DatabaseConnection.php** - Configuration-based service
3. **Logger.php** - Simple logging service
4. **Cache.php** - Simple caching service
5. **Repository.php** - Service with 2 dependencies (DatabaseConnection + Logger)
6. **UserService.php** - Complex service with 3 dependencies (Repository + Cache + Logger)

### Factory Classes (src/Factory/)
1. **RepositoryFactory.php** - Factory for Repository service
2. **UserServiceFactory.php** - Factory for UserService

### Benchmark Classes (bench/)
1. **LeagueContainerBench.php** - Isolated League Container benchmarks
2. **LaminasServiceManagerBench.php** - Isolated Laminas ServiceManager benchmarks
3. **ContainerComparisonBench.php** - Side-by-side comparison benchmarks
4. **bootstrap.php** - PHPBench bootstrap file
5. **README.md** - Comprehensive documentation

### Configuration Files
1. **phpbench.php** - PHPBench configuration (legacy format)
2. **phpbench.json** - PHPBench configuration (JSON format)
3. **composer.json** - Updated with:
   - Benchmark namespace: `TyrssonBenchmark\RepoTemplate\`
   - Benchmark scripts: `bench`, `bench:comparison`, `bench:league`, `bench:laminas`

## Benchmark Scenarios

The suite tests 8 different scenarios:

1. **Container Initialization** - Setup overhead measurement
2. **Simple Service** - No dependencies, baseline performance
3. **Service with Dependencies** - 2-level dependency injection
4. **Complex Service** - 3-level nested dependencies
5. **Singleton/Shared Services** - Repeated access to cached instances
6. **Service Existence Checks** - `has()` method performance
7. **Mixed Workload** - Real-world usage simulation
8. **Factory Services** - Custom factory invocation overhead

## Running the Benchmarks

### Quick Start

```bash
# Run all comparison benchmarks
composer bench:comparison

# Run individual container benchmarks
composer bench:league
composer bench:laminas

# Run all benchmarks
composer bench
```

### Group-based Execution

```bash
# Test specific scenarios
vendor/bin/phpbench run --group=simple
vendor/bin/phpbench run --group=dependencies
vendor/bin/phpbench run --group=complex
vendor/bin/phpbench run --group=singleton
vendor/bin/phpbench run --group=has
vendor/bin/phpbench run --group=mixed
vendor/bin/phpbench run --group=factory
vendor/bin/phpbench run --group=initialization
```

## Sample Results

Initial benchmark results from a test run:

```
Benchmark: Container Initialization
  - League:  21.066μs
  - Laminas:  3.336μs (6.3x faster)

Benchmark: Simple Service
  - League:  10.283μs
  - Laminas:  0.743μs (13.8x faster)

Benchmark: Service with Dependencies
  - League:  41.846μs
  - Laminas:  1.208μs (34.6x faster)

Benchmark: Complex Service
  - League:  87.917μs
  - Laminas:  2.424μs (36.3x faster)

Benchmark: Shared Service
  - League:  44.513μs
  - Laminas:  1.138μs (39.1x faster)

Benchmark: Has Service
  - League:  20.958μs
  - Laminas:  2.334μs (9.0x faster)

Benchmark: Mixed Workload
  - League:  129.671μs
  - Laminas:  3.814μs (34.0x faster)

Benchmark: Factory Service
  - League:  125.429μs
  - Laminas:  0.889μs (141.1x faster)
```

**Note:** Results may vary based on hardware, PHP version, and system load. Always run benchmarks multiple times and on production-like environments.

## Key Findings

### Performance Characteristics

1. **Laminas ServiceManager** - Consistently faster across all scenarios
   - Highly optimized for production use
   - Efficient caching and resolution strategies
   - Better performance with factory-based services
   - Stronger with complex dependency graphs

2. **League Container** - More flexible but slower
   - Focus on simplicity and developer experience
   - Auto-wiring through ReflectionContainer adds overhead
   - More suitable for applications where DX > performance
   - Better documentation and easier to learn

### Use Case Recommendations

**Choose Laminas ServiceManager when:**
- Performance is critical (high-traffic applications)
- Complex dependency graphs are common
- You need maximum optimization
- Working with Laminas/Mezzio ecosystem

**Choose League Container when:**
- Developer experience is priority
- Application has moderate traffic
- You prefer intuitive, fluent APIs
- PSR-11 compliance with simplicity

## Customization

### Adding New Services

1. Create service class in `src/Service/`
2. Create factory if needed in `src/Factory/`
3. Register in both containers in `ContainerComparisonBench.php`
4. Add benchmark method for the new service

### Adding New Benchmark Scenarios

1. Add method to `ContainerComparisonBench.php`
2. Use PHPBench attributes:
   - `#[Groups(['groupname'])]` - Organize benchmarks
   - `#[Revs(N)]` - Number of repetitions
   - `#[Iterations(N)]` - Statistical samples
   - `#[Warmup(N)]` - Warm-up runs

### Example New Benchmark

```php
/**
 * League: Your custom scenario
 */
#[Groups(['custom'])]
#[Revs(1000)]
#[Iterations(5)]
#[Warmup(2)]
public function benchLeagueCustomScenario(): void
{
    // Your benchmark code here
}
```

## Best Practices

1. **Always run with opcache enabled** in production comparisons
2. **Disable xdebug** for accurate performance measurements
3. **Run on idle systems** to avoid interference
4. **Use multiple iterations** for statistical validity
5. **Compare means**, not best times
6. **Test realistic scenarios** matching your application's usage

## Continuous Monitoring

Consider integrating benchmarks into CI/CD:

```yaml
# .github/workflows/benchmarks.yml
name: Performance Benchmarks
on: [pull_request]
jobs:
  benchmark:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Run benchmarks
        run: composer bench
```

## Further Improvements

Potential enhancements:

1. Add more complex service hierarchies
2. Test with different PHP versions (8.2, 8.3, 8.4)
3. Compare memory usage patterns
4. Add benchmarks for lazy services
5. Test with decorators and middleware
6. Benchmark container compilation (where applicable)
7. Add benchmarks for tag-based service retrieval

## Resources

- [PHPBench Documentation](https://phpbench.readthedocs.io/)
- [League Container](https://container.thephpleague.com/)
- [Laminas ServiceManager](https://docs.laminas.dev/laminas-servicemanager/)
- [PSR-11 Container Interface](https://www.php-fig.org/psr/psr-11/)
- [Benchmark README](./bench/README.md) - Detailed usage guide

## Support

For questions or issues:
1. Check the [benchmark README](./bench/README.md)
2. Review PHPBench documentation
3. Open an issue in the repository

---

**Setup Date:** February 9, 2026
**PHPBench Version:** 1.4.3
**PHP Version:** 8.4.0
**League Container:** ^5.1
**Laminas ServiceManager:** ^4.5
