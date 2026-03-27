# Template — PHP Infrastructure

Common base for all PHP projects (Symfony, Laravel, plain PHP).
Contains only infrastructure, application code lives in a `code/` submodule.

## Stack

- **PHP**: FrankenPHP (embedded Caddy, multi-stage Dockerfile)
- **Database**: PostgreSQL (service `pgsql`)
- **Reverse proxy**: Traefik (*external*)
- **Automation**: Castor tasks with [tapomix/castor-tasks](https://github.com/tapomix/castor-tasks)

---

## New project

```bash
# 1. Clone the skeleton
git clone https://github.com/tapomix/skeleton-php.git <my-project>
cd <my-project>

# 2. Reset git history and set up remotes
rm -rf .git && git init .
git remote add infra https://github.com/tapomix/skeleton-php.git
git remote set-url --push infra DISABLED  # pull-only

# 3. Framework code (Symfony, Laravel, ...)
git submodule add <code-repo-url> code

# 4. Override files
cp .env.dist .env
cp .castor/.env.castor.dist .castor/.env.castor

# 5. Create compose.override.yaml — start with the minimal base below, then add what you need
touch compose.override.yaml

# 6. Install Castor tasks
castor castor:composer update

# 7. Start the containers
castor start
```

## Existing project

To integrate the skeleton into an already existing project repo:

```bash
# 1. Add the infra remote and fetch
git remote add infra https://github.com/tapomix/skeleton-php.git
git remote set-url --push infra DISABLED  # pull-only
git fetch infra

# 2. Merge the skeleton (unrelated histories)
git merge infra/main --allow-unrelated-histories

# 3. Resolve any conflicts, then continue from step 4 above
```

---

Then follow the framework-specific setup:

- **Symfony** → [docs/symfony.md](docs/symfony.md)
- **Laravel** → [docs/laravel.md](docs/laravel.md)

---

## Common setup

### Xdebug (dev)

In `.env`, uncomment:

```dotenv
XDEBUG_IDEKEY=${CONTAINER_NAME}
XDEBUG_PORT=9003
```

### Custom PHP ini

Create `.docker/php/30-app-dev-custom.ini` (dev) or `30-app-prod-custom.ini` (prod) when needed.
These files do not exist by default and are never overwritten by `infra:sync`.

---

## compose.override.yaml options

Build `compose.override.yaml` by picking the snippets you need from the sections below.

### Minimal base (always include)

```yaml
// compose.override.yaml
services:
  php:
    environment:
      CADDY_SERVER_EXTRA_DIRECTIVES: |
        header /* {
          -Server
        }
    labels:
      - "traefik.docker.network=${TRAEFIK_NET}"
```

### Framework env vars

- **Symfony** → [docs/symfony.md](docs/symfony.md#composeoverrideyaml)
- **Laravel** → [docs/laravel.md](docs/laravel.md#composeoverrideyaml)

### Storage path

Used when the app reads/writes files (uploads, exports, etc.):

```yaml
// compose.override.yaml
services:
  php:
    environment:
      STORAGE_PATH: /app/.storage   # dev (local volume)
      # STORAGE_PATH: /storage      # prod (external volume)
```

### PDF generation (Puppeteer)

Connect the `php` service to the `pdf-net` external network, then declare it at the root:

```yaml
// compose.override.yaml
services:
  php:
    networks:
      - pdf-net

networks:
  pdf-net:
    external: true
    name: ${PDF_NET}
```

Also **add** `PDF_NET=puppeteer` in `.env`.

### Expose PostgreSQL port to host

Useful for connecting a local DB client (TablePlus, DBeaver, etc.):

```yaml
// compose.override.yaml
services:
  pgsql:
    ports:
      - target: 5432
        published: ${DB_PORT}
        protocol: tcp
```

> [!NOTE]
> Use only in dev.

### Disable PostgreSQL

If the project uses SQLite or an external database:

```yaml
// compose.override.yaml
services:
  pgsql:
    profiles: [none]
```

### Replace PostgreSQL with MySQL

```yaml
// compose.override.yaml
services:
  pgsql:
    profiles: [none]
  mysql:
    image: mysql:8.4
    container_name: ${CONTAINER_NAME}-mysql
    environment: !reset
      MYSQL_DATABASE: ${DB_NAME}
      MYSQL_USER: ${DB_USER}
      MYSQL_PASSWORD: ${DB_PASS}
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASS}
      TZ: ${TZ}
    volumes:
      - .docker/db/data:/var/lib/mysql:rw
    networks:
      - app-net
```

---

## Updating the infra

```bash
castor infra:sync
```

---

## Frozen vs override files

The template splits files into two categories:

- **Frozen files** are owned by the template. The individual files listed by `infra:sync` must never be modified — they are overwritten without warning on each sync. However, you can freely **add new files** to frozen directories (extra rules, project-specific skills, a second devcontainer config, etc.): `infra:sync` only touches the files it knows about, never the directory as a whole.
- **Override files** are owned by the project. They are created once (from a `.dist` template or from scratch) and are never touched by `infra:sync`. All project-specific configuration lives here.

> [!IMPORTANT]
> Never modify a frozen file directly. If you need to change PHP configuration, use a `30-app-*-custom.ini` override file. If you need to change Docker Compose behavior, use `compose.override.yaml`.

| Frozen (do not modify) | Override (customize) |
| --- | --- |
| `compose.yaml` | `compose.override.yaml` |
| `compose.dev.yaml` | `.env` |
| `compose.prod.yaml` | `.gitignore` |
| `.docker/php/Dockerfile` | `.castor/.env.castor` |
| `.docker/php/10-app-base.ini` | `.docker/php/30-app-*-custom.ini` |
| `.docker/php/20-app-*.ini` | `CLAUDE.md` |
| `.devcontainer/` | |
| `.editorconfig`, `.dockerignore` | |
| `.castor/castor.php`, `castor.composer.json` | |
| `.claude/rules/`, `.claude/skills/` | |

---

## Claude Code integration

This skeleton ships with rules and skills for [Claude Code](https://claude.ai/code).

**Rules** (`.claude/rules/`) — always active, enforce project conventions:

| Rule | Scope |
| --- | --- |
| `language.md` | French communication, English code and docs |
| `php-standards.md` | Strict types, type hints, PHP 8+ features |
| `php-design.md` | SOLID, KISS, DRY, guard clauses, DTOs |
| `php-security.md` | SQL injection, XSS, passwords, file uploads, logging |
| `documentation.md` | Use Context7 for library docs lookups |
| `collaboration.md` | Sparring partner posture, intellectual honesty |

**Skills** (`.claude/skills/`) — loaded automatically when relevant:

| Skill | Trigger |
| --- | --- |
| `php-coding` | Writing or reviewing PHP code |
| `symfony-coding` | Working on a Symfony project |
| `laravel-coding` | Working on a Laravel project |
| `setup-infra` | Initializing a new project from the template |
| `commit-message` | `/commit-message` — writing git commits |
| `doc-writer` | `/doc-writer` — generating README or CHANGELOG |

---

## Structure

```tree
.
├── .castor/
│   ├── castor.php                 # imports castor-tasks (frozen)
│   ├── castor.app.php             # project-specific castor config (override)
│   ├── castor.composer.json       # castor-tasks dependency (frozen)
│   └── .env.castor.dist           # castor config template
├── .claude/
│   ├── rules/                     # always-active conventions (frozen)
│   └── skills/                    # on-demand coding patterns (frozen)
├── .devcontainer/
│   └── devcontainer.json          # VS Code / GitHub Codespaces config (frozen)
├── .docker/
│   └── php/
│       ├── Dockerfile             # multi-stage: base / dev / build / prod
│       ├── 10-app-base.ini        # frozen
│       ├── 20-app-dev.ini         # frozen
│       ├── 20-app-prod.ini        # frozen
│       └── 30-app-*-custom.ini    # create when needed (not versioned in template)
├── .storage/                      # file storage
├── code/                          # submodule — framework code
├── docs/
│   ├── symfony.md                 # Symfony setup
│   └── laravel.md                 # Laravel setup
├── .dockerignore
├── .editorconfig
├── .env                           # environment variables (override)
├── .env.dist                      # environment variables template (frozen)
├── .gitignore
├── CLAUDE.md                      # project context (override)
├── compose.yaml                   # minimal base (frozen)
├── compose.dev.yaml               # dev overrides (frozen)
├── compose.prod.yaml              # prod overrides (frozen)
└── compose.override.yaml          # project-specific overrides
```
