<?php

namespace App\\Console\\Commands;

use Database\\Seeders\\DatabaseSeeder;
use Illuminate\\Console\\Command;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;

class InitializePortfolioDatabase extends Command
{
    protected $signature = 'portfolio:initialize';

    protected $description = 'Apply pending PostgreSQL migrations and seed an empty portfolio database once.';

    public function handle(): int
    {
        $runtimeConnectionName = config('database.default');
        $runtimeConnection = DB::connection($runtimeConnectionName);

        if ($runtimeConnection->getDriverName() !== 'pgsql') {
            $this->error('Portfolio initialization requires PostgreSQL.');

            return self::FAILURE;
        }

        // Neon recommends its direct connection for migrations. Normal web requests
        // continue using DATABASE_URL, which can remain on the pooled endpoint.
        $migrationConnectionName = filled(env('DATABASE_URL_UNPOOLED'))
            ? 'pgsql_migrations'
            : $runtimeConnectionName;

        config(['database.default' => $migrationConnectionName]);
        DB::purge($migrationConnectionName);
        $connection = DB::connection($migrationConnectionName);
        $lockId = 8734529374501;

        return $connection->transaction(function () use ($connection, $lockId, $migrationConnectionName): int {
            // The transaction-scoped lock serializes startup migrations safely.
            $connection->selectOne('select pg_advisory_xact_lock(?)', [$lockId]);

            if ($this->call('migrate', [
                '--database' => $migrationConnectionName,
                '--force' => true,
            ]) !== self::SUCCESS) {
                return self::FAILURE;
            }

            if (Schema::connection($migrationConnectionName)->hasTable('profiles')
                && ! DB::connection($migrationConnectionName)->table('profiles')->exists()) {
                return $this->call('db:seed', [
                    '--class' => DatabaseSeeder::class,
                    '--database' => $migrationConnectionName,
                    '--force' => true,
                ]);
            }

            return self::SUCCESS;
        });
    }
}
