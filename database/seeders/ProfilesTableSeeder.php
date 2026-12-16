<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfilesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profiles')->updateOrInsert(
            ['id' => 1],
            [
                'full_name' => 'Kendra Lynne R. Abellana',
                'title' => 'Project Management | DevOps | Software Development',
                'bio' => 'Computer Science student with hands-on experience in collaborative software development, project coordination, DevOps, and organizational leadership. Skilled in project planning, requirements analysis, CI/CD workflows, software testing, and technical documentation.',
                'email' => 'k.abellanaaa@gmail.com',
                'location' => 'Silay City, Negros Occidental, Philippines',
                'image_url' => 'images/profile/kendra-profile.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
