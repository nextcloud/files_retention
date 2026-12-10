<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_Retention\Tests\AuditLog;

use OCA\Files_Retention\AuditLog\Operation;
use PHPUnit\Framework\Attributes\DataProvider;
use Test\TestCase;

class OperationTest extends TestCase {
	public static function dataOperations(): array {
		return array_map(static fn (Operation $operation): array => [$operation], Operation::cases());
	}

	#[DataProvider('dataOperations')]
	public function testOperationIdFormat(Operation $operation): void {
		$this->assertMatchesRegularExpression('/^[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/', $operation->value);
		$this->assertStringStartsWith('files_retention.', $operation->value);
	}

	public function testEvent(): void {
		$event = Operation::RuleDeleted->event('Retention rule %s for tag %s was deleted', ['ruleId' => 3, 'tagId' => '7']);

		$this->assertSame('Retention rule %s for tag %s was deleted', $event->getLogMessage());
		$this->assertSame(['ruleId' => 3, 'tagId' => '7'], $event->getParameters());
		$this->assertSame(Operation::RuleDeleted->value, $event->getOperation());
		$this->assertFalse($event->getObfuscateParameters());
	}

	public function testEventReplacesNullParameters(): void {
		$event = Operation::FileExpired->event('File %s of user %s was deleted by retention rule %s', ['fileId' => null, 'owner' => null, 'ruleId' => 1]);

		$this->assertSame(['fileId' => '', 'owner' => '', 'ruleId' => 1], $event->getParameters());
	}
}
