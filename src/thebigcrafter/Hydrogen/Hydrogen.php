<?php

/*
 * This file is part of Hydrogen.
 * (c) thebigcrafter <hello@thebigcrafter.xyz>
 * This source file is subject to the Apache-2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

declare(strict_types=1);

namespace thebigcrafter\Hydrogen;

use pocketmine\plugin\Plugin;
use pocketmine\Server;
use thebigcrafter\Hydrogen\exceptions\Cancellation;
use thebigcrafter\Hydrogen\exceptions\CancelledException;
use thebigcrafter\Hydrogen\future\Future;
use thebigcrafter\Hydrogen\future\FutureState;
use thebigcrafter\Hydrogen\utils\Internet;
use thebigcrafter\Hydrogen\utils\ReleaseArchive;
use function is_string;

class Hydrogen
{
	private static ?Future $releaseSnapshot = null;

	/**
	 * Notify if a newer approved release exists in the Poggit Archive snapshot.
	 */
	public static function checkForUpdates(Plugin $plugin) : void
	{

		$logger = Server::getInstance()->getLogger();
		try {
			$releases = (self::$releaseSnapshot ??= Internet::fetch(ReleaseArchive::RELEASES_URL))->await();
			if (!is_string($releases)) {
				throw new \UnexpectedValueException('The Poggit Archive response was not text');
			}
			$latest = ReleaseArchive::findLatest($plugin->getName(), $plugin->getDescription()->getVersion(), $releases);
		} catch (\Throwable $exception) {
			self::$releaseSnapshot = null;
			$logger->debug("Unable to check archived releases for {$plugin->getName()}: {$exception->getMessage()}");
			return;
		}

		if ($latest !== null) {
			$logger->notice("{$plugin->getDescription()->getName()} v{$latest['version']} is listed in the Poggit Archive snapshot: {$latest['url']}");
		}

	}

	/**
	 * Creates a new fiber asynchronously using the given closure, returning a Future that is completed with the
	 * eventual return value of the passed function or will fail if the closure throws an exception.
	 */
	public static function async(\Closure $closure, mixed ...$args) : Future
	{
		$state = new FutureState();

		EventLoop::queue(static function (FutureState $state, \Closure $closure, array $args) : void {
			$s = $state;
			$c = $closure;

			$state = $closure = null;

			try {
				$s->complete($c(...$args, ...($args = [])));
			} catch (\Throwable $exception) {
				$s->error($exception);
			}
		}, $state, $closure, $args);

		return new Future($state);
	}

	/**
	 * Non-blocking sleep for the specified number of seconds.
	 *
	 * @param float             $timeout      Number of seconds to wait.
	 * @param bool              $reference    If false, unreference the underlying watcher.
	 * @param Cancellation|null $cancellation Cancel waiting if cancellation is requested.
	 */
	function delay(float $timeout, bool $reference = true, ?Cancellation $cancellation = null) : void
	{
		$suspension = EventLoop::getSuspension();
		$callbackId = EventLoop::delay($timeout, static fn() => $suspension->resume());
		$cancellationId = $cancellation?->subscribe(
			static fn(CancelledException $exception) => $suspension->throw($exception)
		);

		if (!$reference) {
			EventLoop::unreference($callbackId);
		}

		try {
			$suspension->suspend();
		} finally {
			EventLoop::cancel($callbackId);

			if ($cancellation !== null && $cancellationId !== null) {
				$cancellation->unsubscribe($cancellationId);
			}
		}
	}
}
