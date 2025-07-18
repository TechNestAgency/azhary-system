<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Teacher;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.hassan@quranacademy.com',
                'phone_number' => '+966501234567',
                'specialization' => 'Quran Recitation',
                'hourly_rate' => 50.00,
                'status' => 'active',
                'join_date' => '2024-01-15',
                'remarks' => 'Expert in Tajweed and Qiraat',
            ],
            [
                'name' => 'Fatima Al-Zahra',
                'email' => 'fatima.alzahra@quranacademy.com',
                'phone_number' => '+966502345678',
                'specialization' => 'Islamic Studies',
                'hourly_rate' => 45.00,
                'status' => 'active',
                'join_date' => '2024-02-01',
                'remarks' => 'Specializes in Islamic history and jurisprudence',
            ],
            [
                'name' => 'Omar Khalil',
                'email' => 'omar.khalil@quranacademy.com',
                'phone_number' => '+966503456789',
                'specialization' => 'Arabic Language',
                'hourly_rate' => 40.00,
                'status' => 'active',
                'join_date' => '2024-03-10',
                'remarks' => 'Modern Standard Arabic and Classical Arabic',
            ],
            [
                'name' => 'Aisha Rahman',
                'email' => 'aisha.rahman@quranacademy.com',
                'phone_number' => '+966504567890',
                'specialization' => 'Quran Memorization',
                'hourly_rate' => 55.00,
                'status' => 'active',
                'join_date' => '2024-01-20',
                'remarks' => 'Hafizah with 10+ years of teaching experience',
            ],
            [
                'name' => 'Yusuf Ibrahim',
                'email' => 'yusuf.ibrahim@quranacademy.com',
                'phone_number' => '+966505678901',
                'specialization' => 'Islamic Ethics',
                'hourly_rate' => 42.00,
                'status' => 'active',
                'join_date' => '2024-04-05',
                'remarks' => 'Focus on character building and moral values',
            ],
        ];

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }
    }
}
