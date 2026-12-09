<?php

/*
 * This file is part of Hydrogen.
 * (c) thebigcrafter <hello@thebigcrafter.xyz>
 * This source file is subject to the Apache-2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

declare(strict_types=1);

namespace thebigcrafter\Hydrogen\utils;

use JsonException;
use function is_array;
use function is_int;
use function is_string;
use function json_decode;
use function preg_replace;
use function strtolower;
use function trim;
use function version_compare;
use const JSON_THROW_ON_ERROR;

final class ReleaseArchive
{
	public const RELEASES_URL = 'https://poggit-archive.github.io/data/api/v1/releases.json';

	/**
	 * Finds the newest archived version of a plugin with an approved release record.
	 * The returned link opens the preserved release page. Poggit Archive does not provide live builds.
	 *
	 * @return array{version: string, url: string}|null
	 * @throws JsonException
	 */
	public static function findLatest(string $pluginName, string $installedVersion, string $json) : ?array
	{
		$decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
		if (!is_array($decoded)) {
			return null;
		}

		$latest = null;
		foreach ($decoded as $release) {
			if (!is_array($release)) {
				continue;
			}

			$projectName = $release['project_name'] ?? null;
			$version = $release['version'] ?? null;
			$state = $release['state_name'] ?? null;
			$projectId = $release['project_id'] ?? null;
			$releaseId = $release['id'] ?? null;
			if (
				!is_string($projectName)
				|| strtolower($projectName) !== strtolower($pluginName)
				|| !is_string($version)
				|| $state !== 'Approved'
				|| !is_int($projectId)
				|| !is_int($releaseId)
				|| !version_compare($version, $installedVersion, '>')
			) {
				continue;
			}

			if ($latest !== null && !version_compare($version, $latest['version'], '>')) {
				continue;
			}

			$slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $projectName), '-'));
			$latest = [
				'version' => $version,
				'url' => "https://poggit-archive.github.io/plugins/{$projectId}-{$slug}/{$releaseId}/",
			];
		}

		return $latest;
	}
}
