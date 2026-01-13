<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Option;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class QuizController extends Controller
{
    public function start(Request $request, Quiz $quiz)
    {
        $this->ensureEnrollment($request, $quiz->course_id);

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $request->user()->id)
            ->count();

        if ($attempts >= $quiz->attempts) {
            return redirect()->route('siswa.courses.show', $quiz->course_id)
                ->with('error', 'Batas percobaan quiz sudah habis.');
        }

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $request->user()->id,
            'started_at' => Carbon::now(),
        ]);

        return redirect()->route('siswa.quizzes.attempt', [$quiz, $attempt]);
    }

    public function attempt(Request $request, Quiz $quiz, QuizAttempt $attempt)
    {
        $this->ensureAttempt($request, $quiz, $attempt);

        $quiz->load('questions.options');
        $answers = $attempt->answers()->get()->keyBy('question_id');

        return view('siswa.quizzes.attempt', [
            'quiz' => $quiz,
            'attempt' => $attempt,
            'answers' => $answers,
        ]);
    }

    public function saveAnswer(Request $request, Quiz $quiz, QuizAttempt $attempt)
    {
        $this->ensureAttempt($request, $quiz, $attempt);

        $data = $request->validate([
            'question_id' => ['required', 'exists:questions,id'],
            'option_id' => ['required', 'exists:options,id'],
        ]);

        $option = Option::with('question')->findOrFail($data['option_id']);

        if ($option->question_id !== (int) $data['question_id']) {
            abort(422);
        }

        $isCorrect = $option->is_correct;

        QuizAnswer::updateOrCreate([
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $data['question_id'],
        ], [
            'option_id' => $data['option_id'],
            'is_correct' => $isCorrect,
        ]);

        return response()->json(['saved' => true]);
    }

    public function submit(Request $request, Quiz $quiz, QuizAttempt $attempt)
    {
        $this->ensureAttempt($request, $quiz, $attempt);

        $total = $quiz->questions()->count();
        $correct = $attempt->answers()->where('is_correct', true)->count();
        $score = $total > 0 ? round(($correct / $total) * 100, 2) : 0;

        $attempt->update([
            'submitted_at' => Carbon::now(),
            'score' => $score,
        ]);

        return redirect()->route('siswa.quizzes.result', [$quiz, $attempt]);
    }

    public function result(Request $request, Quiz $quiz, QuizAttempt $attempt)
    {
        $this->ensureAttempt($request, $quiz, $attempt);

        $quiz->load('questions.options');
        $answers = $attempt->answers()->get()->keyBy('question_id');

        return view('siswa.quizzes.result', [
            'quiz' => $quiz,
            'attempt' => $attempt,
            'answers' => $answers,
            'total' => $quiz->questions->count(),
            'correct' => $attempt->answers()->where('is_correct', true)->count(),
        ]);
    }

    private function ensureEnrollment(Request $request, int $courseId): void
    {
        $isEnrolled = Enrollment::where('student_id', $request->user()->id)
            ->where('course_id', $courseId)
            ->exists();

        if (! $isEnrolled) {
            abort(403);
        }
    }

    private function ensureAttempt(Request $request, Quiz $quiz, QuizAttempt $attempt): void
    {
        if ($attempt->quiz_id !== $quiz->id || $attempt->student_id !== $request->user()->id) {
            abort(403);
        }
    }
}
