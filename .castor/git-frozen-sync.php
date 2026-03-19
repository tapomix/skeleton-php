<?php

/** Files synced from the infra remote — never modified in derived projects. */
return [
    '.castor/.env.castor.dist',
    '.castor/castor.php',
    '.castor/castor.composer.json',
    '.castor/castor.composer.lock',
    '.castor/git-frozen-sync.php',

    '.claude/skills/commit-message/',
    '.claude/skills/doc-writer/',
    '.claude/rules/documentation.md',
    '.claude/rules/language.md',

    '.devcontainer/devcontainer.json',

    '.docker/php/Dockerfile',
    '.docker/php/10-app-base.ini',
    '.docker/php/20-app-dev.ini',
    '.docker/php/20-app-prod.ini',

    '.editorconfig',
    '.dockerignore',
    '.env.dist',
    'compose.yaml',
    'compose.dev.yaml',
    'compose.prod.yaml',
    'LICENSE',
];
