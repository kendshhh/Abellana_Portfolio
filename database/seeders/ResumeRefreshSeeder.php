<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResumeRefreshSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            DB::table('profiles')->where('id', 1)->update([
                'full_name' => 'Kendra Lynne R. Abellana',
                'title' => 'Project Management | DevOps | Software Development',
                'bio' => 'Computer Science student with hands-on experience in collaborative software development, project coordination, DevOps, and organizational leadership. Skilled in project planning, requirements analysis, CI/CD workflows, software testing, and technical documentation. Passionate about developing practical technology solutions, improving software delivery, and achieving quality results through effective teamwork.',
                'email' => 'k.abellanaaa@gmail.com',
                'location' => 'Silay City, Negros Occidental, Philippines',
                'updated_at' => now(),
            ]);
            DB::table('contacts')
                ->where('profile_id', 1)
                ->where('label', 'Primary')
                ->update([
                    'linkedin_url' => 'https://www.linkedin.com/in/itsmekendra/',
                    'instagram_url' => 'https://www.instagram.com/_kendshhh/',
                    'updated_at' => now(),
                ]);
            DB::table('educations')->where('profile_id', 1)->where('start_year', 2023)->update(['end_year'=>2027,'description'=>'Bachelor of Science in Computer Science. Expected graduation: 2027.','updated_at'=>now()]);
            DB::table('educations')->where('profile_id', 1)->where('start_year', 2021)->update(['grade'=>'High Honors','description'=>'Senior High School – STEM Strand. Graduated with High Honors.','updated_at'=>now()]);
            $experiences = [
                ['Deputy Officer under the Batch Representative','College of Computing Studies - USLS','Supported batch representation, student engagement, communication and coordination of college initiatives.','2026–2027'],
                ['On-the-Job Trainee','iReply Back Office Services Inc.','Collaborated with fellow IT trainees at iReply Back Office Services Inc. to develop an Attendance Tracking System, contributing to project planning, implementation, and testing.','2026'],
                ['Vice Mayor','Classroom','Assisted in class leadership, activity coordination and student representation.','2025'],
                ['Executive Secretary','Amazon Web Services Learning Club - USLS','Managed documentation, communications, team coordination and technical events, including AWS Community Day Visayas 2024.','2024'],
                ['Class Mayor','Classroom','Represented students, coordinated activities and facilitated communication between students and faculty.','2024'],
                ['Budget and Finance Undersecretary','Computer Science Society - USLS','Assisted in budget planning, financial documentation, expense monitoring and resource allocation.','2023'],
            ];
            foreach ($experiences as [$role,$organization,$description,$year]) {
                DB::table('experiences')->updateOrInsert(compact('role','organization'), ['description'=>$description,'year'=>$year,'updated_at'=>now()]);
            }
            $internship = DB::table('experiences')
                ->where('organization', 'iReply Back Office Services Inc.')
                ->whereIn('role', ['IT Intern (OJT)', 'On-the-Job Trainee'])
                ->exists();
            if ($internship) {
                DB::table('experiences')
                    ->where('organization', 'iReply Back Office Services Inc.')
                    ->whereIn('role', ['IT Intern (OJT)', 'On-the-Job Trainee'])
                    ->update([
                        'description' => 'Collaborated with fellow IT trainees at iReply Back Office Services Inc. to develop an Attendance Tracking System, contributing to project planning, implementation, and testing.',
                        'year' => '2026',
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('experiences')->updateOrInsert(
                    ['role' => 'On-the-Job Trainee', 'organization' => 'iReply Back Office Services Inc.'],
                    [
                        'description' => 'Collaborated with fellow IT trainees at iReply Back Office Services Inc. to develop an Attendance Tracking System, contributing to project planning, implementation, and testing.',
                        'year' => '2026',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
            $projects = [
                ['MotionGuard','Real-time motion-tracking self-defense fitness game integrating Unity, MediaPipe and human pose estimation.','Unity, C#, MediaPipe'],
                ['PhishLens','PhishLens is an AI-powered Chrome extension built with HTML, CSS, and JavaScript. Its AI review uses local TF-IDF, Llama, KRR, and LightGBM models, with a Python/FastAPI backend and Neon PostgreSQL. Google Gemini is an optional server-side provider through Google’s google-genai SDK. My DevOps contributions included CI/CD workflows, GitHub Actions troubleshooting, CRUD validation, acceptance testing, and pull request verification.','Chrome Extension, HTML, CSS, JavaScript, Python, FastAPI, Neon PostgreSQL, TF-IDF, Llama, KRR, LightGBM, Google Gemini, google-genai SDK, GitHub Actions'],
                ['Salinlahi','Contributed to gameplay design, feature planning, user flows, requirements analysis and implementation documentation for an educational game about José Rizal.','Game Design, Project Management'],
                ['Halinaw','Served as Lead Programmer on an academic role-playing battle game developed with Unity and C#.','Unity, C#'],
                ['Thrift Shop Inventory and Reservation Management System','Full-stack thrift shopping platform with administrator and customer portals, inventory, shopping cart, reservations, payment settings, notifications and branding.','PHP, Laravel 10, MySQL, Tailwind CSS, Alpine.js, Vite'],
                ['Personal Portfolio','Laravel-based professional portfolio showcasing academic achievements, technical competencies, leadership and software projects.','PHP, Laravel, SQLite, Bootstrap'],
                ['Attendance Tracking System','Developed collaboratively with fellow IT trainees during OJT at iReply Back Office Services Inc. to support recording and monitoring attendance.','PHP 8.2, Laravel 11, MySQL, Blade, Bootstrap 5.3, JavaScript, Vite'],
            ];
            $liveUrls = [
                'Personal Portfolio' => 'https://abellana-portfolio-psi.vercel.app',
            ];
            foreach ($projects as [$title,$description,$tech_stack]) {
                $key = ['title'=>$title];
                $values = compact('description','tech_stack') + ['updated_at'=>now()];
                if (isset($liveUrls[$title])) {
                    $values['live_url'] = $liveUrls[$title];
                }
                if (!DB::table('projects')->where($key)->exists()) {
                    $values += ['year'=>'2026','image_url'=>null,'created_at'=>now()];
                }
                DB::table('projects')->updateOrInsert($key,$values);
            }
            $this->call(SkillsTableSeeder::class);
        });
    }
}

