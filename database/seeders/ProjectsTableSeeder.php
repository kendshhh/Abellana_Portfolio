<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Anti-Corruption Procurement Monitoring System',
                'description' => 'A machine-learning–powered system that tracks procurement items, detects overpriced materials using marketplace data, ensures transparency, and motivates users through structured gamification elements to promote accuracy, timely reporting, and compliance.',
                'tech_stack' => 'PHP, MySQL, Bootstrap, CSS, JavaScript',
                'year' => '2026',
                'image_url' => 'images/projects/project1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tambayani',
                'description' => 'TamBayani is a community-based microjob platform designed to connect people in a local area with short-term tasks or gigs.

It allows unemployed youth, students, stay-at-home parents, and informal workers to find small jobs nearby, such as errands, tutoring, cleaning, or helping small businesses. At the same time, households, small businesses, and barangays can easily post tasks when they need help.

The goal of TamBayani is to turn idle time into productive opportunities, helping people earn income while supporting their local community.',
                'tech_stack' => 'PHP, MySQL, Bootstrap, CSS, JavaScript',
                'year' => '2025',
                'image_url' => 'images/projects/project3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Trust Ledger',
                'description' => 'The system acts as a digital ledger that automatically calculates your fathers net balance by tracking every deposit and withdrawal you enter. It ensures complete transparency by assigning unique reference IDs to transactions and requiring a detailed narrative to explain the purpose of each move. All data is stored locally in your browser, providing a professional, high-contrast dashboard for real-time financial oversight.',
                'tech_stack' => 'HTML, CSS, JavaScript, Local Storage',
                'year' => '2024',
                'image_url' => 'images/projects/project2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'title' => 'MotionGuard',
                'description' => 'Undergraduate thesis project: a real-time motion-tracking self-defense fitness game using pose estimation.',
                'tech_stack' => 'Unity, MediaPipe',
                'year' => '2026',
                'image_url' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'PhishLens',
                'description' => 'PhishLens is an AI-powered Chrome extension built with HTML, CSS, and JavaScript. Its AI review uses local TF-IDF, Llama, KRR, and LightGBM models, with a Python/FastAPI backend and Neon PostgreSQL. Google Gemini is an optional server-side provider through Google’s google-genai SDK. My DevOps contributions included CI/CD workflows, GitHub Actions troubleshooting, CRUD validation, acceptance testing, and pull request verification.',
                'tech_stack' => 'Chrome Extension, HTML, CSS, JavaScript, Python, FastAPI, Neon PostgreSQL, TF-IDF, Llama, KRR, LightGBM, Google Gemini, google-genai SDK, GitHub Actions',
                'year' => '2026',
                'image_url' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Salinlahi',
                'description' => 'Educational game about José Rizal; contributed to feature planning, gameplay requirements, clue collection and notebook mechanics.',
                'tech_stack' => 'Game design, project planning',
                'year' => '2026',
                'image_url' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Halinaw',
                'description' => 'Served as Lead Programmer on an academic role-playing battle game developed with Unity and C#.',
                'tech_stack' => 'Unity, C#',
                'year' => '',
                'image_url' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Thrift Shop Inventory and Reservation Management System',
                'description' => 'Laravel-based thrift shopping platform with inventory and categories, administrator and customer portals, shopping cart, product reservations, payments, and notifications.',
                'tech_stack' => 'PHP, Laravel 10, MySQL, Tailwind CSS, Alpine.js, JavaScript, Vite',
                'year' => '',
                'image_url' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Personal Portfolio',
                'description' => 'Laravel-based professional portfolio showcasing academic projects, technical competencies, leadership, and experience.',
                'tech_stack' => 'PHP, Laravel, SQLite, Bootstrap',
                'year' => '2026',
                'image_url' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'ICONCEAL',
                'description' => 'Research proposal for a virtual reality content moderation game using risk matrix-based escalation.',
                'tech_stack' => 'Virtual Reality, Gamification',
                'year' => '2026',
                'image_url' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Attendance Tracking System',
                'description' => 'Developed collaboratively with fellow IT trainees during OJT at iReply Back Office Services Inc. to support recording and monitoring attendance.',
                'tech_stack' => 'PHP 8.2, Laravel 11, MySQL, Blade, Bootstrap 5.3, JavaScript, Vite',
                'year' => '2026',
                'image_url' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        foreach ($projects as $project) {
            if (!\DB::table('projects')->where('title', $project['title'])->exists()) {
                \DB::table('projects')->insert($project);
            }
        }
    }
}

