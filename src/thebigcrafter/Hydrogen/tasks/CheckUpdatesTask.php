<?php

/*
 * This file is part of Hydrogen.
 * (c) thebigcrafter <hello@thebigcrafter.xyz>
 * This source file is subject to the Apache-2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

declare(strict_types=1);

namespace thebigcrafter\Hydrogen\tasks;

use JsonException;
use pocketmine\scheduler\AsyncTask;
use pocketmine\Server;
use pocketmine\utils\Internet;
use thebigcrafter\Hydrogen\utils\ReleaseArchive;
use function is_string;

class CheckUpdatesTask extends AsyncTask {
	public function __construct(private readonly string $name, private readonly string $version) {
	}

	public function onRun() : void {
		$err = null;
		$res = Internet::getURL(ReleaseArchive::RELEASES_URL, 20, [], $err);

		$highestVersion = $this->version;
		$artifactUrl = "";

		if ($res === false) {
			$err = is_string($err) ? $err : 'Request to the Poggit Archive failed';
		} else {
			try {
				$latest = ReleaseArchive::findLatest($this->name, $this->version, $res);
				if ($latest !== null) {
					$highestVersion = $latest['version'];
					$artifactUrl = $latest['url'];
				}
			} catch (JsonException $exception) {
				$err = $exception->getMessage();
			}
		}

		$this->setResult([$highestVersion, $artifactUrl, $err]);
	}

	public function onCompletion(Server $server) : void {
		/**
		 * @var string $highestVersion
		 * @var string $artifactUrl
		 * @var string|null $err
		 */
		[$highestVersion, $artifactUrl, $err] = (array) $this->getResult();

		$logger = $server->getLogger();

		if ($err) {
			$logger->debug($err);
			return;
		}

		if ($highestVersion !== $this->version && $artifactUrl !== '') {
			$logger->notice("{$this->name} v{$highestVersion} is listed in the Poggit Archive snapshot: {$artifactUrl}");
		}
	}
}
