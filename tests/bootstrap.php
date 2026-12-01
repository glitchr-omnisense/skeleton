<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

// No database to prepare: the skeleton runs without one. With a persistence added (README.md, "Adding a database"),
// the test database's tables are created here, e.g. by running omnibridge:schema:create on a fresh SQLite file.
(new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
