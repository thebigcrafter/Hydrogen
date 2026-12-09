<?php

/*
 * This file is part of Hydrogen.
 * (c) thebigcrafter <hello@thebigcrafter.xyz>
 * This source file is subject to the Apache-2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

declare(strict_types=1);

namespace thebigcrafter\Hydrogen\utils;

use pocketmine\utils\Internet as PocketMineInternet;
use pocketmine\utils\InternetException;
use thebigcrafter\Hydrogen\EventLoop;
use thebigcrafter\Hydrogen\future\DeferredFuture;
use thebigcrafter\Hydrogen\future\Future;

class Internet
{
	public static function fetch(string $url) : Future
	{
		$deferred = new DeferredFuture();

		EventLoop::defer(function () use ($deferred, $url) : void {
			$res = PocketMineInternet::getURL($url);

			if ($res === null) {
				$deferred->error(new InternetException("Failed to fetch {$url}"));
				return;
			}

			$deferred->complete($res->getBody());
		});

		return $deferred->getFuture();
	}
}
