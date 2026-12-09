# Backward compatibility promise

> Confirmed by the maintainer on 2026-12-09. Two points are still open and marked **Open**; they are not part of the promise
> until they are settled.

This document is written for the users of `art4/json-api-client`: applications and libraries that require the package.

## 1. Who relies on this code

Applications and libraries that require `art4/json-api-client` through Composer (a published package on Packagist). They call
the classes, implement the interfaces, and inject their own classes through the factories (`docs/factory.md`, `docs/manager.md`).

## 2. Versioning

[Semantic Versioning 2](https://semver.org). Tags exist from `0.1` to `1.3.0`; the default branch `v1.x` carries the 1.x line.
The `CHANGELOG.md` follows [Keep a Changelog](https://keepachangelog.com).

## 3. What is covered

Everything in the namespace `Art4\JsonApiClient` that is not listed in section 4: the interfaces (`Accessable`, `Element`, `Factory`,
`Manager`, `Input\Input`, `Input\RequestInput`, `Serializer\Serializer`, `Exception\Exception`), the exception classes, `V1\Factory`
and the objects in `V1\` as documented in `docs/`, `Manager\ErrorAbortManager`, `Serializer\ArraySerializer`, `Helper\Parser` and
the input classes.

## 4. What is left out

- Classes, traits and abstract classes marked `@internal`: `Helper\RootAccessable`, `Helper\AccessableTrait`,
  `Helper\AbstractElement`, `Helper\AccessKey`, `Input\StringInputTrait`.
- The namespace `Art4\JsonApiClient\Tests` and everything under `tests/`.

**Open:** `docs/factory.md` shows a user class extending `AbstractElement`, which is `@internal`. Whether that is supported is
tracked in [#105](https://github.com/Art4/json-api-client/issues/105).

## 5. What a user may rely on

- 27 of the 40 classes in `src/` are `final` and are not meant to be extended. Replace them through the factories, not by inheritance.
- The interfaces in section 3 may be implemented by users.
- Adding a method to one of these interfaces, or changing a signature (for example adding a native return type), is a breaking
  change: it breaks the implementations of users.

## 6. What a release may contain

- **Major** (`2.0.0`): removal of deprecated code, new native return types and parameter types on the interfaces. The 1.0.0 release
  listed every removal as **BREAKING** in the changelog.
- **Minor and patch** (`1.x`): no breaking changes to what section 3 covers; additions, deprecations, fixes. Breaking changes
  happen only in a major version.
- **Dropping a PHP version is not a break.** Composer only installs a release on a PHP version it supports, so users on an older
  PHP keep their installed version until they upgrade PHP. A minor release may raise the minimum PHP version (1.3.0 dropped
  PHP 7.4 and 8.0).

## 7. Deprecation

A deprecation is announced in the `CHANGELOG.md` under *Deprecated*, with a `@deprecated` tag and, where the code is called at runtime,
a `trigger_error(…, E_USER_DEPRECATED)` (`Helper\AccessableTrait`, `V1\ResourceNull`). The text says which version removes it and what
to use instead.

## 8. How long a deprecated part survives

A deprecated part is removed at the earliest in the next major version, because breaking changes happen only in a major
version. There is no minimum time. Evidence: 0.10.0 (2018-11) announced the removals that 1.0.0 (2021-03) made.

## 9. Experimental parts

None found (no `@experimental`, no experimental namespace).

## 10. Exceptions to the promise

A security fix or a fix for a violation of the JSON:API specification counts as a bug fix. It may change behaviour in a minor or
patch release even where users relied on the faulty behaviour.

## 11. Supported versions

Only the latest release of the 1.x line is supported. There are no fixes for older releases.

## 12. Where changes are announced

`CHANGELOG.md` (*Deprecated*, *Removed*, *Changed*) and the upgrade section of `README.md`.

## 13. Other surfaces

The package has no console command, HTTP API or configuration file. **Open:** Which parsing behaviour counts as covered, and what JSON:API 1.1 support (issues #78, #90) changes about it, is decided
together with the 1.1 work.

## 14. How the promise is checked

`tests/BC` holds tests for the interfaces. The CI runs PHPUnit, PHPStan and the code-style check. The job `BC check (Roave)`
(`.github/workflows/bc-check.yml`) compares the public API with the last release tag using the
[Roave BackwardCompatibilityCheck](https://github.com/Roave/BackwardCompatibilityCheck); it skips what is marked `@internal`.
Locally, `composer bc-check` runs it in the Docker container; it is not part of `composer test`.
