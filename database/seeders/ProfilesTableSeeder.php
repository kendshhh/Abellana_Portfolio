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
                'full_name' => 'Kendra Abellana',
                'title' => 'Computer Science Student | Project Management, DevOps & Software Development',
                'bio' => 'Computer Science student and four-time Dean’s Lister with experience in collaborative software development, project coordination, CI/CD workflows, and student leadership. I am interested in building practical technology solutions and improving software delivery through teamwork and testing.',
                'email' => 'kendra.abellana@icloud.com',
                'location' => 'Silay City, Philippines',
                'image_url' => 'images/profile/kendra-profile.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
