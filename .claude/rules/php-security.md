# PHP Security

## Secrets

Never hardcode secrets, API keys, or credentials. Always use environment variables.

## SQL Injection

Always use parameterized queries or ORM query builders. Never concatenate user input into SQL strings.

## XSS

Always escape output. In Twig, never use `|raw` without a content purifier.

## Passwords

Always hash passwords with `password_hash()` ARGON2ID or the framework's dedicated hasher.
Never store or log plain-text passwords.

## File Uploads

Always validate MIME type and file size. Always generate a random filename; never trust the user-provided name.
Store uploaded files outside the web root when possible.

## Logging

Never log sensitive data: passwords, tokens, credit card numbers, personal data.
Log security events (failed logins, unauthorized access) with IP and user agent.

## Input Validation

Always validate and sanitize data at system boundaries (user input, external APIs).
