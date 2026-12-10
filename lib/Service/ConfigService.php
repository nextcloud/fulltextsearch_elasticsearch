<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2018 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FullTextSearch_Elasticsearch\Service;

use OCA\FullTextSearch_Elasticsearch\AuditLog\Operation;
use OCA\FullTextSearch_Elasticsearch\ConfigLexicon;
use OCA\FullTextSearch_Elasticsearch\Exceptions\ConfigurationException;
use OCP\AppFramework\Services\IAppConfig;
use OCP\EventDispatcher\IEventDispatcher;

/**
 * Class ConfigService
 *
 * @package OCA\FullTextSearch_Elasticsearch\Service
 */
class ConfigService {
	public function __construct(
		private readonly IAppConfig $appConfig,
		private readonly IEventDispatcher $eventDispatcher,
	) {
	}

	/**
	 * @return array<string, bool|int|string>
	 */
	public function getConfig(): array {
		return [
			ConfigLexicon::FIELDS_LIMIT => $this->appConfig->getAppValueInt(ConfigLexicon::FIELDS_LIMIT),
			ConfigLexicon::ELASTIC_HOST => $this->appConfig->getAppValueString(ConfigLexicon::ELASTIC_HOST),
			ConfigLexicon::ELASTIC_INDEX => $this->appConfig->getAppValueString(ConfigLexicon::ELASTIC_INDEX),
			ConfigLexicon::ELASTIC_LOGGER_ENABLED => $this->appConfig->getAppValueBool(ConfigLexicon::ELASTIC_LOGGER_ENABLED),
			ConfigLexicon::ANALYZER_TOKENIZER => $this->appConfig->getAppValueString(ConfigLexicon::ANALYZER_TOKENIZER),
			ConfigLexicon::ALLOW_SELF_SIGNED_CERT => $this->appConfig->getAppValueBool(ConfigLexicon::ALLOW_SELF_SIGNED_CERT),
		];
	}

	public function setConfig(array $save): void {
		$saved = [];
		foreach (array_keys($save) as $k) {
			switch ($k) {
				case ConfigLexicon::FIELDS_LIMIT:
					$this->appConfig->setAppValueInt($k, $save[$k]);
					break;

				case ConfigLexicon::ELASTIC_HOST:
				case ConfigLexicon::ELASTIC_INDEX:
				case ConfigLexicon::ANALYZER_TOKENIZER:
					$this->appConfig->setAppValueString($k, $save[$k]);
					break;

				case ConfigLexicon::ELASTIC_LOGGER_ENABLED:
				case ConfigLexicon::ALLOW_SELF_SIGNED_CERT:
					$this->appConfig->setAppValueBool($k, $save[$k]);
					break;

				default:
					continue 2;
			}
			$saved[] = $k;
		}

		if ($saved !== []) {
			$this->eventDispatcher->dispatchTyped(Operation::SettingsUpdated->event(
				'Elasticsearch platform settings were changed: %s',
				['keys' => implode(', ', $saved)],
			));
		}
	}

	public function getElasticIndex(): string {
		$index = $this->appConfig->getAppValueString(ConfigLexicon::ELASTIC_INDEX);
		if ($index === '') {
			throw new ConfigurationException('Your ElasticSearchPlatform is not configured properly');
		}

		return $index;
	}

	public function checkConfig(array $data): bool {
		return true;
	}
}
