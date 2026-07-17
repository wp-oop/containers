# Change log
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [[*next-version*]] - YYYY-MM-DD

## [0.2.0-alpha1] - 2026-07-17
### Removed
- Support for PHP < 8.2 (#9).

### Changed
- Updated dependencies (#9):
  - PHPUnit 9 -> 11.
  - Psalm 4 -> 6.
  - WP 5 -> 7.
- Param names from PSR-11 are now the same as there, regardless of any interface between them (#9).

### Added
- Support for PSR-11 v2 (#9).
- Support for Dhii Collections Interface v0.5 (#9).

## [0.1.1-alpha4] - 2026-07-16
### Fixed
- IP address in `.env` (#8).
- Old Xdebug not installable (#8).

## [0.1.1-alpha3] - 2023-09-21
### Fixed
- Will no longer attempt to use `get_blog_option()` and `update_blog_option()`
  when using default blog ID (#7).

### Changed
- Improved exception messages, which will now include the blog ID.

## [0.1.1-alpha2] - 2022-01-06
### Added
- `BlogOptions` now accepts a `null` blog ID,  which causes it to use the current site's options every time (#3).
- `SiteMeta` now accepts a `null` blog ID, which causes it to use the current site's meta every time (#5).

### Fixed
- `SiteMeta` now uses correct site meta functions (#5).

## [0.1.1-alpha1] - 2022-01-05
### Changed
- Factory callables now documented in Psalm (#2).

## [0.1.0-alpha1] - 2021-02-16
Initial release
