<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('instagram_url')->nullable();
        });

        DB::table('contacts')
            ->where('profile_id', 1)
            ->where('label', 'Primary')
            ->update([
                'linkedin_url' => 'https://www.linkedin.com/in/itsmekendra',
                'instagram_url' => 'https://www.instagram.com/_kendshhh/',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('instagram_url');
        });
    }
};
