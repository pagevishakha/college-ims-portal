<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure a placeholder file exists so demo achievements have something to preview/download
        if (! Storage::disk('public')->exists('achievements/placeholder.txt')) {
            Storage::disk('public')->put('achievements/placeholder.txt', 'This is a placeholder file for a seeded demo achievement.');
        }

        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@ims.edu',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $faculty = User::create([
            'name' => 'Dr. Anita Sharma',
            'email' => 'faculty@ims.edu',
            'password' => Hash::make('password'),
            'role' => 'faculty',
        ]);

        User::create([
            'name' => 'Prof. Vikram Rao',
            'email' => 'faculty2@ims.edu',
            'password' => Hash::make('password'),
            'role' => 'faculty',
        ]);

        // Primary demo student — this is the one to log in as during your demo,
        // it has a rich, varied history across every category and status.
        $student = User::create([
            'name' => 'Rahul Mehta',
            'email' => 'student@ims.edu',
            'password' => Hash::make('password'),
            'role' => 'student',
            'roll_number' => 'CS2023001',
            'branch' => 'Computer Science',
            'year' => '3rd Year',
        ]);

        // Additional students so faculty/admin dashboards have a realistic spread
        $students = [
            $student,
            User::create([
                'name' => 'Priya Nair',
                'email' => 'student2@ims.edu',
                'password' => Hash::make('password'),
                'role' => 'student',
                'roll_number' => 'CS2023002',
                'branch' => 'Computer Science',
                'year' => '3rd Year',
            ]),
            User::create([
                'name' => 'Arjun Verma',
                'email' => 'student3@ims.edu',
                'password' => Hash::make('password'),
                'role' => 'student',
                'roll_number' => 'EC2023014',
                'branch' => 'Electronics & Communication',
                'year' => '2nd Year',
            ]),
            User::create([
                'name' => 'Sneha Kulkarni',
                'email' => 'student4@ims.edu',
                'password' => Hash::make('password'),
                'role' => 'student',
                'roll_number' => 'ME2022007',
                'branch' => 'Mechanical Engineering',
                'year' => '4th Year',
            ]),
            User::create([
                'name' => 'Karan Deshmukh',
                'email' => 'student5@ims.edu',
                'password' => Hash::make('password'),
                'role' => 'student',
                'roll_number' => 'CS2023045',
                'branch' => 'Computer Science',
                'year' => '1st Year',
            ]),
        ];

        // (title, category, description, status, remark)
        $catalogue = [
            ['Summer Internship at TCS', 'Internship', 'Completed an 8-week backend development internship focused on Spring Boot microservices.', 'Approved', 'Verified with offer letter. Great initiative.'],
            ['AWS Cloud Practitioner Certification', 'Certificate', 'Earned the AWS Certified Cloud Practitioner credential after a 6-week prep course.', 'Approved', 'Verified with AWS portal. Well done.'],
            ['Smart India Hackathon — Finalist', 'Competition', 'Reached the national finals building an IoT-based irrigation monitoring system.', 'Approved', 'Excellent teamwork, certificate confirmed.'],
            ['IEEE Paper: Edge Computing for Rural Networks', 'Paper Publication', 'Co-authored and presented a paper at a regional IEEE student conference.', 'Pending', null],
            ['Google Summer of Code 2026', 'Internship', 'Contributing to an open-source observability project under GSoC.', 'Pending', null],
            ['Data Structures Certification — Coursera', 'Certificate', 'Completed the Data Structures and Algorithms specialization.', 'Pending', null],
            ['Inter-College Hackathon 2026', 'Competition', 'Built a campus navigation app in a 24-hour hackathon; placed 2nd.', 'Approved', 'Certificate matches college records.'],
            ['Research Note: ML for Crop Yield Prediction', 'Paper Publication', 'Submitted a short paper to a student research symposium.', 'Rejected', 'Please resubmit with the symposium acceptance letter attached.'],
            ['Winter Internship at Infosys', 'Internship', 'Worked on internal tooling for the QA team during winter break.', 'Approved', 'Confirmed with HR letter.'],
            ['Codeforces Div 2 — Top 5%', 'Competition', 'Consistent top-5% finishes across three consecutive Div 2 rounds.', 'Pending', null],
            ['Azure Fundamentals Certification', 'Certificate', 'Completed AZ-900 certification exam.', 'Rejected', 'Certificate image was unreadable — please re-upload a clearer scan.'],
            ['College Robotics Club — Best Project', 'Competition', 'Won best project award at the annual robotics showcase.', 'Approved', 'Great work, photos on file.'],
        ];

        $i = 0;
        foreach ($students as $s) {
            // Each student gets 2–3 achievements from the catalogue, cycled through
            $count = $s->id === $student->id ? 4 : rand(2, 3);

            for ($n = 0; $n < $count; $n++) {
                [$title, $category, $description, $status, $remark] = $catalogue[$i % count($catalogue)];
                $i++;

                Achievement::create([
                    'user_id' => $s->id,
                    'title' => $title,
                    'category' => $category,
                    'description' => $description,
                    'file_path' => 'achievements/placeholder.txt',
                    'status' => $status,
                    'remark' => $remark,
                    'reviewed_by' => $status === 'Pending' ? null : $faculty->id,
                    'reviewed_at' => $status === 'Pending' ? null : now()->subDays(rand(1, 14)),
                ]);
            }
        }
    }
}
