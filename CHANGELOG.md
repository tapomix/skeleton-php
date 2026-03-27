<!-- markdownlint-disable MD024 -->
# Changelog

All notable changes to this project will be documented in this file.

---

## [0.1.2] - 2026-03-27

### Added

- Claude Code rule `collaboration.md` — sparring partner posture, intellectual honesty
- Claude Code skill `setup-infra` — improved framework installation steps
- Claude Code skill `doc-writer` — enforce short changelog entries

### Changed

- `castor-tasks` dependency updated to 0.3.3

### Fixed

- PostgreSQL service missing Linux capabilities

---

## [0.1.1] - 2026-03-26

### Added

- Claude Code skill `setup-infra` — full guided setup for new projects

## [0.1.0] - 2026-03-26

### Added

- FrankenPHP multi-stage Dockerfile (base / dev / build / prod)
- Docker Compose base, dev, and prod files
- PostgreSQL service
- PHP ini load order: `10-app-base.ini`, `20-app-{dev,prod}.ini`, `30-app-*-custom.ini`
- `.devcontainer/` configuration
- Castor automation via `tapomix/castor-tasks` package
- Claude Code rules: `language.md`, `documentation.md`, `php-standards.md`, `php-design.md`, `php-security.md`
- Claude Code skills: `commit-message`, `doc-writer`, `php-coding`, `symfony-coding`, `laravel-coding`

---

[0.1.2]: https://github.com/tapomix/skeleton-php/compare/0.1.1...0.1.2
[0.1.1]: https://github.com/tapomix/skeleton-php/compare/0.1.0...0.1.1
[0.1.0]: https://github.com/tapomix/skeleton-php/releases/tag/0.1.0

---

## About

This project follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html).
The changelog format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).
