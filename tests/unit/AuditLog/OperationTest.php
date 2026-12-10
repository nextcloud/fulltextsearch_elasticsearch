<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FullTextSearch_Elasticsearch\Tests\Unit\AuditLog;

use OCA\FullTextSearch_Elasticsearch\AuditLog\Operation;
use PHPUnit\Framework\Attributes\DataProvider;
use Test\TestCase;

class OperationTest extends TestCase {
	public static function operations(): array {
		return array_map(static fn (Operation $operation): array => [$operation], Operation::cases());
	}

	#[DataProvider('operations')]
	public function testOperationIdMatchesFormat(Operation $operation): void {
		$this->assertMatchesRegularExpression('/^[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/', $operation->value);
	}

	public function testEventCarriesMessageParametersAndOperation(): void {
		$event = Operation::SettingsUpdated->event('Settings changed: %s', ['keys' => 'elastic_host']);

		$this->assertSame('Settings changed: %s', $event->getLogMessage());
		$this->assertSame(['keys' => 'elastic_host'], $event->getParameters());
		$this->assertFalse($event->getObfuscateParameters());
		$this->assertSame('fulltextsearch_elasticsearch.settings.updated', $event->getOperation());
	}

	public function testNullParameterBecomesEmptyString(): void {
		$event = Operation::SettingsUpdated->event('Settings changed: %s', ['keys' => null]);

		$this->assertSame(['keys' => ''], $event->getParameters());
	}
}
