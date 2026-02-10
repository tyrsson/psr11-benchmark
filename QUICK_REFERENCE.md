# Benchmark Quick Reference

## Common Commands

```bash
# Run all comparison benchmarks
composer bench:comparison

# Run individual containers
composer bench:league
composer bench:laminas

# Run all benchmarks
composer bench
```

## Run by Group

```bash
# Container initialization
vendor/bin/phpbench run --group=initialization

# Simple services (no dependencies)
vendor/bin/phpbench run --group=simple

# Services with dependencies
vendor/bin/phpbench run --group=dependencies

# Complex nested dependencies
vendor/bin/phpbench run --group=complex

# Singleton/shared services
vendor/bin/phpbench run --group=singleton

# Service existence checks
vendor/bin/phpbench run --group=has

# Mixed workload
vendor/bin/phpbench run --group=mixed

# Factory-based services
vendor/bin/phpbench run --group=factory
```

## Run Specific Benchmark File

```bash
# League Container only
vendor/bin/phpbench run bench/LeagueContainerBench.php

# Laminas ServiceManager only
vendor/bin/phpbench run bench/LaminasServiceManagerBench.php

# Comparison suite
vendor/bin/phpbench run bench/ContainerComparisonBench.php
```

## Filter by Method Name

```bash
# Run specific benchmark method
vendor/bin/phpbench run --filter=benchGetSimpleService

# Run multiple methods (regex)
vendor/bin/phpbench run --filter="benchLeague.*"
```

## Advanced Options

```bash
# Custom iterations and revolutions
vendor/bin/phpbench run --iterations=10 --revs=1000

# Stop on first error
vendor/bin/phpbench run --stop-on-error

# Custom time unit and precision
vendor/bin/phpbench run --time-unit=milliseconds --precision=3

# Output to file
vendor/bin/phpbench run --dump-file=results.xml

# Progress indicator
vendor/bin/phpbench run --progress=dots
```

## Comparing Results

```bash
# Store baseline results
vendor/bin/phpbench run --store --tag=baseline

# Compare against baseline
vendor/bin/phpbench run --ref=baseline

# Compare two runs
vendor/bin/phpbench run --ref=tag1 --ref=tag2
```

## Best Practices

1. **Disable Xdebug** for accurate results:
   ```bash
   php -d xdebug.mode=off vendor/bin/phpbench run
   ```

2. **Enable OPcache** for production-like performance:
   ```bash
   php -d opcache.enable_cli=1 vendor/bin/phpbench run
   ```

3. **Run on idle system** - close other applications

4. **Multiple iterations** - use at least 5 iterations for statistical validity

5. **Warm-up runs** - ensure JIT compilation completes before measurements
