<!--
  - SPDX-FileCopyrightText: 2017 Nextcloud GmbH and Nextcloud contributors
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->
# Full text search - Elasticsearch

[![REUSE status](https://api.reuse.software/badge/github.com/nextcloud/fulltextsearch_elasticsearch)](https://api.reuse.software/info/github.com/nextcloud/fulltextsearch_elasticsearch)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/nextcloud/fulltextsearch_elasticsearch/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/nextcloud/fulltextsearch_elasticsearch/?branch=master)

_Full text search - Elasticsearch_ is an extension to the _Full text search_ framework

It allows you to index your content into an Elasticsearch platform.

## Compatibility

- As of version 26.0.0 this app is only compatible with Elasticsearch 8


## Audit log

With the _Auditing / Logging_ app enabled, these actions are written to the audit log:

| Operation | Logged when |
|---|---|
| `fulltextsearch_elasticsearch.settings.updated` | Admin settings are saved, in the admin interface or with `occ fulltextsearch_elasticsearch:configure`; only the names of the saved keys are logged, never the values |

### Documentation

[Can be found on the Wiki](https://github.com/nextcloud/fulltextsearch_elasticsearch/wiki)

