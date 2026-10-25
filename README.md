<div align="center">

# ERPSchool

### School management platform

Manage organizations, campuses, students, attendance, gradebooks, timetables, fees, and reports in a single application.

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![Livewire](https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white)](https://livewire.laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)
[![Redis](https://img.shields.io/badge/Redis-DC382D?logo=redis&logoColor=white)](https://redis.io)
[![Node.js](https://img.shields.io/badge/Node.js-24-339933?logo=nodedotjs&logoColor=white)](https://nodejs.org)
[![Docker](https://img.shields.io/badge/Docker-Sail-2496ED?logo=docker&logoColor=white)](https://laravel.com/docs/sail)
[![License: MIT](https://img.shields.io/badge/License-MIT-2E7D32)](LICENSE)

[Features](#key-features) · [Documentation](#documentation) · [Requirements](#requirements) · [Quick start](#quick-start) · [Development](#development-checks) · [Contributing](#contributing-and-releases)

</div>

---

## Tech stack

| Layer | Technology |
|---|---|
| Language and framework | PHP 8.4.1+ · Laravel 13 |
| Frontend | Livewire 4 · Node.js 24 · npm |
| Database | MySQL 8 |
| Cache and queues | Redis |
| Local environment | Docker · Docker Compose · Laravel Sail (PHP 8.5) |
| Quality and testing tools | Laravel Pint · PHPStan · Laravel test suite · Composer audit · npm audit |
| CI | GitHub Actions (PHP 8.4 and 8.5, MySQL 8, Node.js 24) |

---

## Overview

**ERPSchool** is a school management application. It manages organizations and campuses, student records, academic calendars, attendance, gradebooks, timetables, fees, and reports. It also supports family access, student care, staff operations, programmes, facilities, boarding, and library records.

> **Status:** V3 is being prepared for release. This branch uses Laravel 13 and Livewire 4. V2 is deprecated, and V3 intentionally replaces its application structure and data model.

> **Breaking change: data loss when upgrading from V2.**
> The development migrations delete legacy academic records and remove schema columns. They do not automatically convert all V2 history. Selected JSON archives do not replace a full database backup.
> Do not run this as a routine in-place V2 update. Test a specific migration and recovery plan first.
> The destructive migrations cannot restore deleted data through rollback.
> Read [Updating](https://skuul.org/current/getting-started/updating#breaking-upgrade-effects) before migrating an existing installation.

## Key features

| Capability | Details |
|---|---|
| **Organizations and campuses** | Manage organizations and their campuses from a single installation. |
| **Student records** | Maintain student records and the academic calendar. |
| **Attendance** | Track student attendance. |
| **Gradebooks** | Record and manage grades with configurable grading scales. |
| **Timetables** | Build and manage class timetables. |
| **Fees** | Manage school fees. |
| **Reports** | Generate school reports. |
| **Family access** | Give families access to their children's information. |
| **Student care and staff operations** | Support student care workflows and staff operations. |
| **Programmes, facilities, boarding, library** | Manage programmes, facilities, boarding, and library records. |
| **Guided installer** | Browser installer for the administrator account, organization, and first campus; loads the required roles and permissions. |
| **School setup checklist** | Choose the school year, reporting periods, teaching approach, classes, and grading scales. |
| **Background jobs** | Queue worker and scheduler for background work. |
| **Backups and monitoring** | Backup and restore commands, plus operations guides for production. |

---

## Documentation

- Documentation site: [skuul.org](https://skuul.org/) (source: [yungifez/skuul.org](https://github.com/yungifez/skuul.org))
- Live demo: [demo.skuul.org](https://demo.skuul.org/)
- Guides cover installation, campus setup, user workflows, family access, operations, and developer reference.
- Use the **V3** guides for this branch. The V2 guides describe older releases.
- Before installing or updating a released version, read [What's new in V3](https://skuul.org/current/whats-new) and the [release notes](https://github.com/yungifez/skuul/releases).

---

## Requirements

- PHP 8.4.1 or later, as required by the locked packages. Sail uses PHP 8.5; CI tests PHP 8.4 and 8.5.
- Composer 2.
- Node.js 24 and npm, matching Sail and CI.
- MySQL 8 and Redis.
- Docker with Compose for local development with Sail.
- MySQL client tools for the backup and restore commands.

Use the committed dependency locks. Run `composer check-platform-reqs` in the target runtime to check its PHP version and extensions.

---

## Quick start

These commands use the current V3 development branch. Use a release tag when installing a published release.

**1. Clone the development branch**

```sh
git clone --branch modernization/domain-slices https://github.com/yungifez/skuul.git skuul
cd skuul
```

**2. Install the locked Composer dependencies** (PHP 8.4.1+ and Composer 2). Sail is available after this first install.

```sh
composer install --no-interaction --prefer-dist
```

**3. Copy the environment file.** The example uses `DB_DATABASE=skuul`. Keep `testing` for the test suite. Sail creates both databases on a new volume. Changing the database name on an existing volume does not create that database or grant access.

```sh
cp .env.example .env
```

**4. Start Sail and prepare the application**

```sh
vendor/bin/sail up -d
vendor/bin/sail composer check-platform-reqs
vendor/bin/sail npm ci
vendor/bin/sail npm run build
vendor/bin/sail artisan key:generate --no-interaction
vendor/bin/sail artisan migrate --no-interaction
vendor/bin/sail artisan db:seed --class=WorldSeeder --no-interaction
vendor/bin/sail artisan storage:link --no-interaction
vendor/bin/sail open
```

**5. Complete the browser installer.** Choose your administrator email and password, organization, and first campus. The installer loads the required roles and permissions. It does not use a default administrator password.

**6. Sign in and complete the school setup checklist.** Choose the school year, reporting periods, teaching approach, classes, and grading scales.

> Load demo data only in a disposable installation. Do not run the default database seeder against a production database.

### Background work

Run these commands in separate terminals:

```sh
vendor/bin/sail artisan queue:work --tries=3
vendor/bin/sail artisan schedule:work
```

### Production

See [Deployment](https://skuul.org/current/getting-started/deployment), [Updating](https://skuul.org/current/getting-started/updating), and [Backups and monitoring](https://skuul.org/current/operations) for production setup, updates, backups, restore checks, and monitoring.

---

## Development checks

Tests use the `testing` MySQL database and can replace its data. Keep local application data in a separate database.

- Use `.env.testing` for Artisan commands with `--env=testing`.
- Do not run tests in parallel against this shared database or bypass its test lock.
- Tests refuse cached application configuration because it can override the test database settings. If this check fails, run `vendor/bin/sail artisan config:clear` in your local development checkout.

```sh
vendor/bin/sail composer validate --strict
vendor/bin/sail composer check-platform-reqs
vendor/bin/sail bin pint --dirty --format agent
vendor/bin/sail artisan test --compact
vendor/bin/sail php vendor/bin/phpstan analyse --memory-limit=2G
vendor/bin/sail composer audit
vendor/bin/sail npm audit --audit-level=high
vendor/bin/sail npm run build
```

CI runs the full suite on PHP 8.4 and 8.5 with MySQL 8 and Node.js 24. It checks formatting, static analysis, dependency locks, platform requirements, and dependency security. It also verifies configuration, route, and view caching without development packages. The [Laravel tests workflow](.github/workflows/laravel-tests.yml) defines these checks.

Follow the project instructions in [AGENTS.md](AGENTS.md) and the rules in `.ai/rules` when changing code.

---

## Contributing and releases

Read [CONTRIBUTING.md](CONTRIBUTING.md) for test requirements, bug reports, documentation changes, and release preparation.

Open-source publication requires passing quality checks and clear breaking-change notes. Each operator must complete the deployment and recovery checks in [Backups and monitoring](https://skuul.org/current/operations) for their installation.

---

## License

Distributed under the **MIT License** — see [`LICENSE`](LICENSE) for details. The original project was inspired by [4jean/lavSMS](https://github.com/4jean/lavSMS).