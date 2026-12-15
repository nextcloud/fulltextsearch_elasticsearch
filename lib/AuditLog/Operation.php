<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FullTextSearch_Elasticsearch\AuditLog;

/**
 * Operations Full text search - Elasticsearch writes to the admin audit log, in the form `app.entity.action`
 *
 * The values are matched by log consumers (filters, alert rules, SIEM imports),
 * so changing one is a breaking change for them. Case names may be renamed.
 */
enum Operation: string {
	case SettingsUpdated = 'fulltextsearch_elasticsearch.settings.updated';

	/**
	 * Short description of when the operation is logged, used for the documentation
	 */
	public function description(): string {
		return match ($this) {
			self::SettingsUpdated => 'Admin settings were saved, in the admin interface or with occ fulltextsearch_elasticsearch:configure; only the names of the saved keys are logged, never the values',
		};
	}
}
