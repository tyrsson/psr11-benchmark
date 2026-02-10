# PSR-11 Container Performance Benchmark

A comprehensive benchmark suite comparing **League Container** and **Laminas ServiceManager** performance across various PSR-11 container operations.

## Quick Start

```bash
# Install dependencies
composer install

# Run all comparison benchmarks
composer bench:comparison

# Run specific container benchmarks
composer bench:league    # League Container only
composer bench:laminas   # Laminas ServiceManager only
composer bench           # All benchmarks
```

## What's Included

- **Comprehensive Service Hierarchy** - 6 service classes with varying complexity
- **Factory Support** - Custom PSR-11 factory implementations
- **8 Benchmark Scenarios** - From simple services to complex dependency graphs
- **Side-by-Side Comparisons** - Direct performance comparisons
- **Groupable Tests** - Run specific scenarios independently

## Benchmark Scenarios

1. Container initialization overhead
2. Simple service resolution (no dependencies)
3. Services with dependencies (2-level)
4. Complex nested dependencies (3+ levels)
5. Singleton/shared service access
6. Service existence checks (`has()` method)
7. Mixed workload (real-world simulation)
8. Factory-based service creation

## Documentation

- **[BENCHMARK_SETUP.md](BENCHMARK_SETUP.md)** - Complete setup documentation and results
- **[bench/README.md](bench/README.md)** - Detailed benchmark usage guide

## Results Preview

Laminas ServiceManager consistently outperforms League Container across all scenarios:

- **Simple services:** ~13x faster
- **Complex dependencies:** ~36x faster
- **Factory services:** ~141x faster
- **Initialization:** ~6x faster

See [BENCHMARK_SETUP.md](BENCHMARK_SETUP.md) for detailed analysis.

## Requirements

- PHP 8.2+
- Composer
- league/container ^5.1
- laminas/laminas-servicemanager ^4.5
- phpbench/phpbench ^1.4

## Contributing

Contributions welcome! Consider:
- Adding more service complexity levels
- Testing different PHP versions
- Adding memory usage benchmarks
- Comparing with other PSR-11 implementations

## License

BSD-3-Clause
