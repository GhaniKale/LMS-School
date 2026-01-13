<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Grade;
use App\Models\GradingWeight;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        return view('guru.grades.index', [
            'courses' => Course::with(['schoolClass', 'subject'])
                ->where('teacher_id', $request->user()->id)
                ->orderBy('title')
                ->get(),
        ]);
    }

    public function edit(Request $request, Course $course)
    {
        $this->ensureTeacherCourse($request, $course);

        $enrollments = $course->enrollments()->with('student')->get();
        $grades = Grade::where('course_id', $course->id)->get()->keyBy('student_id');
        $weights = GradingWeight::firstOrCreate(['course_id' => $course->id], [
            'quiz_weight' => 50,
            'task_weight' => 50,
        ]);

        foreach ($enrollments as $enrollment) {
            if (! $grades->has($enrollment->student_id)) {
                $grades[$enrollment->student_id] = Grade::create([
                    'course_id' => $course->id,
                    'student_id' => $enrollment->student_id,
                ]);
            }
        }

        return view('guru.grades.edit', [
            'course' => $course,
            'enrollments' => $enrollments,
            'grades' => $grades,
            'weights' => $weights,
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $this->ensureTeacherCourse($request, $course);

        $data = $request->validate([
            'quiz_weight' => ['nullable', 'integer', 'min:0', 'max:100'],
            'task_weight' => ['nullable', 'integer', 'min:0', 'max:100'],
            'quiz_score_avg' => ['array'],
            'quiz_score_avg.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'task_score_avg' => ['array'],
            'task_score_avg.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $weights = GradingWeight::firstOrCreate(['course_id' => $course->id], [
            'quiz_weight' => 50,
            'task_weight' => 50,
        ]);

        $quizWeight = $data['quiz_weight'] ?? $weights->quiz_weight;
        $taskWeight = $data['task_weight'] ?? $weights->task_weight;

        if (($quizWeight + $taskWeight) === 0) {
            $quizWeight = 50;
            $taskWeight = 50;
        }

        $weights->update([
            'quiz_weight' => $quizWeight,
            'task_weight' => $taskWeight,
        ]);

        $quizScores = $data['quiz_score_avg'] ?? [];
        $taskScores = $data['task_score_avg'] ?? [];

        foreach ($course->enrollments as $enrollment) {
            $studentId = $enrollment->student_id;

            $grade = Grade::firstOrCreate([
                'course_id' => $course->id,
                'student_id' => $studentId,
            ]);

            $quizScore = $quizScores[$studentId] ?? null;
            $taskScore = $taskScores[$studentId] ?? null;

            $final = $this->calculateFinalScore($quizScore, $taskScore, $quizWeight, $taskWeight);

            $grade->update([
                'quiz_score_avg' => $quizScore,
                'task_score_avg' => $taskScore,
                'final_score' => $final,
                'grade_letter' => $final !== null ? $this->gradeLetter($final) : null,
                'status' => 'tersimpan',
            ]);
        }

        return redirect()->route('guru.courses.grades.edit', $course)->with('success', 'Nilai berhasil disimpan.');
    }

    private function ensureTeacherCourse(Request $request, Course $course): void
    {
        if ($course->teacher_id !== $request->user()->id) {
            abort(403);
        }
    }

    private function calculateFinalScore(?float $quizScore, ?float $taskScore, int $quizWeight, int $taskWeight): ?float
    {
        if ($quizScore === null && $taskScore === null) {
            return null;
        }

        $quizPart = $quizScore !== null ? $quizScore * ($quizWeight / 100) : 0;
        $taskPart = $taskScore !== null ? $taskScore * ($taskWeight / 100) : 0;

        return round($quizPart + $taskPart, 2);
    }

    private function gradeLetter(float $score): string
    {
        return match (true) {
            $score >= 85 => 'A',
            $score >= 70 => 'B',
            $score >= 55 => 'C',
            default => 'D',
        };
    }
}
