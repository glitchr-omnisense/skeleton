# Changelog

## [1.0.1] - 2026-12-02

- The release of 1.0.0: its release workflow checks no branch alias (none declared, as the ensemble's).

## [1.0.0] - 2026-12-02

### Added

- The skeleton: `composer create-project omnisense/skeleton my-app` gives an application on
  omnisense/omnibase, hosted by Symfony 8.2 through omnibridge/symfony, with no database: no persistence
  is required (omnibase serves its pages without one). The README's "Adding a database": omnibridge/doctrine
  (SQLite, MariaDB/MySQL, PostgreSQL, through `DATABASE_URL`) or omnibridge/eloquent, then
  `omnibridge:schema:create`. Needs the omnibase and omnibridge/symfony releases that run without
  persistence (omnibase's Base\Database\Nullable\UnitOfWork, omnibridge/symfony's cache:clear without an entity manager).
- `App\Controller\MainController::index()`: the home page (`app_index`, `/`) written on `Base\` names only,
  returning a `Base\Screen\Template`; `templates/home.html.twig`, its texts in English and French.
- The routes read from every `#[Route]` under `src/` (`App\`): a controller works in `src/Controller/`,
  `src/Http/Controllers/` (Laravel's place) or any folder.
- Tests (the home page answers, in English and in French), PHPStan at level 6, and a CI that runs
  `create-project` from the checkout, then the lints, the tests, PHPStan and the served home page.
