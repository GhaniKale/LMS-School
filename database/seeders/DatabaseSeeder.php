<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\GradingWeight;
use App\Models\Module;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin LMS',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $teacher = User::create([
            'name' => 'Guru IPA',
            'email' => 'guru@example.test',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        $student = User::create([
            'name' => 'Murid RPL',
            'email' => 'murid@example.test',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        $year = AcademicYear::create([
            'name' => '2024/2025',
            'is_active' => true,
        ]);

        $class = SchoolClass::create([
            'name' => 'XI RPL 1',
        ]);

        $subject = Subject::create([
            'name' => 'IPA',
        ]);

        $courseA = Course::create([
            'title' => 'Metamorfosis & Ekosistem',
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $year->id,
            'teacher_id' => $teacher->id,
            'description' => 'Materi tentang metamorfosis hewan dan keseimbangan ekosistem.',
        ]);

        $courseB = Course::create([
            'title' => 'Biologi Dasar',
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'academic_year_id' => $year->id,
            'teacher_id' => $teacher->id,
            'description' => 'Konsep dasar biologi untuk kelas XI.',
        ]);

        GradingWeight::create([
            'course_id' => $courseA->id,
            'quiz_weight' => 50,
            'task_weight' => 50,
        ]);

        GradingWeight::create([
            'course_id' => $courseB->id,
            'quiz_weight' => 50,
            'task_weight' => 50,
        ]);

        Module::create([
            'course_id' => $courseA->id,
            'title' => 'Metamorfosis',
            'type' => 'text',
            'content' => "# Metamorfosis\n\nMetamorfosis adalah proses perubahan bentuk pada hewan dari tahap awal hingga dewasa.\n\n- Metamorfosis sempurna: telur → larva → pupa → imago\n- Metamorfosis tidak sempurna: telur → nimfa → imago\n",
            'order' => 1,
            'is_locked' => false,
        ]);

        Module::create([
            'course_id' => $courseA->id,
            'title' => 'Quiz Metamorfosis',
            'type' => 'quiz',
            'order' => 2,
            'is_locked' => false,
        ]);

        $quiz = Quiz::create([
            'course_id' => $courseA->id,
            'title' => 'Quiz Metamorfosis',
            'time_limit' => 20,
            'attempts' => 2,
        ]);

        $question1 = Question::create([
            'quiz_id' => $quiz->id,
            'text' => 'Metamorfosis sempurna memiliki tahapan berikut:',
        ]);

        Option::insert([
            [
                'question_id' => $question1->id,
                'label' => 'A',
                'text' => 'Telur → larva → pupa → imago',
                'is_correct' => true,
            ],
            [
                'question_id' => $question1->id,
                'label' => 'B',
                'text' => 'Telur → nimfa → imago',
                'is_correct' => false,
            ],
            [
                'question_id' => $question1->id,
                'label' => 'C',
                'text' => 'Telur → pupa → imago',
                'is_correct' => false,
            ],
            [
                'question_id' => $question1->id,
                'label' => 'D',
                'text' => 'Telur → larva → imago',
                'is_correct' => false,
            ],
        ]);

        $question2 = Question::create([
            'quiz_id' => $quiz->id,
            'text' => 'Contoh hewan dengan metamorfosis tidak sempurna adalah:',
        ]);

        Option::insert([
            [
                'question_id' => $question2->id,
                'label' => 'A',
                'text' => 'Kupu-kupu',
                'is_correct' => false,
            ],
            [
                'question_id' => $question2->id,
                'label' => 'B',
                'text' => 'Lebah',
                'is_correct' => false,
            ],
            [
                'question_id' => $question2->id,
                'label' => 'C',
                'text' => 'Belalang',
                'is_correct' => true,
            ],
            [
                'question_id' => $question2->id,
                'label' => 'D',
                'text' => 'Nyamuk',
                'is_correct' => false,
            ],
        ]);

        Enrollment::create([
            'course_id' => $courseA->id,
            'student_id' => $student->id,
        ]);

        Enrollment::create([
            'course_id' => $courseB->id,
            'student_id' => $student->id,
        ]);

        Grade::create([
            'course_id' => $courseA->id,
            'student_id' => $student->id,
            'quiz_score_avg' => 95,
            'task_score_avg' => 100,
            'final_score' => 97.5,
            'grade_letter' => 'A',
            'status' => 'tersimpan',
        ]);
    }
}
