<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create default admin test user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        // 2. Create courses
        $courses = [
            [
                'title' => 'Web Development',
                'code' => 'CS-101',
                'description' => 'Learn HTML, CSS, JavaScript, and PHP/Laravel basics to build modern web applications.',
                'credits' => 4,
            ],
            [
                'title' => 'Database Systems',
                'code' => 'CS-102',
                'description' => 'Introduction to relational databases, SQL queries, database design, and normalization.',
                'credits' => 3,
            ],
            [
                'title' => 'Data Structures & Algorithms',
                'code' => 'CS-103',
                'description' => 'Study of core data structures like stacks, queues, trees, and basic algorithm design.',
                'credits' => 4,
            ],
            [
                'title' => 'Computer Networks',
                'code' => 'CS-104',
                'description' => 'Understanding network architectures, protocols (TCP/IP), routing, and security.',
                'credits' => 3,
            ],
            [
                'title' => 'Artificial Intelligence',
                'code' => 'CS-105',
                'description' => 'Introduction to machine learning, search algorithms, and neural networks.',
                'credits' => 4,
            ],
        ];

        $createdCourses = [];
        foreach ($courses as $c) {
            $createdCourses[] = Course::create($c);
        }

        // 3. Create students
        $students = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '+1234567890',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '+1987654321',
            ],
            [
                'name' => 'Robert Johnson',
                'email' => 'robert.j@example.com',
                'phone' => '+1122334455',
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.d@example.com',
                'phone' => '+1555666777',
            ],
        ];

        foreach ($students as $index => $s) {
            $student = Student::create($s);
            
            // Enroll students in courses (Many-to-Many attachment)
            if ($index === 0) {
                $student->courses()->attach([$createdCourses[0]->id, $createdCourses[1]->id]);
            } elseif ($index === 1) {
                $student->courses()->attach([$createdCourses[1]->id, $createdCourses[2]->id]);
            } elseif ($index === 2) {
                $student->courses()->attach([$createdCourses[0]->id, $createdCourses[4]->id]);
            } elseif ($index === 3) {
                $student->courses()->attach([$createdCourses[2]->id, $createdCourses[3]->id, $createdCourses[4]->id]);
            }
        }
    }
}
