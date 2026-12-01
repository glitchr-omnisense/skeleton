<?php

use App\Kernel;
use Base\Console\Application;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

(new Dotenv())->bootEnv(dirname(__DIR__).'/.env');

// A fresh test database for each run: the SQLite file of .env's DATABASE_URL is removed, then
// omnibase's tables are created in it. A server database (MySQL, PostgreSQL) is left to the developer.
if (str_starts_with((string) ($_SERVER['DATABASE_URL'] ?? ''), 'sqlite:')) {
    $file = dirname(__DIR__).'/var/data_'.$_SERVER['APP_ENV'].'.db';
    if (is_file($file)) {
        unlink($file);
    }

    $application = new Application(new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']));
    $application->setAutoExit(false);
    $output = new ConsoleOutput(ConsoleOutput::VERBOSITY_QUIET);
    if (0 !== $application->run(new ArrayInput(['command' => 'omnibridge:schema:create', '--no-interaction' => true]), $output)) {
        throw new RuntimeException('The test database could not be created: run bin/console omnibridge:schema:create --env=test to see why.');
    }
}
