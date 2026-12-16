<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;

$projectRoot = dirname(__DIR__);
$databasePath = $projectRoot . DIRECTORY_SEPARATOR . 'database'
    . DIRECTORY_SEPARATOR . 'database.sqlite';

if (! is_file($databasePath) && ! touch($databasePath)) {
    throw new RuntimeException('Could not create the deployment SQLite database.');
}

foreach ([
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => $databasePath,
] as $name => $value) {
    putenv($name . '=' . $value);
    $_ENV[$name] = $value;
    $_SERVER[$name] = $value;
}

require $projectRoot . '/vendor/autoload.php';
$app = require $projectRoot . '/bootstrap/app.php';
$console = $app->make(ConsoleKernel::class);

foreach ([
    ['migrate', ['--force' => true]],
    ['db:seed', ['--class' => 'DatabaseSeeder', '--force' => true]],
] as [$command, $arguments]) {
    $exitCode = $console->call($command, $arguments);

    if ($exitCode !== 0) {
        throw new RuntimeException($console->output());
    }
}
