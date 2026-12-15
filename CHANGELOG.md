# Changelog

## 8.0.0 - TBD

### Changed

* Bumped the minimum PHP version to 8.4; supported versions are 8.4 and 8.5 by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* Bumped `dotkernel/dot-cache` to `^5.0`, `dotkernel/dot-cli` to `^4.0`, `dotkernel/dot-data-fixtures` to `^2.0`, `dotkernel/dot-dependency-injection` to `^2.0`, `dotkernel/dot-errorhandler` to `^6.0`, `dotkernel/dot-mail` to `^6.0`, `dotkernel/dot-response-header` to `^4.0` and `dotkernel/dot-router` to `^2.0` by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* Bumped `symfony/filesystem`, `symfony/var-exporter` and `symfony/var-dumper` to `^8.2`, `zircote/swagger-php` to `^7.15`, `roave/psr-container-doctrine` to `^6.3` and `dotkernel/dot-maker` to `^3.0` by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* The error logger uses `dotkernel/dot-log` 6: `dot-log.default_logger` is registered with `LoggerFactory`, and the filter and the writer use `level` by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* `MailService` and `config/cli-config.php` use `Psr\Log\LoggerInterface` by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* The mail services are registered by `dotkernel/dot-mail`; the mail configuration uses the `dot_mail.services` layout by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* `bin/generate-openapi.php` builds in classic mode for `zircote/swagger-php` 7 by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* The CLI commands store their name in `public const string DEFAULT_NAME` and use it in `#[AsCommand]` by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* PHPUnit fails on deprecations, notices, warnings and risky tests by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* GitHub workflows run PHP 8.4 and 8.5, code coverage runs on PHP 8.5 only, and the Qodana workflow runs on `8.0` by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* Moved the authentication configuration to `config/autoload/authentication.global.php` by [@bidi47](https://github.com/bidi47) in [#577](https://github.com/dotkernel/api/pull/577)
* Added the Doctrine cache and the persistent connection settings to `config/autoload/local.php.dist` by [@bidi47](https://github.com/bidi47) in [#584](https://github.com/dotkernel/api/pull/584)
* Issue [#597](https://github.com/dotkernel/api/issues/597): Improved the PHPStan `tmpDir` configuration and removed an unnecessary `RouteResult` from the tests by [@OStefan2001](https://github.com/OStefan2001) in [#598](https://github.com/dotkernel/api/pull/598)
* Update dependency `boundwize/structarmed` to `^0.20.0`, `^0.21.0` and `^0.22.0` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#579](https://github.com/dotkernel/api/pull/579), [#580](https://github.com/dotkernel/api/pull/580) and [#590](https://github.com/dotkernel/api/pull/590)
* Update `JetBrains/qodana-action` action to `v2026.2.4`, `v2026.3.1` and `v2026.3.2` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#587](https://github.com/dotkernel/api/pull/587), [#589](https://github.com/dotkernel/api/pull/589) and [#595](https://github.com/dotkernel/api/pull/595)

### Added

* `dotkernel/dot-log`, `laminas/laminas-diactoros` and `psr/log` as direct requirements by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* Tests for the logger and mail services in the container, the mail failure path, the OpenAPI build and the avatar upload folder by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)

### Deprecated

* Nothing

### Removed

* Support for PHP 8.3 by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* The `dot-mail` abstract factory registrations from `Core\App\ConfigProvider` by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* `Dot\Log\ConfigProvider` from `config/config.php`; it registers nothing in `dotkernel/dot-log` 6 by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* The static `$defaultName` property of `AdminCreateCommand`, `RouteListCommand` and `TokenGenerateCommand`; use `DEFAULT_NAME` by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)

### Fixed

* Issue [#585](https://github.com/dotkernel/api/issues/585): `OAuthAccessToken::$userId` column length is now 191 by [@Howriq](https://github.com/Howriq) in [#586](https://github.com/dotkernel/api/pull/586)
* Saving an avatar failed with a `TypeError` when `public/uploads/user` did not exist; the folder is now created by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* README names `config/autoload/mail.local.php` as the mail configuration file by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)
* The Qodana workflow used an empty cache key by [@bidi47](https://github.com/bidi47) in [#TBD](https://github.com/dotkernel/api/pull/TBD)

## 7.2.0 - 2026-10-22

### Changed

* Issue [#543](https://github.com/dotkernel/api/issues/543): `RuntimeException` and `SunsetException` return `500` instead of `400` and `401`, and `ErrorReportService` throws `ForbiddenException` (`403`) when error reporting is not enabled by [@bidi47](https://github.com/bidi47) in [#567](https://github.com/dotkernel/api/pull/567)
* Issue [#556](https://github.com/dotkernel/api/issues/556): A resource whose `ResourceDeprecation` sunset date has been reached returns `410 Gone` instead of being executed by [@bidi47](https://github.com/bidi47) in [#570](https://github.com/dotkernel/api/pull/570)

### Added

* Issue [#564](https://github.com/dotkernel/api/issues/564): Added an explicit `operationId` to every OpenAPI operation and a test that fails on a missing or duplicate id; requires `zircote/swagger-php` `^6.4.0` by [@bidi47](https://github.com/bidi47) in [#566](https://github.com/dotkernel/api/pull/566)

### Deprecated

* Nothing

### Removed

* Issue [#561](https://github.com/dotkernel/api/issues/561): Removed the `ResourceDeprecation` attribute from `GetIndexResourceHandler`, so `GET /` no longer returns the `Sunset` and `Link` headers by [@alexmerlin](https://github.com/alexmerlin) in [#565](https://github.com/dotkernel/api/pull/565)

### Fixed

* Nothing

## 7.1.1 - 2026-10-08

### Changed

* Update `JetBrains/qodana-action` action to `v2026.2.0` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#532](https://github.com/dotkernel/api/pull/532)
* Clarify in `config/autoload/cors.local.php.dist` how to restrict the allowed origins by [@arhimede](https://github.com/arhimede) in [#536](https://github.com/dotkernel/api/pull/536)
* Issue [#535](https://github.com/dotkernel/api/issues/535): Added class constant type declarations and the `SlevomatCodingStandard.TypeHints.ClassConstantTypeHint` rule by [@SergiuBota1](https://github.com/SergiuBota1) in [#537](https://github.com/dotkernel/api/pull/537)
* Issue [#538](https://github.com/dotkernel/api/issues/538): Updated README with a password warning for the fixtures by [@bidi47](https://github.com/bidi47) in [#540](https://github.com/dotkernel/api/pull/540)
* Updated README to reflect the application purpose by [@bidi47](https://github.com/bidi47) in [#541](https://github.com/dotkernel/api/pull/541)
* Update `JetBrains/qodana-action` action to `v2026.2.1` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#542](https://github.com/dotkernel/api/pull/542)
* Issue [#545](https://github.com/dotkernel/api/issues/545): Moved the OpenAPI root attributes into `OA\OpenApi` by [@dq042000](https://github.com/dq042000) in [#551](https://github.com/dotkernel/api/pull/551)
* Update dependency `boundwize/structarmed` to `^0.18.0` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#554](https://github.com/dotkernel/api/pull/554)
* Update `JetBrains/qodana-action` action to `v2026.2.2` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#557](https://github.com/dotkernel/api/pull/557)
* Update dependency `boundwize/structarmed` to `^0.19.0` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#562](https://github.com/dotkernel/api/pull/562)

### Added

* Use `boundwize/structarmed` for architecture checks on QA, with the `structarmed.php` architecture file by [@samsonasik](https://github.com/samsonasik) in [#553](https://github.com/dotkernel/api/pull/553)
* Issue [#558](https://github.com/dotkernel/api/issues/558): Added `bin/generate-openapi.php`, the `composer openapi` script and `config/autoload/openapi.global.php` to generate the OpenAPI document from configuration by [@alexmerlin](https://github.com/alexmerlin) in [#560](https://github.com/dotkernel/api/pull/560)

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Issue [#546](https://github.com/dotkernel/api/issues/546): Documented the recover-account endpoint at its registered path `/user/account/recover` by [@dq042000](https://github.com/dq042000) in [#550](https://github.com/dotkernel/api/pull/550)

## 7.1.0 - 2026-07-21

### Changed

* Issue [#493](https://github.com/dotkernel/api/issues/493): Bump `dotkernel/dot-maker` to version `2.x` by [@alexmerlin](https://github.com/alexmerlin) in [#494](https://github.com/dotkernel/api/pull/494)
* Issue [#508](https://github.com/dotkernel/api/issues/508): Upgraded mezzio-oauth2 to version 3 by [@pinclau](https://github.com/pinclau) in [#511](https://github.com/dotkernel/api/pull/511)
* Issue [#509](https://github.com/dotkernel/api/issues/509): Bump `phpunit/phpunit` to `v12.5.23` by [@SergiuBota1](https://github.com/SergiuBota1) in [#510](https://github.com/dotkernel/api/pull/510)
* Update PostgreSQL host configuration by [@arhimede](https://github.com/arhimede) in [#465](https://github.com/dotkernel/api/pull/465)
* Update API version in README example by [@alexmerlin](https://github.com/alexmerlin) in [#473](https://github.com/dotkernel/api/pull/473)
* Core Sync by [@alexmerlin](https://github.com/alexmerlin) in [#486](https://github.com/dotkernel/api/pull/486)
* Update branch for `Qodana` workflow to `7.0` by [@alexmerlin](https://github.com/alexmerlin) in [#491](https://github.com/dotkernel/api/pull/491)
* Update `Qodana` action version to `v2025.3` by [@arhimede](https://github.com/arhimede) in [#500](https://github.com/dotkernel/api/pull/500)
* Update `actions/cache` action to `v5` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#517](https://github.com/dotkernel/api/pull/517)
* Update `actions/checkout` action to `v6` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#518](https://github.com/dotkernel/api/pull/518)
* Update `codecov/codecov-action` action to `v6` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#520](https://github.com/dotkernel/api/pull/520)
* Update dependency `zircote/swagger-php` to `v6` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#522](https://github.com/dotkernel/api/pull/522)
* Update `JetBrains/qodana-action` action to `v2026` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#523](https://github.com/dotkernel/api/pull/523)
* Update `codecov/codecov-action` action to `v7` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#526](https://github.com/dotkernel/api/pull/526)
* Update `JetBrains/qodana-action` action to `v2026.1.3` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#527](https://github.com/dotkernel/api/pull/527)
* Update `actions/checkout` action to `v7` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#528](https://github.com/dotkernel/api/pull/528)
* Update `actions/cache` action to `v6` by [@renovate\[bot\]](https://github.com/apps/renovate) in [#530](https://github.com/dotkernel/api/pull/530)

### Added

* Issue [#474](https://github.com/dotkernel/api/issues/474): Throw `BadException` on `MalformedRequestBodyException` by [@alexmerlin](https://github.com/alexmerlin) in [#476](https://github.com/dotkernel/api/pull/476)
* Issue [#481](https://github.com/dotkernel/api/issues/481): Require `symfony/var-exporter` to keep LazyGhost support by [@alexmerlin](https://github.com/alexmerlin) in [#485](https://github.com/dotkernel/api/pull/485)
* Issue [#488](https://github.com/dotkernel/api/issues/488): Added security headers by [@alexmerlin](https://github.com/alexmerlin) in [#490](https://github.com/dotkernel/api/pull/490)
* Issue [#503](https://github.com/dotkernel/api/issues/503): OAuth2 token invalidated on Composer install/update by [@alexmerlin](https://github.com/alexmerlin) in [#506](https://github.com/dotkernel/api/pull/506)
* Issue [#512](https://github.com/dotkernel/api/issues/512): Implemented `browsecap` by [@SergiuBota1](https://github.com/SergiuBota1) in [#513](https://github.com/dotkernel/api/pull/513)
* Issue [#514](https://github.com/dotkernel/api/issues/514): Added Bruno collection, updated readme by [@bidi47](https://github.com/bidi47) in [#516](https://github.com/dotkernel/api/pull/516)
* Configure Renovate by [@renovate\[bot\]](https://github.com/apps/renovate) in [#515](https://github.com/dotkernel/api/pull/515)

### Deprecated

* Nothing

### Removed

* Issue [#497](https://github.com/dotkernel/api/issues/497): Remove `config/autoload/mail.global.php` by [@alexmerlin](https://github.com/alexmerlin) in [#499](https://github.com/dotkernel/api/pull/499)
* Issue [#509](https://github.com/dotkernel/api/issues/509): Removed PHP `8.2` support by [@SergiuBota1](https://github.com/SergiuBota1) in [#510](https://github.com/dotkernel/api/pull/510)

### Fixed

* Issue [#509](https://github.com/dotkernel/api/issues/509): Fixed PHPUnit notices caused by mock objects without expectations configured by [@SergiuBota1](https://github.com/SergiuBota1) in [#510](https://github.com/dotkernel/api/pull/510)
* Issue [#509](https://github.com/dotkernel/api/issues/509): Fixed PHPUnit deprecation warnings caused by using `with()` on test stubs by [@SergiuBota1](https://github.com/SergiuBota1) in [#510](https://github.com/dotkernel/api/pull/510)

## 7.0.0 - 2025-11-26

### Changed

* Issue [#471](https://github.com/dotkernel/api/issues/471): Clarify instructions regarding multiple connections in `config/autoload/local.php.dist` by [@alexmerlin](https://github.com/alexmerlin) in [#472](https://github.com/dotkernel/api/pull/472)
* updated readme, oss by [@bidi47](https://github.com/bidi47) in [#461](https://github.com/dotkernel/api/pull/461)

### Added

* Issue [#453](https://github.com/dotkernel/api/issues/453): Use native UUIDs in database via ramsey/uuid by [@alexmerlin](https://github.com/alexmerlin) in [#456](https://github.com/dotkernel/api/pull/456)
* Issue [#430](https://github.com/dotkernel/api/issues/430): PostgreSQL implementation by [@alexmerlin](https://github.com/alexmerlin) in [#462](https://github.com/dotkernel/api/pull/462)

### Deprecated

* Nothing

### Removed

* Issue [#468](https://github.com/dotkernel/api/issues/468): Remove `MethodDeprecation` implementation by [@alexmerlin](https://github.com/alexmerlin) in [#470](https://github.com/dotkernel/api/pull/470)

### Fixed

* Nothing

## 6.1.0 - 2025-11-10

### Changed

* Update README for clarity and badge links by [@arhimede](https://github.com/arhimede) in [#447](https://github.com/dotkernel/api/pull/447)

### Added

* Issue [#435](https://github.com/dotkernel/api/issues/435): Implement `dotkernel/dot-maker` in dev mode by [@alexmerlin](https://github.com/alexmerlin) in [#436](https://github.com/dotkernel/api/pull/436)
* Issue [#445](https://github.com/dotkernel/api/issues/445): Added `.laminas-ci.json` by [@alexmerlin](https://github.com/alexmerlin) in [#446](https://github.com/dotkernel/api/pull/446)
* Issue [#449](https://github.com/dotkernel/api/issues/449): Implemented Doctrine table prefixes by [@alexmerlin](https://github.com/alexmerlin) in [#452](https://github.com/dotkernel/api/pull/452)
* Issue [#450](https://github.com/dotkernel/api/issues/450): Add PHP 8.4 & 8.5 support by [@alexmerlin](https://github.com/alexmerlin) in [#454](https://github.com/dotkernel/api/pull/454)

### Deprecated

* Nothing

### Removed

* Issue [#438](https://github.com/dotkernel/api/issues/438): Removed migration file by [@alexmerlin](https://github.com/alexmerlin) in [#439](https://github.com/dotkernel/api/pull/439)
* Issue [#445](https://github.com/dotkernel/api/issues/445): Removed `.laminas-ci/pre-run.sh` by [@alexmerlin](https://github.com/alexmerlin) in [#446](https://github.com/dotkernel/api/pull/446)

### Fixed

* fix(entity): explicitly set userId to null in OAuthAccessToken constructor by [@dq042000](https://github.com/dq042000) in [#437](https://github.com/dotkernel/api/pull/437)

## 6.0.0 - 2025-06-05

### Changed

* Issue [#330](https://github.com/dotkernel/api/issues/330): Move common logic to `Core` module by [@alexmerlin](https://github.com/alexmerlin) in [#358](https://github.com/dotkernel/api/pull/358)
* Issue [#384](https://github.com/dotkernel/api/issues/384): Refactored handlers by [@alexmerlin](https://github.com/alexmerlin) in [#385](https://github.com/dotkernel/api/pull/385)
* Issue [#388](https://github.com/dotkernel/api/issues/388): Inject `InputFilter`s in handlers by [@alexmerlin](https://github.com/alexmerlin) in [#389](https://github.com/dotkernel/api/pull/389)
* Issue [#394](https://github.com/dotkernel/api/issues/394): Service refactoring by [@alexmerlin](https://github.com/alexmerlin) in [#396](https://github.com/dotkernel/api/pull/396)
* Issue [#392](https://github.com/dotkernel/api/issues/392): Refresh Postman documentation by [@Howriq](https://github.com/Howriq) in [#400](https://github.com/dotkernel/api/pull/400)
* Issue [#397](https://github.com/dotkernel/api/issues/397): Autogenerate `OAuth2` keys when cloning the project by [@alexmerlin](https://github.com/alexmerlin) in [#398](https://github.com/dotkernel/api/pull/398)
* Issue [#399](https://github.com/dotkernel/api/issues/399): Merge `Admin.Core` into `API.Core` by [@alexmerlin](https://github.com/alexmerlin) in [#401](https://github.com/dotkernel/api/pull/401)
* Issue [#411](https://github.com/dotkernel/api/issues/411): Updated logic in `ContentNegotiationMiddleware` by [@alexmerlin](https://github.com/alexmerlin) in [#413](https://github.com/dotkernel/api/pull/413)
* Issue [#414](https://github.com/dotkernel/api/issues/414): Replaced `Twig` with custom templating solution by [@alexmerlin](https://github.com/alexmerlin) in [#419](https://github.com/dotkernel/api/pull/419)
* Issue [#415](https://github.com/dotkernel/api/issues/415): Increased `PHPStan` level to `8` by [@alexmerlin](https://github.com/alexmerlin) in [#421](https://github.com/dotkernel/api/pull/421)
* Issue [#426](https://github.com/dotkernel/api/issues/426): Switch from `UUID4` to `UUID7` by [@alexmerlin](https://github.com/alexmerlin) in [#427](https://github.com/dotkernel/api/pull/427)
* Update pre-run.sh by [@alexmerlin](https://github.com/alexmerlin) in [#404](https://github.com/dotkernel/api/pull/404)
* Update `GetIndexResourceHandler.php` by [@alexmerlin](https://github.com/alexmerlin) in [#408](https://github.com/dotkernel/api/pull/408)
* Update local.php.dist by [@arhimede](https://github.com/arhimede) in [#409](https://github.com/dotkernel/api/pull/409)
* Update qodana_code_quality.yml by [@arhimede](https://github.com/arhimede) in [#416](https://github.com/dotkernel/api/pull/416)

### Added

* Issue [#292](https://github.com/dotkernel/api/issues/292): GHA for database validation by [@MarioRadu](https://github.com/MarioRadu) in [#380](https://github.com/dotkernel/api/pull/380)
* Issue [#314](https://github.com/dotkernel/api/issues/314): Implemented `mezzio/mezzio-problem-details` by [@alexmerlin](https://github.com/alexmerlin) in [#402](https://github.com/dotkernel/api/pull/402)
* Issue [#383](https://github.com/dotkernel/api/issues/383): Implemented route grouping by [@alexmerlin](https://github.com/alexmerlin) in [#391](https://github.com/dotkernel/api/pull/391)
* Issue [#390](https://github.com/dotkernel/api/issues/390): Implemented `ResourceProviderMiddleware` and added `ResourceGuardInterface` by [@alexmerlin](https://github.com/alexmerlin) in [#403](https://github.com/dotkernel/api/pull/403)
* Add documentation links by [@arhimede](https://github.com/arhimede) in [#382](https://github.com/dotkernel/api/pull/382)

### Deprecated

* Nothing

### Removed

* Issue [#414](https://github.com/dotkernel/api/issues/414): Removed `Twig` integration by [@alexmerlin](https://github.com/alexmerlin) in [#419](https://github.com/dotkernel/api/pull/419)
* Issue [#417](https://github.com/dotkernel/api/issues/417): `AuthenticationMiddleware` no longer extends `AuthenticationMiddleware` from `mezzio/mezzio-authentication` by [@alexmerlin](https://github.com/alexmerlin) in [#418](https://github.com/dotkernel/api/pull/418)

### Fixed

* Issue [#410](https://github.com/dotkernel/api/issues/410): Fixed error handling by [@alexmerlin](https://github.com/alexmerlin) in [#412](https://github.com/dotkernel/api/pull/412)
* Issue [#422](https://github.com/dotkernel/api/issues/422): Split the `/security/token` endpoint into two separate endpoints by [@alexmerlin](https://github.com/alexmerlin) in [#423](https://github.com/dotkernel/api/pull/423)
* Core sync by [@alexmerlin](https://github.com/alexmerlin) in [#425](https://github.com/dotkernel/api/pull/425)

## 5.3.0 - 2025-01-08

### Changed

* Issue [#352](https://github.com/dotkernel/api/issues/352): Updated PHPStan memory limit by [@bidi47](https://github.com/bidi47) in [#353](https://github.com/dotkernel/api/pull/353)
* Issue [#360](https://github.com/dotkernel/api/issues/360): Restricted `Qodana` to supported PHP versions by [@alexmerlin](https://github.com/alexmerlin) in [#361](https://github.com/dotkernel/api/pull/361)
* Issue [#366](https://github.com/dotkernel/api/issues/366): Updated laminas/laminas-coding-standard to latest version by [@MarioRadu](https://github.com/MarioRadu) in [#367](https://github.com/dotkernel/api/pull/367)
* Issue [#362](https://github.com/dotkernel/api/issues/362): Updated user status, removed isDeleted by [@bidi47](https://github.com/bidi47) in [#359](https://github.com/dotkernel/api/pull/359)
* Issue [#355](https://github.com/dotkernel/api/issues/355): Upgraded to dotkernel/dot-mail 5.0 by [@MarioRadu](https://github.com/MarioRadu) in [#368](https://github.com/dotkernel/api/pull/368)
* Issue [#374](https://github.com/dotkernel/api/issues/374): Updated anonymization by [@bidi47](https://github.com/bidi47) in [#375](https://github.com/dotkernel/api/pull/375)
* Issue [#374](https://github.com/dotkernel/api/issues/372): Ignore development files on production env by [@MarioRadu](https://github.com/MarioRadu) in [#373](https://github.com/dotkernel/api/pull/373)
* Update security.txt file by [@arhimede](https://github.com/arhimede) in [#371](https://github.com/dotkernel/api/pull/371)

### Added

* Issue [#363](https://github.com/dotkernel/api/issues/363): Composer post install script which copies config files by [@MarioRadu](https://github.com/MarioRadu) in [#364](https://github.com/dotkernel/api/pull/364)

### Deprecated

* Nothing

### Removed

* Issue [#354](https://github.com/dotkernel/api/issues/354): Removed laminas/laminas-http dependency by [@MarioRadu](https://github.com/MarioRadu) in [#356](https://github.com/dotkernel/api/pull/356)
* Issue [#362](https://github.com/dotkernel/api/issues/362): Updated user status, removed isDeleted by [@bidi47](https://github.com/bidi47) in [#359](https://github.com/dotkernel/api/pull/359)
* Issue [#369](https://github.com/dotkernel/api/issues/369): Delete `config/autoload/mail.global.php.dist` by [@alexmerlin](https://github.com/alexmerlin) in [#370](https://github.com/dotkernel/api/pull/370)
* Removed composer script `post-create-project-cmd` by [@MarioRadu](https://github.com/MarioRadu) in [#376](https://github.com/dotkernel/api/pull/376)

### Fixed

* Issue [#377](https://github.com/dotkernel/api/issues/377): Fixed `.github/workflows/codecov.yml` by [@alexmerlin](https://github.com/alexmerlin) in [#378](https://github.com/dotkernel/api/pull/378)

## 5.2.0 - 2024-11-19

### Changed

* Issue [#347](https://github.com/dotkernel/api/issues/324): Replaced `analyze` with `static-analysis` in `check` command in composer.json by [@MarioRadu](https://github.com/MarioRadu) in [#351](https://github.com/dotkernel/api/pull/351)
* Issue [#347](https://github.com/dotkernel/api/issues/324): Replaced `analyze` with `static-analysis` command in composer.json by [@MarioRadu](https://github.com/MarioRadu) in [#350](https://github.com/dotkernel/api/pull/350)

### Added

* Issue [#347](https://github.com/dotkernel/api/issues/324): Implemented PHPStan by [@MarioRadu](https://github.com/MarioRadu) in [#349](https://github.com/dotkernel/api/pull/349)

### Deprecated

* Nothing

### Removed

* Issue [#347](https://github.com/dotkernel/api/issues/347): Removed psalm by [@MarioRadu](https://github.com/MarioRadu) in [#348](https://github.com/dotkernel/api/pull/348)

### Fixed

* Nothing

## 5.1.1 - 2024-11-14

### Changed

* Issue [#320](https://github.com/dotkernel/api/issues/320): composer.json dependencies cleanup by [@alexmerlin](https://github.com/alexmerlin) in [#346](https://github.com/dotkernel/api/pull/346)

### Added

* Nothing

### Deprecated

* Nothing

### Removed

* Issue [#340](https://github.com/dotkernel/api/issues/340): Removed laminas/laminas-config package by [@MarioRadu](https://github.com/MarioRadu) in [#344](https://github.com/dotkernel/api/pull/344)

### Fixed

* Nothing

## 5.1.0 - 2024-10-31

### Changed

* Nothing

### Added

* Issue [#325](https://github.com/dotkernel/api/issues/325): Implemented enums in database by [@alexmerlin](https://github.com/alexmerlin) in [#339](https://github.com/dotkernel/api/pull/339)

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 5.0.2 - 2024-10-29

### Changed

* Update qodana_code_quality.yml by [@arhimede](https://github.com/arhimede) in [#323](https://github.com/dotkernel/api/pull/323)

### Added

* Added .gitattributes by [@bidi47](https://github.com/bidi47) in [#321](https://github.com/dotkernel/api/pull/321)
* Issue [#331](https://github.com/dotkernel/api/issues/331): Added `symfony/var-dumper` to the dev requirements by [@alexmerlin](https://github.com/alexmerlin) in [#333](https://github.com/dotkernel/api/pull/333)
* Issue [#337](https://github.com/dotkernel/api/issues/337): Implemented handle delegators by [@alexmerlin](https://github.com/alexmerlin) in [#338](https://github.com/dotkernel/api/pull/338)

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Nothing

## 5.0.1 - 2024-09-13

### Changed

* Issue [#311](https://github.com/dotkernel/api/issues/311): Upgraded `dot-errorhandler` to `4.x` by [@alexmerlin](https://github.com/alexmerlin) in [#312](https://github.com/dotkernel/api/pull/312)

### Added

* Issue [#168](https://github.com/dotkernel/api/issues/168): OpenAPI documentation by [@alexmerlin](https://github.com/alexmerlin) in [#306](https://github.com/dotkernel/api/pull/306)
* Issue [#309](https://github.com/dotkernel/api/issues/309): psr-container-doctrine 5.2.1 support and refactoring modules configuration by [@cPintiuta](https://github.com/cPintiuta) in [#309](https://github.com/dotkernel/api/pull/309)

### Deprecated

* Nothing

### Removed

* Issue [#313](https://github.com/dotkernel/api/issues/313): Remove `config` dependency from handlers. by [@alexmerlin](https://github.com/alexmerlin) in [#315](https://github.com/dotkernel/api/pull/315)

### Fixed

* Issue [#303](https://github.com/dotkernel/api/issues/303): fix content type, special case for multipart/form-data by [@cPintiuta](https://github.com/cPintiuta) in [#304](https://github.com/dotkernel/api/pull/304)

## 5.0.0 - 2024-07-01

### Changed

* Refactor: Transfer responsibility from handlers to services. by [@alexmerlin](https://github.com/alexmerlin) in [#272](https://github.com/dotkernel/api/pull/272)
* Issue [#169](https://github.com/dotkernel/api/issues/169): API deprecation refactoring by [@MarioRadu](https://github.com/MarioRadu) in [#291](https://github.com/dotkernel/api/pull/291)
* Issue [#264](https://github.com/dotkernel/api/issues/264): Bump for doctrine orm 2 -> 3, dbal 3 -> 4 through roave psr container by [@cPintiuta](https://github.com/cPintiuta) in [#283](https://github.com/dotkernel/api/pull/283)
* Issue [#266](https://github.com/dotkernel/api/issues/266): Replaced annotation-based dependency injection with attribute-based dependency injection by [@alexmerlin](https://github.com/alexmerlin) in [#280](https://github.com/dotkernel/api/pull/280)
* Issue [#295](https://github.com/dotkernel/api/issues/295): ContentNegotiationMiddleware: Make `$config` readonly by [@alexmerlin](https://github.com/alexmerlin) in [#296](https://github.com/dotkernel/api/pull/296)
* Updated license file by [@arhimede](https://github.com/arhimede) in [#282](https://github.com/dotkernel/api/pull/282)
* Update README.md by [@arhimede](https://github.com/arhimede) in [#290](https://github.com/dotkernel/api/pull/290)
* Update qodana_code_quality.yml by [@arhimede](https://github.com/arhimede) in [#294](https://github.com/dotkernel/api/pull/294)

### Added

* Issue [#169](https://github.com/dotkernel/api/issues/169): Implemented API evolution pattern by [@MarioRadu](https://github.com/MarioRadu) in [#285](https://github.com/dotkernel/api/pull/285)
* Added missing factory spec for ErrorReportHandler. local.php.dist: removed an unnecessary use statement by [@alexmerlin](https://github.com/alexmerlin) in [#284](https://github.com/dotkernel/api/pull/284)
* Added version in home handler by [@arhimede](https://github.com/arhimede) in [#287](https://github.com/dotkernel/api/pull/287)

### Deprecated

* Nothing

### Removed

* Nothing

### Fixed

* Issue [#277](https://github.com/dotkernel/api/issues/277): Sorted routes by name by [@alexmerlin](https://github.com/alexmerlin) in [#278](https://github.com/dotkernel/api/pull/278)
