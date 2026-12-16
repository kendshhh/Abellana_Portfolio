<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Support\\Facades\\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('contacts')
            ->where('profile_id', 1)
            ->where('label', 'Primary')
            ->update([
                'linkedin_url' => 'https://www.linkedin.com/in/itsmekendra/',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('contacts')
            ->where('profile_id', 1)
            ->where('label', 'Primary')
            ->where('linkedin_url', 'https://www.linkedin.com/in/itsmekendra/')
            ->update([
                'linkedin_url' => 'https://www.linkedin.com/in/itsmekendra',
                'updated_at' => now(),
            ]);
    }
};
