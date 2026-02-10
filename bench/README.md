# PSR-11 Container Benchmark Suite

This benchmark suite provides comprehensive performance comparisons between **League Container** and **Laminas ServiceManager**, two popular PSR-11 container implementations.

## Overview

The benchmark suite includes three main benchmark classes:

1. **LeagueContainerBench** - Isolated benchmarks for League Container
2. **LaminasServiceManagerBench** - Isolated benchmarks for Laminas ServiceManager
3. **ContainerComparisonBench** - Side-by-side comparisons with identical configurations

## Test Scenarios

Each benchmark suite tests the following scenarios:

### Container Initialization
- Measures the overhead of setting up the container with multiple service definitions

### Simple Service Retrieval
- Tests resolution of services with no dependencies
- Baseline performance for container lookups

### Service with Dependencies
- Tests autowiring and dependency injection
- Services with 2-3 dependencies

### Complex Nested Dependencies
- Tests deep dependency trees
- Services with transitive dependencies

### Singleton/Shared Services
- Tests cached/shared service instances
- Measures performance of repeated retrievals

### Service Existence Checks
- Tests the `has()` method performance
- Both existing and non-existing service checks

### Factory-Based Services
- Tests custom factory resolution
- Measures factory invocation overhead

### Mixed Workload
- Real-world simulation with varied operations
- Combines multiple resolution patterns

## Running the Benchmarks

### Prerequisites

Ensure you have installed all dependencies:

```bash
composer install
```

### Run All Benchmarks

```bash
composer bench
# or
vendor/bin/phpbench run --report=default
```

### Run Specific Benchmark Suites

**Run only the comparison benchmarks:**
```bash
composer bench:comparison
```

**Run only League Container benchmarks:**
```bash
composer bench:league
```

**Run only Laminas ServiceManager benchmarks:**
```bash
composer bench:laminas
```

### Run Benchmarks by Group

The comparison suite organizes benchmarks into groups for targeted testing:

```bash
# Test only initialization performance
vendor/bin/phpbench run --group=initialization

# Test only simple service retrieval
vendor/bin/phpbench run --group=simple

# Test dependency injection performance
vendor/bin/phpbench run --group=dependencies

# Test complex scenarios
vendor/bin/phpbench run --group=complex

# Test singleton behavior
vendor/bin/phpbench run --group=singleton

# Test has() method
vendor/bin/phpbench run --group=has

# Test mixed workloads
vendor/bin/phpbench run --group=mixed

# Test factory-based services
vendor/bin/phpbench run --group=factory
```

### Custom Reports

PHPBench supports various report formats:

**Aggregate report (summary):**
```bash
vendor/bin/phpbench run --report=aggregate
```

**Comparison report (grouped):**
```bash
vendor/bin/phpbench run --report=comparison
```

**Generate HTML report:**
```bash
vendor/bin/phpbench run --report=html --output=benchmark-results.html
```

## Understanding the Results

### Key Metrics

- **best**: The fastest iteration time
- **mean**: Average time across all iterations
- **mode**: Most common time (statistical mode)
- **worst**: Slowest iteration time
- **stdev**: Standard deviation (consistency measure)
- **rstdev**: Relative standard deviation (percentage)
- **mem_peak**: Peak memory usage
- **diff**: Percentage difference from baseline

### Interpreting Results

- **Lower times are better** - measurements are in microseconds (μs)
- **Lower rstdev is better** - indicates more consistent performance
- **Compare mean values** - most reliable metric for comparison
- **Watch for memory usage** - important for long-running applications

### Example Output

```
+-----------------------+------------------+------+-----+----------+----------+----------+----------+----------+
| benchmark             | subject          | revs | its | mem_peak | best     | mean     | mode     | worst    |
+-----------------------+------------------+------+-----+----------+----------+----------+----------+----------+
| LeagueContainerBench  | GetSimpleService | 1000 | 5   | 2.5mb    | 2.543μs  | 2.678μs  | 2.651μs  | 2.892μs  |
| LaminasServiceManager | GetSimpleService | 1000 | 5   | 2.3mb    | 2.123μs  | 2.234μs  | 2.201μs  | 2.445μs  |
+-----------------------+------------------+------+-----+----------+----------+----------+----------+----------+
```

## Service Classes

The benchmark uses a realistic service hierarchy:

1. **SimpleService** - No dependencies
2. **DatabaseConnection** - Configuration-based service
3. **Logger** - Simple logging service
4. **Cache** - Simple caching service
5. **Repository** - Depends on DatabaseConnection and Logger
6. **UserService** - Depends on Repository, Cache, and Logger (complex)

This hierarchy tests various dependency resolution patterns commonly found in real applications.

## Benchmark Configuration

The benchmark configuration can be customized in [phpbench.php](../phpbench.php):

- Adjust memory limits
- Configure report generators
- Modify iteration counts
- Add custom reports

## Contributing

When adding new benchmarks:

1. Add comparable methods to both container benchmarks
2. Use consistent `#[Revs]`, `#[Iterations]`, and `#[Warmup]` attributes
3. Group related benchmarks using `#[Groups]` attribute
4. Document expected performance characteristics
5. Ensure fair comparison (same services, same configuration)

## Best Practices

1. **Run benchmarks on idle machines** - background processes affect results
2. **Run multiple iterations** - ensures statistical significance
3. **Compare means, not bests** - more reliable metric
4. **Check consistency** - low rstdev indicates reliable results
5. **Warmup matters** - allows JIT compilation and caching
6. **Test realistic scenarios** - matches your application's usage patterns

## Further Reading

- [PHPBench Documentation](https://phpbench.readthedocs.io/)
- [League Container Documentation](https://container.thephpleague.com/)
- [Laminas ServiceManager Documentation](https://docs.laminas.dev/laminas-servicemanager/)
- [PSR-11: Container Interface](https://www.php-fig.org/psr/psr-11/)
