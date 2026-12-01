# Changelog

## [1.0.0] - Unreleased

### Added

- The skeleton: `composer create-project omnisense/skeleton my-app` gives an application on
  omnisense/omnibase 7.2+, hosted by Symfony 8.2 through omnibridge/symfony 3.2+ and persisted on
  Doctrine through omnibridge/doctrine 4.0+, on SQLite by default (`var/data_<env>.db`, its tables
  created by the post-create-project script with `omnibridge:schema:create`).
- `App\Controller\MainController::index()`: the home page (`app_index`, `/`) written on `Base\` names only,
  returning a `Base\Screen\Template`; `templates/home.html.twig`, its texts in English and French.
- The routes read from every `#[Route]` under `src/` (`App\`): a controller works in `src/Controller/`,
  `src/Http/Controllers/` (Laravel's place) or any folder.
- Tests (the home page answers, in English and in French), PHPStan at level 6, and a CI that runs
  `create-project` from the checkout, then the lints, the tests, PHPStan and the served home page.
