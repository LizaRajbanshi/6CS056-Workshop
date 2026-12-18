<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['Aarav Sharma', 'aarav.sharma@example.com', '9801000001', 'Kathmandu', '2000-03-14'],
            ['Sita Rai', 'sita.rai@example.com', '9801000002', 'Biratnagar', '1999-07-22'],
            ['Bikash Thapa', 'bikash.thapa@example.com', '9801000003', 'Pokhara', '2001-01-09'],
            ['Anita Gurung', 'anita.gurung@example.com', '9801000004', 'Lalitpur', '2002-11-30'],
            ['Rohan Karki', 'rohan.karki@example.com', '9801000005', 'Dharan', '1998-05-18'],
            ['Priya Adhikari', 'priya.adhikari@example.com', '9801000006', 'Bhaktapur', '2000-09-02'],
            ['Nabin Shrestha', 'nabin.shrestha@example.com', '9801000007', 'Butwal', '2001-12-25'],
            ['Kriti Joshi', 'kriti.joshi@example.com', '9801000008', 'Janakpur', '1999-04-06'],
            ['Suman Magar', 'suman.magar@example.com', '9801000009', 'Hetauda', '2002-08-19'],
            ['Maya Tamang', 'maya.tamang@example.com', '9801000010', 'Itahari', '2000-06-11'],
        ];

        foreach ($students as [$name, $email, $phone, $address, $dob]) {
            Student::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'phone' => $phone,
                    'address' => $address,
                    'date_of_birth' => $dob,
                ]
            );
        }

        $courses = [
            ['Laravel Fundamentals', 'Build MVC web apps with Laravel', 8, 12000, 'Medium', true],
            ['HTML and CSS Basics', 'Learn to build and style web pages', 4, 5000, 'Easy', true],
            ['JavaScript Essentials', 'Core JavaScript and DOM programming', 6, 9000, 'Medium', true],
            ['Advanced PHP', 'OOP, namespaces and Composer', 8, 11000, 'Hard', true],
            ['Database Design with MySQL', 'Tables, keys and SQL queries', 5, 8000, 'Medium', true],
            ['React for Beginners', 'Components, state and props', 6, 10000, 'Medium', false],
            ['Python Programming', 'Python syntax and small projects', 6, 7500, 'Easy', true],
            ['Data Structures and Algorithms', 'Problem solving and complexity', 10, 15000, 'Hard', true],
            ['Git and GitHub', 'Version control for teams', 2, 3000, 'Easy', false],
            ['Full Stack Project Lab', 'Build and deploy a complete app', 12, 20000, 'Hard', true],
        ];

        $admin = User::where('email', 'admin@example.com')->first();

        foreach ($courses as [$name, $description, $duration, $fee, $difficulty, $active]) {
            $admin->courses()->updateOrCreate(
                ['name' => $name],
                [
                    'description' => $description,
                    'duration' => $duration,
                    'fee' => $fee,
                    'difficulty' => $difficulty,
                    'is_active' => $active,
                ]
            );
        }
    }
}