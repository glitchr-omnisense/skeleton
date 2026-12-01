# omnisense/skeleton

A minimal application on [omnisense/omnibase](https://github.com/glitchr-omnisense/omnibase), the way
`symfony/skeleton` is for Symfony: one command gives a working, nearly empty application.

```sh
composer create-project omnisense/skeleton my-app
cd my-app
php -S 127.0.0.1:8000 -t public      # or: symfony serve
```

Then open <http://127.0.0.1:8000>.

## Requirements

PHP 8.4 with the extensions omnibase requires: `bcmath`, `exif`, `igbinary`, `imagick`, `intl`, and
`pdo_sqlite` for the default database. Composer 2.

## What you get

| Path | What it is |
|---|---|
| `src/Controller/MainController.php` | The home page: a method whose `#[Route]` declares its address and which returns a `Base\Screen\Template`. It names `Base\` classes only, never the framework's: the same controller runs under Symfony (omnibridge/symfony) and Laravel (omnibridge/laravel). |
| `templates/home.html.twig` | Its template. |
| `translations/` | Its texts, in English (the default) and French. omnibase picks the visitor's language from the address, the `LANG` cookie or the browser. |
| `config/packages/base.yaml` | omnibase's configuration (`bin/console config:dump-reference base` lists every option). |
| `config/packages/doctrine.yaml` | The database, through omnibridge/doctrine: `DATABASE_URL` in `.env`, SQLite in `var/` by default. |
| `src/Kernel.php`, `public/index.php`, `bin/console`, `config/` | The Symfony host's frame. |

`Base\` is what omnibase provides, `App\` is the application: a class written at the same path under
`App\` (`App\Entity\User` for `Base\Entity\User`) replaces omnibase's, and every other `App\` name is
an alias of the `Base\` class (`bin/console base:mapping` lists them).

## The database

`create-project` creates omnibase's tables in `var/data_dev.db`. Another database, or another
environment's:

```sh
# .env.local (git-ignored)
DATABASE_URL="mysql://app:password@127.0.0.1:3306/app?serverVersion=8.4&charset=utf8mb4"
```

```sh
php bin/console omnibridge:schema:create     # an empty database
php bin/console omnibridge:schema:update --dump-sql   # then --force, after an upgrade
```

## Tests

```sh
vendor/bin/phpunit                  # the test database (var/data_test.db) is created afresh on each run
vendor/bin/phpstan analyse
```

## Adding to it

The `omnipack/*` bundles are omnibase's applications (`composer suggests` lists them): a back office
(`omnipack/admin`), a blog, an agenda, a shop (`omnipack/marketplace`)... A bundle is added with
`composer require`, its class registered in `config/bundles.php`, after `Base\BaseBundle`; its
configuration is in its own documentation.

## License

MIT, see [LICENSE](LICENSE).
