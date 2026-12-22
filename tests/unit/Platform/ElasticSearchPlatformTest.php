<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FullTextSearch_Elasticsearch\Tests\Unit\Platform;

use OCA\FullTextSearch\Exceptions\PlatformTemporaryException;
use OCA\FullTextSearch_Elasticsearch\Platform\ElasticSearchPlatform;
use OCA\FullTextSearch_Elasticsearch\Service\ConfigService;
use OCA\FullTextSearch_Elasticsearch\Service\IndexService;
use OCA\FullTextSearch_Elasticsearch\Service\SearchService;
use OCA\FullTextSearch_Elasticsearch\Vendor\Elastic\Elasticsearch\ClientBuilder;
use OCA\FullTextSearch_Elasticsearch\Vendor\Elastic\Transport\Exception\NoNodeAvailableException;
use OCA\FullTextSearch_Elasticsearch\Vendor8\Elastic\Elasticsearch\ClientBuilder as ClientBuilder8;
use OCA\FullTextSearch_Elasticsearch\Vendor8\Elastic\Transport\Exception\NoNodeAvailableException as NoNodeAvailableException8;
use OCP\AppFramework\Services\IAppConfig;
use OCP\FullTextSearch\Model\IIndex;
use OCP\FullTextSearch\Model\IIndexDocument;
use OCP\ICertificateManager;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Log\LoggerInterface;
use Test\TestCase;

class ElasticSearchPlatformTest extends TestCase {
	private IndexService&MockObject $indexService;
	private ElasticSearchPlatform $platform;

	#[\Override]
	protected function setUp(): void {
		parent::setUp();

		$this->indexService = $this->createMock(IndexService::class);
		$this->platform = new ElasticSearchPlatform(
			$this->createMock(IAppConfig::class),
			$this->createMock(ConfigService::class),
			$this->indexService,
			$this->createMock(SearchService::class),
			$this->createMock(ICertificateManager::class),
			$this->createMock(LoggerInterface::class),
		);
	}

	private function setClient(object $client): void {
		$property = new \ReflectionProperty(ElasticSearchPlatform::class, 'client');
		$property->setValue($this->platform, $client);
	}

	private function document(): IIndexDocument&MockObject {
		$document = $this->createMock(IIndexDocument::class);
		$document->method('getIndex')->willReturn($this->createMock(IIndex::class));
		return $document;
	}

	public static function clientProvider(): array {
		return [
			'Elasticsearch 9 client' => [false],
			'Elasticsearch 8 client' => [true],
		];
	}

	#[DataProvider('clientProvider')]
	public function testIndexDocumentThrowsTemporaryExceptionWhenNoNodeIsAvailable(bool $es8): void {
		if ($es8) {
			$this->setClient(ClientBuilder8::create()->setHosts(['http://127.0.0.1:1'])->build());
			$exception = new NoNodeAvailableException8('No alive nodes found in your cluster');
		} else {
			$this->setClient(ClientBuilder::create()->setHosts(['http://127.0.0.1:1'])->build());
			$exception = new NoNodeAvailableException('No alive nodes found in your cluster');
		}
		$this->indexService->method('indexDocument')->willThrowException($exception);

		$document = $this->document();
		$document->getIndex()->expects($this->never())->method('addError');

		$this->expectException(PlatformTemporaryException::class);
		$this->platform->indexDocument($document);
	}

	#[DataProvider('clientProvider')]
	public function testIndexDocumentRecordsOtherErrors(bool $es8): void {
		if ($es8) {
			$this->setClient(ClientBuilder8::create()->setHosts(['http://127.0.0.1:1'])->build());
		} else {
			$this->setClient(ClientBuilder::create()->setHosts(['http://127.0.0.1:1'])->build());
		}
		$this->indexService->method('indexDocument')->willThrowException(new \RuntimeException('boom'));

		$index = $this->createMock(IIndex::class);
		$index->expects($this->atLeastOnce())->method('addError');
		$document = $this->createMock(IIndexDocument::class);
		$document->method('getIndex')->willReturn($index);

		$this->platform->indexDocument($document);
	}
}
