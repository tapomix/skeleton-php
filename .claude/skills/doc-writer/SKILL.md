
---
name: doc-writer
description: Generate documentation (README, CHANGELOG) following best practices
allowed-tools: Read, Write, Edit, Glob, Grep, WebFetch
---

# Documentation Standards

When generating or editing documentation files, follow these standards.

---

## README / General Documentation

Follow **GitHub-flavored Markdown** syntax.

**File organization:**

- `README.md` - Main documentation at project root
- `docs/` - Additional documentation files (guides, tutorials, API docs, etc.)

### Headings

- Use `#` to `######` for hierarchy
- GitHub auto-generates anchors from headings (lowercase, spaces become `-`)

### Text Styling

| Style | Syntax |
| ----- | ------ |
| **Bold** | `**text**` |
| *Italic* | `*text*` |
| ~~Strikethrough~~ | `~~text~~` |
| `Code` | `` `code` `` |

### Links

- Inline: `[text](URL)`
- Section anchor: `[text](#section-name)`
- Relative paths: `./file.md` or `../folder/file.md`

### Code Blocks

Use triple backticks with language identifier:

````markdown
```yaml
key: value
```
````

For file paths, add a comment at the top:

````markdown
```yaml
// path/to/file.yaml
content: here
```
````

### Tables

**Syntax rules:**

- Header row followed by separator row with `|---|`
- Align columns with `:---` (left), `:---:` (center), `---:` (right)
- Keep consistent column widths for readability

```markdown
| Column 1 | Column 2 | Column 3 |
| -------- | :------: | -------: |
| Left     | Center   | Right    |
```

**Common mistakes to avoid:**

- Missing separator row
- Inconsistent number of columns
- Forgetting leading/trailing `|`

### Alerts / Callouts

Use GitHub's alert syntax for important information:

```markdown
> [!NOTE]
> Informational note.

> [!TIP]
> Helpful advice.

> [!IMPORTANT]
> Key information.

> [!WARNING]
> Potential issues.

> [!CAUTION]
> Dangerous actions.
```

**Multi-line alerts:** Each line must start with `>`

```markdown
> [!WARNING]
> First line of warning.
> Second line continues here.
```

### Lists

- Unordered: use `-` (preferred) or `*`
- Ordered: use `1.`, `2.`, etc.
- Nested: indent with 2 or 4 spaces consistently

### Other Elements

- **Task lists:** `- [ ]` (unchecked), `- [x]` (checked)
- **Quotes:** `> quoted text`
- **Horizontal rule:** `---`
- **Escape special chars:** use `\` before `*`, `_`, `` ` ``, etc.

---

## CHANGELOG

Follow **Keep a Changelog** format + **Semantic Versioning**.

### File Structure

```markdown
<!-- markdownlint-disable MD024 -->
# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased]

### Added
- New feature description

## [1.0.0] - 2024-01-15

### Added
- Initial release features

### Changed
- Modified behaviors

### Fixed
- Bug fixes

[Unreleased]: https://github.com/user/repo/compare/1.0.0...HEAD
[1.0.0]: https://github.com/user/repo/releases/tag/1.0.0
```

### Change Types

Use these sections (in this order, only if applicable):

| Section | Description |
| ------- | ----------- |
| `Added` | New features |
| `Changed` | Changes to existing functionality |
| `Deprecated` | Features to be removed in future |
| `Removed` | Removed features |
| `Fixed` | Bug fixes |
| `Security` | Vulnerability fixes |

### Version Format

Follow **Semantic Versioning** `MAJOR.MINOR.PATCH`:

| Increment | When |
| --------- | ---- |
| **MAJOR** | Incompatible API changes |
| **MINOR** | New backward-compatible features |
| **PATCH** | Backward-compatible bug fixes |

**Rules:**

- Start development at `0.1.0`
- Use `1.0.0` when API is stable/production-ready
- Versions `0.x.x` may have breaking changes at any time
- Date format: ISO 8601 `YYYY-MM-DD`

### Best Practices

- Keep `[Unreleased]` section at top for upcoming changes
- Omit `[Unreleased]` section if empty (no pending changes)
- Latest version comes first (reverse chronological)
- Write for humans, not machines (avoid commit dumps)
- Make versions and sections linkable
- Group identical change types together

---

## Quick Reference

When asked to generate documentation:

1. **README:** Use GitHub markdown, proper table syntax, alerts with `> [!TYPE]`
2. **CHANGELOG:** Follow keepachangelog structure, semver versioning, ISO dates
3. **Always:** Validate markdown syntax, especially tables and nested lists
