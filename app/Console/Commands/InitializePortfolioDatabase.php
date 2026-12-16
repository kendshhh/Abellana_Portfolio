<?php

namespace App\Console\Commands;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InitializePortfolioDatabase extends Command
{
    protected $signature = 'portfolio:initialize';

    protected $description = 'Apply pending PostgreSQL migrations and seed an empty portfolio database once.';

    public function handle(): int
    {
        $connection = DB::connection();

        if ($connection->getDriverName() !== 'pgsql') {
            $this->error('Portfolio initialization requires PostgreSQL.');

            return self::FAILURE;
        }

        $lockId = 8734529374501;

        return $connection->transaction(function () use ($connection, $lockId): int {
            // The transaction-scoped lock works with pooled PostgreSQL URLs too.
            $connection->selectOne('select pg_advisory_xact_lock(?)', [$lockId]);

            if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
                return self::FAILURE;
            }

            if (Schema::hasTable('profiles') && ! DB::table('profiles')->exists()) {
                return $this->call('db:seed', [
                    '--class' => DatabaseSeeder::class,
                    '--force' => true,
                ]);
            }

            return self::SUCCESS;
        });
    }
}
