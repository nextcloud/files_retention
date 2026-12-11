<!--
  - SPDX-FileCopyrightText: 2016 Nextcloud GmbH and Nextcloud contributors
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->
# Nextcloud Files Retention App

[![REUSE status](https://api.reuse.software/badge/github.com/nextcloud/files_retention)](https://api.reuse.software/info/github.com/nextcloud/files_retention)

An app for Nextcloud to control automatic deletion of files after a given time.
Optionally the users can be informed the day before.

![admin settings](https://raw.githubusercontent.com/nextcloud/files_retention/master/screenshots/1.png)

Documentation: https://docs.nextcloud.com/server/stable/admin_manual/file_workflows/retention.html

## Audit log

On Nextcloud 36 and later the app writes these entries to the admin audit log (`admin_audit` app):

| Operation | Logged when |
|-----------|-------------|
| `files_retention.rule.created` | A retention rule was created for a tag |
| `files_retention.rule.deleted` | A retention rule was deleted, or removed because its tag was deleted |
| `files_retention.file.expired` | The background job deleted a file because its retention period expired |
