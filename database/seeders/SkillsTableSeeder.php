<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class SkillCatalog
{
    public static function all(): array
    {
        $categories = [
            'soft' => [
                ['Project Management', 78],
                ['Leadership', 72],
                ['Communication', 70],
                ['Teamwork & Collaboration', 82],
                ['Analytical Thinking', 72],
                ['Problem Solving', 74],
                ['Adaptability', 68],
            ],
            'technical' => [
                ['PHP', 68],
                ['Laravel', 65],
                ['MySQL', 62],
                ['SQLite', 55],
                ['HTML', 65],
                ['CSS', 62],
                ['JavaScript', 60],
                ['Bootstrap', 66],
                ['Tailwind CSS', 55],
                ['Alpine.js', 45],
                ['Vite', 55],
                ['Python', 52],
                ['FastAPI', 45],
                ['PostgreSQL', 48],
                ['Java', 40],
                ['C++', 35],
                ['C#', 55],
                ['Unity', 60],
                ['MediaPipe', 45],
                ['Git', 68],
                ['GitHub', 70],
                ['GitHub Actions', 65],
                ['CI/CD', 70],
                ['Chrome Extension Development', 45],
                ['Visual Studio Code', 65],
                ['Object-Oriented Programming', 60],
                ['Debugging', 58],
                ['Requirements Analysis', 74],
                ['Technical Documentation', 78],
                ['Software Testing', 76],
                ['Release Validation', 65],
            ],
        ];

        $skills = [];

        foreach ($categories as $category => $items) {
            foreach ($items as [$name, $percent]) {
                $skills[] = [
                    'name' => $name,
                    'category' => $category,
                    'percent' => $percent,
                    'level' => match (true) {
                        $percent >= 85 => 'Advanced',
                        $percent >= 70 => 'Proficient',
                        $percent >= 50 => 'Developing',
                        default => 'Foundational',
                    },
                ];
            }
        }

        return $skills;
    }
}

class SkillsTableSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SkillCatalog::all() as $skill) {
            $exists = DB::table('skills')->where('name', $skill['name'])->exists();
            $values = $skill + [
                'name' => $skill['name'],
                'updated_at' => now(),
            ];

            if (! $exists) {
                $values['created_at'] = now();
            }

            DB::table('skills')->updateOrInsert(
                ['name' => $skill['name']],
                $values
            );
        }
    }
}

