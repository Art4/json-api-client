# json-api-client – Notes for agents

PHP library `art4/json-api-client`: validates and handles JSON API 1.0 request and response bodies. See `README.md` for goals and usage, `docs/` for the object documentation, `composer.json` for dependencies, namespace and PHP versions.

## PHP only in Docker

PHP, Composer and every PHP tool (PHPUnit, PHPStan, PHP CS Fixer, reuse) run **only in the Docker container, never on the host**. Use the service `php` from `docker-compose.yml`:

```
docker compose build
docker compose run --rm php composer install
docker compose run --rm php composer test
```

Locally there is one PHP version, 8.4 by default. Switch with `PHP_VERSION=8.1 docker compose build`, then `docker compose run --rm php composer install`. The matrix PHP 8.1 to 8.5 runs only in CI: do not run it locally. There is no `composer.lock` (`config.lock` is `false`), so every `composer install` resolves the dependencies fresh. The container runs as user 1000:1000; set `HOST_UID` and `HOST_GID` if yours differs.

`composer codestyle` **rewrites files**; `composer test` only checks. `composer bc-check` runs the Roave BC check against the last release tag (it is not part of `composer test`). The Composer scripts are the interface: look at `scripts` in `composer.json` instead of calling the tools directly.

## Compatibility

- The default branch is `v1.x`. It follows Semantic Versioning: no breaking changes. Deprecations are announced (CHANGELOG, `@deprecated`), never removed.
- Breaking changes (removing deprecated code, new native return types, issue #76) do not go to `v1.x`. They need their own branch; ask the human which one.
- JSON:API 1.1 support (issues #78, #90) happens on its own branch (draft pull request #96), not on `v1.x`.

## Git

No Claude attribution in commits (global rule).

Commits, pull requests, issues and docs are written in English.

Never commit on `v1.x`: every change goes on a branch, named `<issue-nr>-<short>` (without an issue just `<short>`), and reaches `v1.x` through a pull request.

## Pull requests

- Open a pull request against `v1.x`. It closes its ticket with `Closes #<n>`; a pull request that delivers only a part says "Part of #<n>" and what stays open.
- Run `composer test` (PHPStan, PHPUnit, code style as dry run) in Docker before opening it. The human merges, never the agent. Before it asks, every check is green: the PHPUnit matrix (PHP 8.1 to 8.5) in CI, code style, PHPStan and the Roave BC check (`composer bc-check` locally, the job in `.github/workflows/bc-check.yml` in CI). Wait for CI, then ask. Merges are merge commits, like in the existing history.
- **CHANGELOG**: a pull request adds its entry to `[Unreleased]` in `CHANGELOG.md` itself when the change concerns users of the library (public API, behaviour, supported PHP versions, deprecations, fixes). Use one line under *Added*, *Changed*, *Deprecated*, *Removed*, *Fixed* or *Security* ([Keep a Changelog](https://keepachangelog.com)). Changes to the development setup, CI and docs get no entry. The description says "CHANGELOG: entry added" or "CHANGELOG: none needed, because …".

## Licensing

The project follows REUSE. Every new file under `src/` and `tests/` carries an SPDX header like the existing files; `docker compose run --rm php composer reuse-lint` has to pass.

## Agent skills

### Issue tracker

Issues and specs live in GitHub Issues (`gh` CLI). See `docs/agents/issue-tracker.md`.

### Triage labels

Default vocabulary (`needs-triage`, `needs-info`, `ready-for-agent`, `ready-for-human`, `wontfix`). See `docs/agents/triage-labels.md`.

### Domain docs

Single-context: one `GLOSSARY.md` and `docs/adr/` in the repo root. See `docs/agents/domain.md`.
