# Symfony

## Setup

### compose.override.yaml

**Minimal (no asset compilation):**

```yaml
// compose.override.yaml
services:
  # ...
  php:
    environment:
      DATABASE_URL: "postgresql://${DB_USER}:${DB_PASS}@pgsql:5432/${DB_NAME}?serverVersion=${PG_VERSION}&charset=${DB_CHARSET}"
      SYMFONY_TRUSTED_PROXIES: "127.0.0.1,REMOTE_ADDR"
```

If the project compiles assets with Vite, add the Node service — see [vite.md](vite.md).

### OPcache Preload (prod)

```ini
// .docker/php/30-app-prod-custom.ini
opcache.preload_user = app
opcache.preload = /app/code/config/preload.php
```

Reference: <https://symfony.com/doc/current/performance.html>
