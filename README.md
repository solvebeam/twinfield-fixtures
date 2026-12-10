# twinfield-fixtures

[![Latest version on npm](https://img.shields.io/npm/v/@solvebeam/twinfield-fixtures)](https://www.npmjs.com/package/@solvebeam/twinfield-fixtures)
[![Latest version on Packagist](https://img.shields.io/packagist/v/solvebeam/twinfield-fixtures)](https://packagist.org/packages/solvebeam/twinfield-fixtures)
[![CI](https://img.shields.io/github/actions/workflow/status/solvebeam/twinfield-fixtures/ci.yml?branch=main&label=ci)](https://github.com/solvebeam/twinfield-fixtures/actions/workflows/ci.yml)
[![License](https://img.shields.io/github/license/solvebeam/twinfield-fixtures)](LICENSE)

**npm:** [@solvebeam/twinfield-fixtures](https://www.npmjs.com/package/@solvebeam/twinfield-fixtures) · **Packagist:** [solvebeam/twinfield-fixtures](https://packagist.org/packages/solvebeam/twinfield-fixtures) · **Changelog:** [CHANGELOG.md](CHANGELOG.md)

Anonymized responses of the Twinfield SOAP and REST APIs. The tests of the Twinfield SDKs replay them instead of
calling Twinfield:

- [twinfield-php](https://github.com/solvebeam/twinfield-php), via Composer: `solvebeam/twinfield-fixtures`
- [twinfield-js](https://github.com/solvebeam/twinfield-js), via npm: `@solvebeam/twinfield-fixtures`

Both SDKs test against the same responses, so a fix in a fixture reaches both.

## Contents

| Directory | What |
|---|---|
| `soap/` | Responses of the SOAP web services (XML), such as ProcessXml, the Finder and the Command & Query services. |
| `rest/` | Responses of the REST API (JSON). |

A file is named after the call, for example `soap/finder-offices-with-id-page-1.xml` or
`rest/customers-changes.json`. A call with more requests has a file per request: `…-2.xml`, `…-3.xml`, ….

## Use

PHP:

```sh
composer require --dev solvebeam/twinfield-fixtures
```

```php
use Composer\InstalledVersions;

$xml = file_get_contents(InstalledVersions::getInstallPath('solvebeam/twinfield-fixtures') . '/soap/office-read.xml');
```

JavaScript, with Vite or Vitest:

```sh
npm install --save-dev @solvebeam/twinfield-fixtures
```

```ts
import officeRead from '@solvebeam/twinfield-fixtures/soap/office-read.xml?raw';
```

## New fixtures

Fixtures are recorded with twinfield-php against a real company, and anonymized before they are committed. Clone this
repository next to twinfield-php, then in twinfield-php:

```sh
TWINFIELD_RECORD=1 composer test:live
composer twinfield:anonymize
git -C ../twinfield-fixtures diff
TWINFIELD_FIXTURES_DIR=../twinfield-fixtures composer test
```

The anonymizer keeps the structure and replaces every value with a fake value in the same format. Check the list of
kept values it prints before committing: a fixture must not contain real business data. See
[Fixtures from real responses](https://github.com/solvebeam/twinfield-php#fixtures-from-real-responses) in
twinfield-php.

`php bin/check.php` checks that `soap/` has only well-formed XML and `rest/` only valid JSON; the CI runs it.

## Versions

The SDKs depend on a version range, so a release must not break their tests unexpectedly:

- **Major:** a fixture is changed or removed.
- **Minor:** fixtures are added.
- **Patch:** no fixture changes, such as the README.

## Release

1. Set the version in `package.json` and add it to `CHANGELOG.md`.
2. Publish a GitHub release with the tag `v` + that version, for example `v1.1.0`.
3. Packagist reads the tag. The publish workflow stages the version on npm; approve it on npmjs.com or with
   `npm stage approve <stage-id>`.
4. Update the package in twinfield-php and twinfield-js.

## License

[MIT](LICENSE). The fixtures are responses of Twinfield, a product of Wolters Kluwer, with every business value
replaced by a fake value.
