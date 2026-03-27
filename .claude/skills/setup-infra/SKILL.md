---
name: setup-infra
description: Use when the user wants to set up or initialize a newly copied PHP infrastructure template (skeleton-php). Trigger on phrases like "setup le template", "setup l'infra", "initialise le projet", "configure le squelette", "on vient de copier le template", "setup the template we just copied". Guides through the full project setup: git initialization, env files, compose.override.yaml, code submodule, and Castor tasks.
user-invocable: false
---

# PHP Template Setup

This skill guides the complete setup of a newly copied `skeleton-php` infrastructure template.

The setup happens in two phases: **collect info** first, then **execute step by step**.

---

## Phase 1 — Collect information

Ask the user for the following. Group them in a single message to avoid back-and-forth:

**Required:**
- `CONTAINER_NAME` — project name, used as Docker container prefix (e.g. `my-app`)
- Framework — `laravel`, `symfony`, or `vanilla`
- Code repo URL — the git repository to add as `code/` submodule
- `TRAEFIK_HOST` — local URL (e.g. `my-app.docker.dev`)

**Confirm with defaults:**
- `APP_ENV` — default: `dev` (if yes, `DEV_NET=dev-tools` will be uncommented in `.env`)
- `PHP_VERSION` — default: `8.4`
- `PG_VERSION` — default: `18` (database is PostgreSQL)

**Optional feature:**
- PDF generation or screenshots needed? (with Puppeteer) — if yes, `PDF_NET` network must be added to `compose.override.yaml`

Once you have the answers, confirm the summary with the user before proceeding.

---

## Phase 2 — Execute step by step

Announce each step before executing it. Pause and report success/failure after each one.

### Step 1 — Git initialization

First, check the current git state:
```bash
git log --oneline -5 2>/dev/null || echo "no git repo"
git remote -v 2>/dev/null
```

Then ask the user how to handle the git history — present the three options clearly:

- **Reset** — wipe the existing history and start fresh (`rm -rf .git && git init`). Use this when the project is a clean copy of the template with no meaningful commits yet.
- **Keep** — preserve the existing history and just add the `infra` remote. Use this when the project already has its own commit history.
- **Skip** — do nothing with git for now.

Only proceed with the chosen option after explicit confirmation.

**If reset:**
Init the repo and configure the remote — the doc reset and the initial commit happen later (steps 4 and Final):
```bash
rm -rf .git
git init .
git remote add infra https://github.com/tapomix/skeleton-php.git
git remote set-url --push infra DISABLED
```

**If keep:**
`origin` is likely the skeleton-php remote (from the clone) — rename it to `infra` and disable its push:
```bash
git remote rename origin infra
git remote set-url --push infra DISABLED
```

### Step 2 — Environment files

Copy and fill `.env`:
```bash
cp .env.dist .env
```

Fill in the values collected in Phase 1:
- `CONTAINER_NAME=` → `CONTAINER_NAME=<value>`
- `TRAEFIK_HOST=${CONTAINER_NAME}.domain.ext` → `TRAEFIK_HOST=<value>`
- Adjust `PHP_VERSION` and `PG_VERSION` if the user changed the defaults
- If `APP_ENV=dev`, uncomment these lines (as indicated in `.env.dist`):
    - `# DEV_NET=dev-tools # dev-only`
    - `# VITE_PORT=5173 # default: 5173`
    - `# XDEBUG_IDEKEY=${CONTAINER_NAME}`
    - `# XDEBUG_PORT=9003 # default: 9003`
- Leave `DB_PASS`, `TZ`, and other values at their defaults

Copy and fill `.castor/.env.castor`:
```bash
cp .castor/.env.castor.dist .castor/.env.castor
```

Fill in:
- `APP_FRAMEWORK=vanilla` → `APP_FRAMEWORK=<laravel|symfony|vanilla>`
- `APP_NAME=${CONTAINER_NAME}` stays as-is (interpolated from `.env`)

### Step 3 — devcontainer.json

Edit `.devcontainer/devcontainer.json`:
- Replace `"name": "Dev"` with `"name": "<ucfirst(CONTAINER_NAME)>"` (e.g. `bank` → `Bank`)
- Uncomment the extensions block matching the chosen framework (symfony or laravel)
- Leave the other framework's block commented out

### Step 4 — compose.override.yaml

Read the local `README.md` to get the base `compose.override.yaml` snippet:
- Section: `compose.override.yaml` — base commune (mandatory, all frameworks)

Then merge the framework-specific part on top:
- **Laravel** → read `docs/laravel.md`, section `compose.override.yaml`
- **Symfony** → read `docs/symfony.md`, section `compose.override.yaml`
- **Vanilla** → nothing to add

**If PDF/screenshot generation is needed**, also uncomment `PDF_NET=puppeteer` in `.env` and append to `compose.override.yaml`:
```yaml
networks:
  puppeteer:
    name: ${PDF_NET}
    external: true
```
And add `networks: [puppeteer]` to the `php` service.

### Step 5 — PHP config files

Create `.docker/php/30-app-dev-custom.ini` and `.docker/php/30-app-prod-custom.ini` — these files are never overwritten by `infra:sync`.

`30-app-dev-custom.ini` — always create with just a comment header:
```ini
; project-specific PHP overrides for dev
```

`30-app-prod-custom.ini` — add OPcache preload path based on the framework:
- **Symfony** → read `docs/symfony.md`, section `OPcache Preload`
- **Laravel** → read `docs/laravel.md`, section `OPcache Preload`
- **Vanilla** → just a comment header

### Step 6 — Reset documentation

The `docs/` content has been used in steps 4 and 5 — it can now be safely cleared.

- **Git keep (existing project)** → the project already has its own doc. Skip.
- **Git reset** or **Git keep (fresh clone, project not started)** → clear the template docs:

```bash
rm -rf docs/
echo "# <CONTAINER_NAME>" > README.md
echo "# Changelog" > CHANGELOG.md
```

### Step 7 — Install Castor tasks

```bash
castor castor:composer update
```

### Commit 1 — Init commit (git reset only)

Capture the clean project state before adding the code submodule:

```bash
git add -A
git commit -m "Init commit from skeleton-php template"
```

Skip if git was **kept** or **skipped** in Step 1.

### Step 8 — Code submodule

```bash
git submodule add <code-repo-url> code
git submodule update --init --recursive
```

### Commit 2 — Submodule (git reset only)

```bash
git commit -m "[chore] create code submodule"
```

Skip if the code repo URL was not available (note it as a pending TODO instead).

### Step 9 — Framework install (Castor task)

**Prerequisites:** the Docker containers must be running (`castor start`).

Before running, ask the user two questions (group them in one message):

1. **Install type** — minimal (skeleton only, ideal for APIs) or full (`--full`, adds Twig, Doctrine, Security, Profiler for Symfony)?
2. **Framework version** — search the web for the latest stable version to suggest as default (e.g. `site:symfony.com/releases` or `packagist.org/packages/symfony/symfony`). Present it as the default, let the user override.

Then run the appropriate task:

- **Symfony** → `castor symfony:install [--full] [--symfony-version='^X.Y']`
- **Laravel** → `castor laravel:install [--full] [--laravel-version='^X.Y']`

Example:
```bash
castor symfony:install --full --symfony-version='^7.2'
```

### Final commit (git reset only)

If the framework install added or modified files, create a final commit:

```bash
git add -A
git commit -m "[chore] install <framework>"  # e.g. [chore] install symfony
```

Skip if git was **kept** or **skipped** in Step 1, or if the framework install produced no changes.

---

## Notes

- If the code repo URL is not available yet, skip step 8 and note it as a pending TODO.
- If `castor` is not installed, suggest: `curl -LSs https://castor.jolicode.com/install.sh | bash`
- After step 9, if Traefik is running, the app should be accessible at the configured `TRAEFIK_HOST`.
