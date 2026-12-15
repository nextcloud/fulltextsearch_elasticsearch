<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FullTextSearch_Elasticsearch\Tests\Unit\Service;

use OCA\FullTextSearch_Elasticsearch\AuditLog\AuditLogger;
use OCA\FullTextSearch_Elasticsearch\AuditLog\Operation;
use OCA\FullTextSearch_Elasticsearch\Service\ConfigService;
use OCP\AppFramework\Services\IAppConfig;
use PHPUnit\Framework\MockObject\MockObject;
use Test\TestCase;

class ConfigServiceTest extends TestCase {
	private AuditLogger&MockObject $auditLogger;
	private ConfigService $service;

	#[\Override]
	protected function setUp(): void {
		parent::setUp();

		$this->auditLogger = $this->createMock(AuditLogger::class);
		$this->service = new ConfigService(
			$this->createMock(IAppConfig::class),
			$this->auditLogger,
		);
	}

	public function testSetConfigLogsSavedKeys(): void {
		$this->auditLogger->expects($this->once())
			->method('log')
			->with(Operation::SettingsUpdated, 'Elasticsearch platform settings were changed: %s', ['keys' => 'elastic_host, fields_limit']);

		$this->service->setConfig(['elastic_host' => 'http://elastic:secret@es:9200', 'unknown' => 'x', 'fields_limit' => 5]);
	}

	public function testSetConfigWithoutKnownKeysLogsNothing(): void {
		$this->auditLogger->expects($this->never())->method('log');

		$this->service->setConfig(['unknown' => 'x']);
	}
}
