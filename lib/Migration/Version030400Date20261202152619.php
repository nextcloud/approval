<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Approval\Migration;

use OCP\Migration\BigIntMigration;

/**
 * System tag and file IDs are snowflake (64-bit) on Nextcloud 36+.
 */
class Version030400Date20261202152619 extends BigIntMigration {

	/**
	 * @return array<string, list<string>>
	 */
	#[\Override]
	protected function getColumnsByTable() {
		return [
			'approval_rules' => [
				'tag_pending',
				'tag_approved',
				'tag_rejected',
			],
			'approval_activity' => [
				'file_id',
			],
		];
	}
}
