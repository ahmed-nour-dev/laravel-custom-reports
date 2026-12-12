# Changelog

All notable changes to this package are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package uses
[Semantic Versioning](https://semver.org/).

## [Unreleased]

## [0.3.0] - 2026-12-12

Upgrading from 0.2.x needs no code changes for apps on integer user ids (the default).

### Added

- Support for apps whose users and audience groups have UUID or ULID keys. Set `custom-reports.user_key_type` and `custom-reports.audience_key_type` to `uuid` or `ulid` (env `REPORTS_CUSTOM_USER_KEY_TYPE`, `REPORTS_CUSTOM_AUDIENCE_KEY_TYPE`) before running the migrations: every user column (owners, viewers, authors, pins) and `report_folder_shares.role_id` then get that type.
  - `Support\Users::id()` returns `int|string`, and the new `Users::is($storedId, $user)` compares a stored id with a user whatever the key type. `ReportAudience` and `SaveReportSubscription` take `list<int|string>` ids.
  - CI runs the whole suite a second time with UUID keys.
- `Contracts\ReportPdfRenderer`: how an export becomes PDF bytes, bound with `bindIf` to the dompdf default (`Services\DomPdfRenderer`). Bind your own to use another engine, for example one that shapes Arabic and lays out right-to-left, which dompdf cannot. `ReportPdfExporter` (now `readonly`, constructed by the container) renders through it, for both direct and background exports.

### Fixed

- With non-integer user ids, `Users::id()` cast them to `0`, so owners, viewers and pins were wrong (every report looked owned by everyone or no one).

## [0.2.1] - 2026-11-09

Upgrading from 0.2.0 needs no code changes.

### Fixed

- The `ReportRunFinished` notification is queued on `custom-reports.queue`, like the background run it reports on. It used the connection's default queue, so in an app whose workers listen only to the report queue, users never got the "run finished" notification, and scheduled sends never emailed anyone.

## [0.2.0] - 2026-11-09

Upgrading from 0.1.1 needs no code changes.

### Added

- Support for Laravel 10, 11 and 12, alongside 13 ([#10](https://github.com/ahmed-nour-dev/laravel-custom-reports/pull/10)). Models now name their factory with `newFactory()` instead of the Laravel 12+ `#[UseFactory]` attribute.
  - Laravel 10 and 11 are end-of-life, and Composer 2.9+ refuses to install their releases because of open security advisories. Apps still on them may need to allow that in Composer; it comes from the framework version, not from this package.

### Fixed

- `SendDueReportSubscriptions` sends each scheduled occurrence at most once ([#3](https://github.com/ahmed-nour-dev/laravel-custom-reports/issues/3)):
  - it claims a due schedule (moves `next_run_at` on, only if no one else has) before sending, so two overlapping scheduler runs no longer both send it;
  - an unexpected error partway through the recipients is reported instead of making the next tick send the earlier recipients again, every minute;
  - an error on one schedule no longer stops the schedules after it;
  - due schedules are paged by id, so a large batch no longer skips rows as they stop being due.

### Changed

- The README's scheduler example adds `withoutOverlapping()` and `onOneServer()`.
- CI runs the test suite on Laravel 10–13, each on the PHP versions it supports.

## [0.1.1] - 2026-11-08

No engine changes. Upgrading from 0.1.0 needs no code changes.

### Changed

- The package is now licensed under **MIT** (previously proprietary), with a `LICENSE` file.
- The README is rewritten to cover the whole engine:
  - every report format and feature;
  - the security model;
  - a full quick start;
  - a reference table for the report definition;
  - the formula syntax;
  - an API map of every Action and Query.
- Installing is now a plain `composer require`. The private-repository and path-repository setup instructions are removed.

### Added

- GitHub Actions CI:
  - the test suite on PHP 8.3, 8.4 and 8.5 against MySQL 8.4, plus PHP 8.5 against MariaDB 11.4;
  - Pint and PHPStan (level 8).
- `CLAUDE.md` with development commands and architecture notes.

## [0.1.0] - 2026-11-08

Initial release: the admin-defined report engine, extracted from the ECC app as a standalone
Laravel 13 package (PHP 8.3+, MySQL 8 or MariaDB).

### Added

- **Report types**, built by admins over the app's models:
  - a primary object with up to three child levels, including polymorphic children;
  - lookups up to five hops deep;
  - a sectioned field layout;
  - a development → deployed lifecycle, cloning and a preview;
  - auto-adding new fields;
  - an EXPLAIN check for joins missing an index.
- **Reportable sources** (`ReportableSource`, `Field`, `ChildLink`, `Lookup`): developers declare every field, child link and lookup admins may use.
- **Four report formats**: tabular, summary, matrix and joined (up to five summary blocks merged by a shared grouping).
- **Filters**:
  - 26 operators, including relative dates;
  - AND / OR / NOT filter logic;
  - "with / without related" filters and cross filters;
  - *all / mine / my team* scopes.
- **Grouping and totals**:
  - date groupings (day to year) and buckets;
  - aggregates (`sum`, `avg`, `min`, `max`, `count_distinct`);
  - Top N, and sorting groups by a total.
- **Formulas**: summary formulas (including `PARENTGROUPVAL` and `PREVGROUPVAL`), row formulas compiled to SQL, and conditional highlighting.
- **Charts**: bar, column, stacked bar, line, pie, donut, funnel, metric and gauge, plus dashboard pins (`RunsSavedReport`).
- **Exports and runs**:
  - CSV (escaped against formula injection) and PDF exports;
  - background runs on the `reports` queue, with notifications;
  - scheduled delivery by email, daily, weekly or monthly.
- **Folders** shared with the app's groups for view or edit access.
- **Contracts for the app's own rules**: `ReportVisibility`, `ReportPermissions` and `ReportAudience`, with permissive defaults the app's bindings replace.
- **Guardrails**: statement time limits on MySQL and MariaDB, and configurable caps on columns, filters, matrix cells, detail rows and export rows.
- `ReportException`, the base of every engine failure, with an HTTP status, a stable error code and context.

[Unreleased]: https://github.com/ahmed-nour-dev/laravel-custom-reports/compare/v0.3.0...HEAD
[0.3.0]: https://github.com/ahmed-nour-dev/laravel-custom-reports/compare/v0.2.1...v0.3.0
[0.2.1]: https://github.com/ahmed-nour-dev/laravel-custom-reports/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/ahmed-nour-dev/laravel-custom-reports/compare/v0.1.1...v0.2.0
[0.1.1]: https://github.com/ahmed-nour-dev/laravel-custom-reports/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/ahmed-nour-dev/laravel-custom-reports/releases/tag/v0.1.0
