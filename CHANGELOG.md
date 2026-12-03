## [Unreleased] - 2026-12-03

### Added
- [#461](https://github.com/norberttech/static-content-generator-bundle/pull/461) - **Benchmark project for route generation** - [@norberttech](https://github.com/norberttech)
- [#461](https://github.com/norberttech/static-content-generator-bundle/pull/461) - **Blackfire support in the nix shell** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Support for PHP 8.5 and 8.6** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Nix development shell with PHP 8.3 - 8.6 and fnox managed GitHub token for composer and gh** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Mago for formatting, linting and static analysis** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Source::fromJson() with validation of the serialized source** - [@norberttech](https://github.com/norberttech)

### Changed
- [#461](https://github.com/norberttech/static-content-generator-bundle/pull/461) - **Routes are rendered by a pool of long-lived worker processes instead of one process per route** - [@norberttech](https://github.com/norberttech)
- [#461](https://github.com/norberttech/static-content-generator-bundle/pull/461) - **Worker failures report the failing route name** - [@norberttech](https://github.com/norberttech)
- [#461](https://github.com/norberttech/static-content-generator-bundle/pull/461) - **Responses are no longer parsed into an unused DomCrawler** - [@norberttech](https://github.com/norberttech)
- [#461](https://github.com/norberttech/static-content-generator-bundle/pull/461) - **Non 2xx responses are treated as generation failures** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Parallel route generation uses symfony/process directly** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Command input is validated by native type checks instead of flow-php/types** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Changelog, release and pull request automation run inline in release.yml and pull-request.yml with a digest pinned automation image** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Static analysis and mutation tests run on the lowest supported PHP version** - [@norberttech](https://github.com/norberttech)

### Fixed
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Twig fixture configuration no longer uses the removed exception_controller option** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Fixture front controller no longer uses the removed Request::HEADER_X_FORWARDED_ALL constant** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Verbose output of static-content-generator:generate:routes reports the number of processes instead of the number of chunks** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **public-dir option of static-content-generator:copy:assets uses an InputOption mode instead of an InputArgument constant** - [@norberttech](https://github.com/norberttech)

### Updated
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **PHPUnit to 11.5 and Infection to 0.32** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Locked dependencies resolved for PHP 8.2 (Symfony 7.4 LTS)** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **GitHub Actions pinned to commit SHAs, with least privilege permissions and no persisted credentials** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Dependabot also watches GitHub Actions and Mago tools** - [@norberttech](https://github.com/norberttech)
- [fc4162](https://github.com/norberttech/static-content-generator-bundle/commit/fc416242504bdbeb4c781338b510fed3c7d63bbd) - **dependencies** - [@norberttech](https://github.com/norberttech)

### Removed
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Dependency on flow-php/types** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Dependency on norberttech/symfony-process-executor and with it aeon-php/calendar** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **PHPStan and PHP CS Fixer** - [@norberttech](https://github.com/norberttech)
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Static $defaultName properties of commands, which are registered with an explicit command name** - [@norberttech](https://github.com/norberttech)

### Security
- [#459](https://github.com/norberttech/static-content-generator-bundle/pull/459) - **Dependabot auto merge checks the pull request author instead of the spoofable workflow actor** - [@norberttech](https://github.com/norberttech)

## [0.6.2] - 2025-09-12

### Added
- [#458](https://github.com/norberttech/static-content-generator-bundle/pull/458) - **flow-php/types library for better types narrowing** - [@norberttech](https://github.com/norberttech)

### Changed
- [#458](https://github.com/norberttech/static-content-generator-bundle/pull/458) - **increase phpstan level to 9** - [@norberttech](https://github.com/norberttech)
- [749fcd](https://github.com/norberttech/static-content-generator-bundle/commit/749fcdd0d8eda1a2e0c23f91e0230237fe6c2c8b) - **CS Fixes** - [@norberttech](https://github.com/norberttech)

### Fixed
- [#457](https://github.com/norberttech/static-content-generator-bundle/pull/457) - **Changed declaration of NorbertTech\StaticContentGeneratorBundle\DependencyInjection\Configuration::getConfigTreeBuilder() to be compatible with Symfony\Component\Config\Definition\ConfigurationInterface::getConfigTreeBuilder()** - [@jerome-barbato](https://github.com/jerome-barbato)
- [#457](https://github.com/norberttech/static-content-generator-bundle/pull/457) - **Changed method signature from `callable $callback = null` to `?callable $callback = null` to explicitly accept null and avoid type errors. Supported since PHP 7.1.** - [@jerome-barbato](https://github.com/jerome-barbato)

### Updated
- [ef8501](https://github.com/norberttech/static-content-generator-bundle/commit/ef850161b3d61f5363fe38cb7b261af5dff44b25) - **README** - [@norberttech](https://github.com/norberttech)
- [a10cbb](https://github.com/norberttech/static-content-generator-bundle/commit/a10cbb8e8b10a51b2464eba93d8a09d6b2cb1cc9) - **minimum php version to 8.2** - [@norberttech](https://github.com/norberttech)

### Removed
- [#458](https://github.com/norberttech/static-content-generator-bundle/pull/458) - **Psalm** - [@norberttech](https://github.com/norberttech)

## [0.6.1] - 2024-02-10

### Added
- [#443](https://github.com/norberttech/static-content-generator-bundle/pull/443) - **PHP 8.3 support** - [@norberttech](https://github.com/norberttech)

### Changed
- [b8af5b](https://github.com/norberttech/static-content-generator-bundle/commit/b8af5bbb41c8a05792fe76826d6d170324a57581) - **Allow auto merge for semver minor** - [@norberttech](https://github.com/norberttech)

### Updated
- [#443](https://github.com/norberttech/static-content-generator-bundle/pull/443) - **updated dependencies** - [@norberttech](https://github.com/norberttech)
- [f15cc0](https://github.com/norberttech/static-content-generator-bundle/commit/f15cc0672f3b326b5c9def4ca9e1bfbe0a063d76) - **dependencies** - [@norberttech](https://github.com/norberttech)
- [#391](https://github.com/norberttech/static-content-generator-bundle/pull/391) - **IndexHTML.php** - [@jerome-barbato](https://github.com/jerome-barbato)
- [e0ffcd](https://github.com/norberttech/static-content-generator-bundle/commit/e0ffcd9c7f06f7cfa7a149e2b1d924f767b3fcc6) - **automerge github actions workflow** - [@norberttech](https://github.com/norberttech)
- [1ecf96](https://github.com/norberttech/static-content-generator-bundle/commit/1ecf967745a5d53ad5e4f1301fcb093f2e8a2d8c) - **tools** - [@norberttech](https://github.com/norberttech)
- [766763](https://github.com/norberttech/static-content-generator-bundle/commit/76676316abc2eba785f8d90d3070983d0873ca2c) - **dependencies** - [@norberttech](https://github.com/norberttech)

## [0.5.0] - 2022-07-18

### Added
- [#238](https://github.com/norberttech/static-content-generator-bundle/pull/238) - **Symfony 6.x support** - [@norberttech](https://github.com/norberttech)
- [#136](https://github.com/norberttech/static-content-generator-bundle/pull/136) - **New github actions reusable worflows** - [@norberttech](https://github.com/norberttech)

### Changed
- [#136](https://github.com/norberttech/static-content-generator-bundle/pull/136) - **php version constraint in composer.json** - [@norberttech](https://github.com/norberttech)

## [0.4.0] - 2022-01-01

### Added
- [#119](https://github.com/norberttech/static-content-generator-bundle/pull/119) - **php 8.1 support** - [@norberttech](https://github.com/norberttech)
- [ca155e](https://github.com/norberttech/static-content-generator-bundle/commit/ca155e2d1c503b53a3694b31155e993a2f6bde96) - **dependabot auto merge workflow** - [@norberttech](https://github.com/norberttech)

### Changed
- [83a090](https://github.com/norberttech/static-content-generator-bundle/commit/83a090bb5b8b744138e88ae7f81b44ba5ce2d87b) - **Updated dependencies** - [@norberttech](https://github.com/norberttech)

### Fixed
- [#119](https://github.com/norberttech/static-content-generator-bundle/pull/119) - **test suite class name** - [@norberttech](https://github.com/norberttech)
- [#119](https://github.com/norberttech/static-content-generator-bundle/pull/119) - **some failing tests** - [@norberttech](https://github.com/norberttech)

### Updated
- [#119](https://github.com/norberttech/static-content-generator-bundle/pull/119) - **dependencies** - [@norberttech](https://github.com/norberttech)
- [9e4c1b](https://github.com/norberttech/static-content-generator-bundle/commit/9e4c1b9b91fa2ffd90f57e0e6976a199c0345b44) - **dependencies** - [@norberttech](https://github.com/norberttech)

## [0.3.0] - 2021-01-25

### Added
- [#6](https://github.com/norberttech/static-content-generator-bundle/pull/6) - **aeon-php/automation integration** - [@norberttech](https://github.com/norberttech)
- [bb2112](https://github.com/norberttech/static-content-generator-bundle/commit/bb2112c752fdbf81f89453918681afbf5ada8310) - **documentation linter github workflow** - [@norberttech](https://github.com/norberttech)

### Fixed
- [#6](https://github.com/norberttech/static-content-generator-bundle/pull/6) - **boken norberttech/symfony-process-executor broken by aeon-php/sleep bc break** - [@norberttech](https://github.com/norberttech)

## [0.2.0] - 2021-01-05

### Added
- [#3](https://github.com/norberttech/static-content-generator-bundle/pull/3) - **--exclude-route and --exclude-route-prefix options** - [@norberttech](https://github.com/norberttech)

### Changed
- [167271](https://github.com/norberttech/static-content-generator-bundle/commit/1672719e1f4f8e0e5803a7f734ba0312c39a1f8a) - **Update CHANGELOG.md** - [@norberttech](https://github.com/norberttech)
- [7c8924](https://github.com/norberttech/static-content-generator-bundle/commit/7c892453aa993f1fb9857588614d8d007b3b0967) - **changelog** - [@norberttech](https://github.com/norberttech)

### Fixed
- [#3](https://github.com/norberttech/static-content-generator-bundle/pull/3) - **previously skipped functional tests** - [@norberttech](https://github.com/norberttech)

## [0.1.0] - 2021-01-02

### Added
- [#1](https://github.com/norberttech/static-content-generator-bundle/pull/1) - **PHP8 support** - [@norberttech](https://github.com/norberttech)
- [#1](https://github.com/norberttech/static-content-generator-bundle/pull/1) - **CHANGELOG.md** - [@norberttech](https://github.com/norberttech)
- [#1](https://github.com/norberttech/static-content-generator-bundle/pull/1) - **phpunit to phive dependencies** - [@norberttech](https://github.com/norberttech)
- [d66e6f](https://github.com/norberttech/static-content-generator-bundle/commit/d66e6fecf7311342000956e9539c5598f008b0a4) - **command options to readme and made DumSourceCommand hidden** - [@norberttech](https://github.com/norberttech)
- [c39313](https://github.com/norberttech/static-content-generator-bundle/commit/c393131ea73df07099c6a4e146843155ad34c278) - **extra verbosity, stopwatch and fixed filter names** - [@norberttech](https://github.com/norberttech)
- [7b1def](https://github.com/norberttech/static-content-generator-bundle/commit/7b1def086a9521b32b1b50417dd482ac69ad0036) - **detection of common file extensions used in http protocol** - [@norberttech](https://github.com/norberttech)
- [8bd77e](https://github.com/norberttech/static-content-generator-bundle/commit/8bd77e99e67c6b162ca36925e5266cbcc26dbb93) - **Routes prefix filter to filter out all routes with _ prefix** - [@norberttech](https://github.com/norberttech)
- [4cb439](https://github.com/norberttech/static-content-generator-bundle/commit/4cb439fbee8749cecf2b7e6d6ca68d29401b9319) - **command that copy all assets to output directory** - [@norberttech](https://github.com/norberttech)

### Changed
- [807b07](https://github.com/norberttech/static-content-generator-bundle/commit/807b07feaa6ac79157a4de67ac1406b9db60595f) - **changelog.md** - [@norberttech](https://github.com/norberttech)
- [422b87](https://github.com/norberttech/static-content-generator-bundle/commit/422b87bb31d30a2e0ca8565c22821149d853dbe9) - **dependencies, changed infection execution** - [@norberttech](https://github.com/norberttech)
- [1ee44e](https://github.com/norberttech/static-content-generator-bundle/commit/1ee44eb124ac5693ac0d4de621c9a1c33888ec97) - **Pass env to subprocess** - [@norberttech](https://github.com/norberttech)
- [180219](https://github.com/norberttech/static-content-generator-bundle/commit/18021914e8e0f9f206be7f8e926c82400fff8315) - **Use norberttech/symfony-process-executor to dump sources in parallel** - [@norberttech](https://github.com/norberttech)
- [6c2c8b](https://github.com/norberttech/static-content-generator-bundle/commit/6c2c8b8b51e4606544426bf77a75102b1116d4d5) - **Copy asset files without extensions** - [@norberttech](https://github.com/norberttech)
- [38aeb3](https://github.com/norberttech/static-content-generator-bundle/commit/38aeb36a8771cceda9913b01ba2d1875d0da4df5) - **Update README.md** - [@norberttech](https://github.com/norberttech)
- [cc6df4](https://github.com/norberttech/static-content-generator-bundle/commit/cc6df4dd1a3bce4292b0c7ba496548b76c5112eb) - **serice helper function with Reference** - [@norberttech](https://github.com/norberttech)
- [405377](https://github.com/norberttech/static-content-generator-bundle/commit/405377f298ea251cd734802f903afe585d3b5450) - **docs** - [@norberttech](https://github.com/norberttech)
- [b16d35](https://github.com/norberttech/static-content-generator-bundle/commit/b16d35686111ba0fe12b01a1ed6aba09de5f3a00) - **Initial commit** - [@norberttech](https://github.com/norberttech)

### Fixed
- [d09b16](https://github.com/norberttech/static-content-generator-bundle/commit/d09b16290337488d620ce683fc282e1b2e2be884) - **failing tests** - [@norberttech](https://github.com/norberttech)

### Removed
- [5f849a](https://github.com/norberttech/static-content-generator-bundle/commit/5f849ab8c797299ed363b7cf138d2640f2c58591) - **phive tools from repository** - [@norberttech](https://github.com/norberttech)

### Deprecated
- [#1](https://github.com/norberttech/static-content-generator-bundle/pull/1) - **phpunit from composer.json dependencies** - [@norberttech](https://github.com/norberttech)

## Contributors

- @jerome-barbato
- @norberttech

Generated by [Automation](https://github.com/aeon-php/automation)