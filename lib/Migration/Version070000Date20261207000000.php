<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_Retention\Migration;

use OCP\Migration\Attributes\ColumnType;
use OCP\Migration\Attributes\ModifyColumn;
use OCP\Migration\BigIntMigration;

/**
 * Widen tag_id to hold system tag Snowflake IDs
 */
#[ModifyColumn(table: 'retention', name: 'tag_id', type: ColumnType::BIGINT, description: 'Store Snowflake IDs of system tags')]
class Version070000Date20261207000000 extends BigIntMigration {

	#[\Override]
	protected function getColumnsByTable(): array {
		return ['retention' => ['tag_id']];
	}
}
