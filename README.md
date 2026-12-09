# Hydrogen

[![CI](https://github.com/thebigcrafter/Hydrogen/actions/workflows/ci.yml/badge.svg)](https://github.com/thebigcrafter/Hydrogen/actions/workflows/ci.yml)
[![DevTools build](https://github.com/thebigcrafter/Hydrogen/actions/workflows/build.yml/badge.svg)](https://github.com/thebigcrafter/Hydrogen/actions/workflows/build.yml)

Hydrogen is a shared Virion library for thebigcrafter's PocketMine-MP plugins.

> [!IMPORTANT]
> Since version `2.0.0`, thebigcrafter's Hydrogen library is tailored mainly to work with the [Axolotl-PM](https://github.com/axolotl-pm/PocketMine-MP) server software. Support for other post-PMMP forks is not guaranteed or endorsed by thebigcrafter; if you would like to expand support into other post-PMMP forks, consider forking the [*`PM5-PMMP`*](https://github.com/thebigcrafter/Hydrogen/tree/pm5-pmmp) branch (which will bring you back to the original PMMP 5 version) into a new repository.

## Features

- Event-loop helpers for queued, delayed, repeated, stream, and signal callbacks
- `Future` and `DeferredFuture` primitives for asynchronous work
- Archived release notifications and configuration helpers
- Small utilities for internet access, items, blocks, strings, and arrays

## Compatibility

- Axolotl-PM API 5.0.0 through 5.52.0
- PHP 8.4, using the [Axolotl-PM PHP 8.4 binary](https://github.com/axolotl-pm/PHP-Binaries/releases/tag/pm5-php-8.4-latest)

Update notifications use the Poggit Archive snapshot. They link to preserved release pages and do not provide live builds.

Hydrogen is a Virion library embedded into plugins during their build. It is not installed as a standalone server plugin.

## Development

Install development dependencies and run the checks:

```sh
composer install
composer analyse
composer cs -- --dry-run --diff
```
