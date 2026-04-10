<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $adminRole = Role::create(['name' => 'Admin', 'description' => 'Administrator']);
        $teacherRole = Role::create(['name' => 'Teacher', 'description' => 'Teacher']);
        $studentRole = Role::create(['name' => 'Student', 'description' => 'Student']);

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'phone' => '1234567890',
            'address' => 'Admin Address',
            'role_id' => $adminRole->id,
        ]);

        // Create teacher user
        $teacher = User::create([
            'name' => 'John Doe',
            'email' => 'teacher@example.com',
            'password' => Hash::make('password'),
            'phone' => '9876543210',
            'address' => 'Teacher Address',
            'role_id' => $teacherRole->id,
        ]);

        // Create sample course
        Course::create([
            'course_name' => 'Introduction to Web Development',
            'course_code' => 'CS101',
            'credit_hours' => 3,
            'teacher_id' => $teacher->id,
            'description' => 'Learn the basics of web development',
            'semester' => 'Spring 2024',
        ]);

        // Create student users
        for ($i = 1; $i <= 5; $i++) {
            $user = User::create([
                'name' => "Student $i",
                'email' => "student$i@example.com",
                'password' => Hash::make('password'),
                'phone' => "555000$i",
                'address' => "Student Address $i",
                'role_id' => $studentRole->id,
            ]);

            // Create student record
            Student::create([
                'user_id' => $user->id,
                'registration_number' => "REG000$i",
                'enrollment_year' => 2024,
                'department' => 'Computer Science',
                'cgpa' => 0,
            ]);
        }
    }
}
