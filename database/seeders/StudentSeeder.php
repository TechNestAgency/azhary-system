<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use Carbon\Carbon;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'name' => 'Ahmed Hassan',
                'status' => 'Active',
                'package' => 'Premium',
                'start_date' => '2024-01-15',
                'student_number' => 'STU001',
                'teacher' => 'Dr. Sarah Johnson',
                'teacher_hourly_rate' => 50.00,
                'student_hourly_rate' => 75.00,
                'phone_number' => '+1234567890',
                'email' => 'ahmed.hassan@example.com',
                'remarks' => 'Excellent progress in advanced mathematics',
            ],
            [
                'name' => 'Fatima Ali',
                'status' => 'Active',
                'package' => 'Standard',
                'start_date' => '2024-02-20',
                'student_number' => 'STU002',
                'teacher' => 'Prof. Michael Brown',
                'teacher_hourly_rate' => 45.00,
                'student_hourly_rate' => 65.00,
                'phone_number' => '+1234567891',
                'email' => 'fatima.ali@example.com',
                'remarks' => 'Strong foundation in physics',
            ],
            [
                'name' => 'Omar Khalil',
                'status' => 'Pending',
                'package' => 'Basic',
                'start_date' => '2024-03-10',
                'student_number' => 'STU003',
                'teacher' => 'Dr. Sarah Johnson',
                'teacher_hourly_rate' => 40.00,
                'student_hourly_rate' => 55.00,
                'phone_number' => '+1234567892',
                'email' => 'omar.khalil@example.com',
                'remarks' => 'New student, needs assessment',
            ],
            [
                'name' => 'Aisha Mohammed',
                'status' => 'Active',
                'package' => 'Premium',
                'start_date' => '2024-04-05',
                'student_number' => 'STU004',
                'teacher' => 'Prof. Michael Brown',
                'teacher_hourly_rate' => 55.00,
                'student_hourly_rate' => 80.00,
                'phone_number' => '+1234567893',
                'email' => 'aisha.mohammed@example.com',
                'remarks' => 'Outstanding performance in chemistry',
            ],
            [
                'name' => 'Yusuf Ibrahim',
                'status' => 'Inactive',
                'package' => 'Standard',
                'start_date' => '2024-05-12',
                'student_number' => 'STU005',
                'teacher' => 'Dr. Sarah Johnson',
                'teacher_hourly_rate' => 42.00,
                'student_hourly_rate' => 60.00,
                'phone_number' => '+1234567894',
                'email' => 'yusuf.ibrahim@example.com',
                'remarks' => 'Temporarily suspended due to health issues',
            ],
            [
                'name' => 'Noor Ahmed',
                'status' => 'Active',
                'package' => 'Premium',
                'start_date' => '2024-06-18',
                'student_number' => 'STU006',
                'teacher' => 'Prof. Michael Brown',
                'teacher_hourly_rate' => 48.00,
                'student_hourly_rate' => 70.00,
                'phone_number' => '+1234567895',
                'email' => 'noor.ahmed@example.com',
                'remarks' => 'Excellent in biology and lab work',
            ],
            [
                'name' => 'Zainab Hassan',
                'status' => 'Active',
                'package' => 'Basic',
                'start_date' => '2024-07-22',
                'student_number' => 'STU007',
                'teacher' => 'Dr. Sarah Johnson',
                'teacher_hourly_rate' => 38.00,
                'student_hourly_rate' => 50.00,
                'phone_number' => '+1234567896',
                'email' => 'zainab.hassan@example.com',
                'remarks' => 'Good progress in mathematics fundamentals',
            ],
            [
                'name' => 'Khalid Omar',
                'status' => 'Pending',
                'package' => 'Standard',
                'start_date' => '2024-08-30',
                'student_number' => 'STU008',
                'teacher' => 'Prof. Michael Brown',
                'teacher_hourly_rate' => 44.00,
                'student_hourly_rate' => 62.00,
                'phone_number' => '+1234567897',
                'email' => 'khalid.omar@example.com',
                'remarks' => 'Awaiting documentation completion',
            ],
            [
                'name' => 'Mariam Ali',
                'status' => 'Active',
                'package' => 'Premium',
                'start_date' => '2024-09-14',
                'student_number' => 'STU009',
                'teacher' => 'Dr. Sarah Johnson',
                'teacher_hourly_rate' => 52.00,
                'student_hourly_rate' => 78.00,
                'phone_number' => '+1234567898',
                'email' => 'mariam.ali@example.com',
                'remarks' => 'Exceptional talent in computer science',
            ],
            [
                'name' => 'Hassan Yusuf',
                'status' => 'Active',
                'package' => 'Standard',
                'start_date' => '2024-10-08',
                'student_number' => 'STU010',
                'teacher' => 'Prof. Michael Brown',
                'teacher_hourly_rate' => 46.00,
                'student_hourly_rate' => 68.00,
                'phone_number' => '+1234567899',
                'email' => 'hassan.yusuf@example.com',
                'remarks' => 'Strong analytical skills in physics',
            ],
            [
                'name' => 'Layla Ahmed',
                'status' => 'Active',
                'package' => 'Basic',
                'start_date' => '2024-11-25',
                'student_number' => 'STU011',
                'teacher' => 'Dr. Sarah Johnson',
                'teacher_hourly_rate' => 36.00,
                'student_hourly_rate' => 48.00,
                'phone_number' => '+1234567800',
                'email' => 'layla.ahmed@example.com',
                'remarks' => 'Making steady progress in chemistry',
            ],
            [
                'name' => 'Adam Khalil',
                'status' => 'Active',
                'package' => 'Premium',
                'start_date' => '2024-12-03',
                'student_number' => 'STU012',
                'teacher' => 'Prof. Michael Brown',
                'teacher_hourly_rate' => 54.00,
                'student_hourly_rate' => 82.00,
                'phone_number' => '+1234567801',
                'email' => 'adam.khalil@example.com',
                'remarks' => 'Advanced level student in mathematics',
            ],
        ];

        foreach ($students as $studentData) {
            Student::create($studentData);
        }
    }
}
