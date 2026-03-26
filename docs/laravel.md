# Laravel

## Setup

### compose.override.yaml

**Minimal (no asset compilation):**

```yaml
// compose.override.yaml
services:
  # ...
  php:
    environment:
      APP_URL: https://${TRAEFIK_HOST}
      DB_URL: "pgsql://${DB_USER}:${DB_PASS}@pgsql:5432/${DB_NAME}?charset=${DB_CHARSET}"
      TRUSTED_PROXIES: "*"
```

If the project compiles assets with Vite, add the Node service — see [vite.md](vite.md).

### OPcache Preload (prod)

```ini
// .docker/php/30-app-prod-custom.ini
opcache.preload_user = app
opcache.preload = /app/code/bootstrap/cache/preload.php
```

Packages: [`appstract/laravel-opcache`](https://github.com/appstract/laravel-opcache), [`laragear/preload`](https://github.com/Laragear/Preload)

Reference: <https://laravel.com/docs/13.x/deployment#optimization>
