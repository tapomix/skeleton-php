<!-- markdownlint-disable MD024 -->
# Changelog

All notable changes to this project will be documented in this file.

---

## [Unreleased]

### Added

- New feature description

## [1.2.0] - 2024-03-10

### Added

- User avatar upload with MIME validation
- Export orders to CSV

### Changed

- Invoice PDF now includes VAT breakdown

### Deprecated

- `GET /api/v1/orders` — use `/api/v2/orders` instead

## [1.1.0] - 2024-02-01

### Added

- Password reset flow via email

### Fixed

- Invoice total incorrect when discount applied
- Session not destroyed on logout

### Security

- Upgrade dependencies to patch CVE-2024-1234

## [1.0.0] - 2024-01-15

### Added

- Initial release: user authentication, order management, PDF invoicing

---

[Unreleased]: https://github.com/user/repo/compare/1.2.0...HEAD
[1.2.0]: https://github.com/user/repo/compare/1.1.0...1.2.0
[1.1.0]: https://github.com/user/repo/compare/1.0.0...1.1.0
[1.0.0]: https://github.com/user/repo/releases/tag/1.0.0

---

## About

This project follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html).  
The changelog format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).
