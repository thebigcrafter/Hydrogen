# Hydrogen

[![CI](https://github.com/thebigcrafter/Hydrogen/actions/workflows/ci.yml/badge.svg)](https://github.com/thebigcrafter/Hydrogen/actions/workflows/ci.yml)

Hydrogen is a shared Virion library for thebigcrafter's PocketMine-MP plugins.

> [!IMPORTANT]
> This branch provides the last PocketMine-MP 3 compatible line of thebigcrafter's Hydrogen library. For newer server versions, use the [*`pm4`*](https://github.com/thebigcrafter/Hydrogen/tree/pm4), [*`PM5-PMMP`*](https://github.com/thebigcrafter/Hydrogen/tree/pm5-pmmp), or [*`main`*](https://github.com/thebigcrafter/Hydrogen/tree/main) branch.

## Features

- Event-loop helpers for queued, delayed, repeated, stream, and signal callbacks
- `Future` and `DeferredFuture` primitives for asynchronous work
- Archived release notifications and configuration helpers
- Small utilities for internet access, items, blocks, strings, and arrays

## Compatibility

- PocketMine-MP API 3.0.0 through 3.28.0
- PHP 8.1 or newer for the Fiber-based async API. PocketMine-MP 3.28.0 itself requires PHP 8.0 or newer.

Update notifications use the Poggit Archive snapshot. They link to preserved release pages and do not provide live builds.

Hydrogen is a Virion library embedded into plugins during their build. It is not installed as a standalone server plugin.

## Development

Install development dependencies and run the checks:

```sh
composer install
composer analyse
composer cs -- --dry-run --diff
```
