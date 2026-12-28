<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExperiencesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $experiences = [
            [
                'role' => 'Vice Mayor',
                'organization' => 'Classroom',
                'description' => 'Assists the Classroom Mayor in leading the class, coordinating activities, and ensuring that classroom responsibilities are fulfilled.',
                'year' => '2025',
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'role' => 'Executive Secretary',
                'organization' => 'Amazon Web Services Learning Club - USLS',
                'description' => 'Managed documentation, internal communications, and event coordination, including AWS Community Day Visayas 2024.',
                'year' => '2024',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'role' => 'Class Mayor',
                'organization' => 'Classroom',
                'description' => 'Leads the class by representing students, organizing activities, and ensuring coordination between classmates and teachers.',
                'year' => '2024',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'role' => 'Budget and Finance Undersecretary',
                'organization' => 'Computer Science Society - USLS',
                'description' => 'Supports the finance team in managing budgets, tracking expenses, and assisting in financial planning for organizational activities.',
                'year' => '2023',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'role' => 'On-the-Job Trainee',
                'organization' => 'iReply Back Office Services Inc.',
                'description' => 'Collaborated with fellow IT trainees at iReply Back Office Services Inc. to develop an Attendance Tracking System, contributing to project planning, implementation, and testing.',
                'year' => '2026',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'role' => 'Deputy Officer under the Batch Representative',
                'organization' => 'College of Computing Studies - USLS',
                'description' => 'Supported batch representation, student communication, and coordination of college initiatives.',
                'year' => '2026–2027',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        foreach ($experiences as $experience) {
            $key = array_intersect_key($experience, array_flip(['role', 'organization', 'year']));
            \DB::table('experiences')->updateOrInsert($key, [
                'description' => $experience['description'],
                'updated_at' => now(),
            ] + (\DB::table('experiences')->where($key)->exists() ? [] : ['created_at' => now()]));
        }
    }
}
