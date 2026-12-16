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
                'title' => 'Computer Science Student | Project Management & Software Development',
                'bio' => 'I am a fourth-year Computer Science student with experience in project coordination, software development, student leadership, and DevOps workflows. I enjoy organizing collaborative projects, building practical applications, and supporting software quality through testing and continuous integration.',
                'email' => 'kendra.abellana@icloud.com',
                'location' => 'Silay City, Philippines',
                'image_url' => 'images/profile/kendra-profile.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
