<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\Carbon;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::all();
        $teachers = Teacher::all();

        if ($students->count() == 0 || $teachers->count() == 0) {
            $this->command->info('No students or teachers found. Please run StudentSeeder and TeacherSeeder first.');
            return;
        }

        $subjects = [
            'Quran Recitation - Surah Al-Fatiha',
            'Tajweed Rules - Noon and Meem Rules',
            'Islamic Studies - Five Pillars of Islam',
            'Arabic Language - Basic Grammar',
            'Quran Memorization - Surah Al-Baqarah',
            'Islamic Ethics - Character Building',
            'Quran Recitation - Surah Al-Ikhlas',
            'Islamic History - Life of Prophet Muhammad',
            'Arabic Language - Vocabulary Building',
            'Quran Memorization - Surah Al-Imran',
        ];

        $statuses = ['scheduled', 'completed', 'cancelled'];
        $durations = [30, 45, 60, 90, 120];

        // Create lessons for the past 3 months
        for ($i = 0; $i < 50; $i++) {
            $student = $students->random();
            $teacher = $teachers->random();
            $duration = $durations[array_rand($durations)];
            $status = $statuses[array_rand($statuses)];
            
            // Generate random date within the past 3 months
            $lessonDate = Carbon::now()->subDays(rand(1, 90))->setHour(rand(8, 20))->setMinute(rand(0, 59));
            
            // Calculate total amount based on teacher's hourly rate and duration
            $hourlyRate = $teacher->hourly_rate ?? 50.00;
            $totalAmount = ($hourlyRate * $duration) / 60;

            Lesson::create([
                'student_id' => $student->id,
                'teacher_id' => $teacher->id,
                'subject' => $subjects[array_rand($subjects)],
                'description' => 'Comprehensive lesson covering various aspects of Islamic education.',
                'lesson_date' => $lessonDate,
                'duration_minutes' => $duration,
                'hourly_rate' => $hourlyRate,
                'total_amount' => $totalAmount,
                'status' => $status,
                'notes' => $status === 'completed' ? 'Lesson completed successfully. Student showed good progress.' : 
                         ($status === 'cancelled' ? 'Lesson cancelled due to scheduling conflict.' : 'Lesson scheduled.'),
            ]);
        }
    }
}
