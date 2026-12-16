<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillsTableSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'HTML', 'level' => 'Beginner', 'percent' => 45],
            ['name' => 'CSS', 'level' => 'Beginner', 'percent' => 25],
            ['name' => 'JavaScript', 'level' => 'Beginner', 'percent' => 15],
            ['name' => 'PHP', 'level' => 'Beginner', 'percent' => 45],
            ['name' => 'Laravel', 'level' => 'Beginner', 'percent' => 35],
        ];
        foreach ($skills as $skill) {
            if (!DB::table('skills')->where('name', $skill['name'])->exists()) {
                DB::table('skills')->insert($skill);
            }
        }
        // Additional skills are listed without inventing proficiency ratings.
        foreach (['Python', 'Java', 'C++', 'C#', 'MySQL', 'Git', 'GitHub', 'GitHub Actions', 'CI/CD', 'Unity', 'MediaPipe', 'Project Management', 'Requirements Analysis', 'Technical Documentation', 'Software Testing'] as $name) {
            if (!DB::table('skills')->where('name', $name)->exists()) {
                DB::table('skills')->insert(['name' => $name, 'level' => 'Not rated', 'percent' => 0]);
            }
        }
    }
}
