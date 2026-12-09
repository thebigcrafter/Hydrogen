# Hydrogen

[![CI](https://github.com/thebigcrafter/Hydrogen/actions/workflows/ci.yml/badge.svg)](https://github.com/thebigcrafter/Hydrogen/actions/workflows/ci.yml)

Hydrogen is a shared Virion library for thebigcrafter's PocketMine-MP plugins.

> [!IMPORTANT]
> This branch is the final Hydrogen line for PocketMine-MP 4. For PocketMine-MP 5, use the [*`PM5-PMMP`*](https://github.com/thebigcrafter/Hydrogen/tree/pm5-pmmp) branch. For Axolotl-PM, use [main](https://github.com/thebigcrafter/Hydrogen/tree/main).

## Features

- Event-loop helpers for queued, delayed, repeated, stream, and signal callbacks
- `Future` and `DeferredFuture` primitives for asynchronous work
- Archived release notifications and configuration helpers
- Small utilities for internet access, items, blocks, strings, and arrays

## Compatibility

- PocketMine-MP API 4.0.0 through 4.26.0
- PHP 8.1

Update notifications use the Poggit Archive snapshot. They link to preserved release pages and do not provide live builds.

Hydrogen is a Virion library embedded into plugins during their build. It is not installed as a standalone server plugin.

## Development

Install development dependencies and run the checks:

```sh
composer install
composer analyse
composer cs -- --dry-run --diff
```
