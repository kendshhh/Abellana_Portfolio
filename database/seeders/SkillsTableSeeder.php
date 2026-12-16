<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('skills')->insert([
            ['name' => 'HTML', 'level' => 'Beginner', 'percent' => 45],
            ['name' => 'CSS', 'level' => 'Beginner', 'percent' => 25],
            ['name' => 'JavaScript', 'level' => 'Beginner', 'percent' => 15],
            ['name' => 'PHP', 'level' => 'Beginner', 'percent' => 45],
            ['name' => 'Laravel', 'level' => 'Beginner', 'percent' => 35],
            ['name' => 'Project Management', 'level' => 'Practical experience', 'percent' => 0],
            ['name' => 'Git and GitHub', 'level' => 'Practical experience', 'percent' => 0],
            ['name' => 'GitHub Actions and CI/CD', 'level' => 'Practical experience', 'percent' => 0],
            ['name' => 'Python', 'level' => 'Academic experience', 'percent' => 0],
            ['name' => 'Unity and MediaPipe', 'level' => 'Academic experience', 'percent' => 0],
        ]);
    }
}
