<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class CourseQuizController extends Controller
{
    public function index(Request $request, Course $course)
    {
        $this->ensureTeacherCourse($request, $course);

        return view('guru.quizzes.index', [
            'course' => $course,
            'quizzes' => $course->quizzes()->withCount('questions')->paginate(10),
        ]);
    }

    public function create(Request $request, Course $course)
    {
        $this->ensureTeacherCourse($request, $course);

        return view('guru.quizzes.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->ensureTeacherCourse($request, $course);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'time_limit' => ['nullable', 'integer', 'min:1'],
            'attempts' => ['nullable', 'integer', 'min:1'],
        ]);

        $course->quizzes()->create([
            'title' => $data['title'],
            'time_limit' => $data['time_limit'] ?? null,
            'attempts' => $data['attempts'] ?? 1,
        ]);

        return redirect()->route('guru.courses.quizzes.index', $course)->with('success', 'Quiz berhasil ditambahkan.');
    }

    public function edit(Request $request, Course $course, Quiz $quiz)
    {
        $this->ensureTeacherCourse($request, $course);
        $this->ensureCourseQuiz($course, $quiz);

        return view('guru.quizzes.edit', [
            'course' => $course,
            'quiz' => $quiz->load('questions.options'),
        ]);
    }

    public function update(Request $request, Course $course, Quiz $quiz)
    {
        $this->ensureTeacherCourse($request, $course);
        $this->ensureCourseQuiz($course, $quiz);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'time_limit' => ['nullable', 'integer', 'min:1'],
            'attempts' => ['nullable', 'integer', 'min:1'],
        ]);

        $quiz->update([
            'title' => $data['title'],
            'time_limit' => $data['time_limit'] ?? null,
            'attempts' => $data['attempts'] ?? 1,
        ]);

        return redirect()->route('guru.courses.quizzes.edit', [$course, $quiz])
            ->with('success', 'Quiz berhasil diperbarui.');
    }

    public function destroy(Request $request, Course $course, Quiz $quiz)
    {
        $this->ensureTeacherCourse($request, $course);
        $this->ensureCourseQuiz($course, $quiz);

        $quiz->delete();

        return redirect()->route('guru.courses.quizzes.index', $course)->with('success', 'Quiz berhasil dihapus.');
    }

    public function storeQuestion(Request $request, Course $course, Quiz $quiz)
    {
        $this->ensureTeacherCourse($request, $course);
        $this->ensureCourseQuiz($course, $quiz);

        $data = $request->validate([
            'text' => ['required', 'string'],
        ]);

        $quiz->questions()->create($data);

        return redirect()->route('guru.courses.quizzes.edit', [$course, $quiz])
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function destroyQuestion(Request $request, Course $course, Quiz $quiz, Question $question)
    {
        $this->ensureTeacherCourse($request, $course);
        $this->ensureCourseQuiz($course, $quiz);

        if ($question->quiz_id !== $quiz->id) {
            abort(404);
        }

        $question->delete();

        return redirect()->route('guru.courses.quizzes.edit', [$course, $quiz])
            ->with('success', 'Soal berhasil dihapus.');
    }

    public function storeOption(Request $request, Course $course, Quiz $quiz, Question $question)
    {
        $this->ensureTeacherCourse($request, $course);
        $this->ensureCourseQuiz($course, $quiz);

        if ($question->quiz_id !== $quiz->id) {
            abort(404);
        }

        $data = $request->validate([
            'label' => ['required', 'string', 'max:2'],
            'text' => ['required', 'string'],
            'is_correct' => ['nullable', 'boolean'],
        ]);

        $data['is_correct'] = (bool) ($data['is_correct'] ?? false);

        if ($data['is_correct']) {
            Option::where('question_id', $question->id)->update(['is_correct' => false]);
        }

        $question->options()->create($data);

        return redirect()->route('guru.courses.quizzes.edit', [$course, $quiz])
            ->with('success', 'Opsi berhasil ditambahkan.');
    }

    public function destroyOption(Request $request, Course $course, Quiz $quiz, Question $question, Option $option)
    {
        $this->ensureTeacherCourse($request, $course);
        $this->ensureCourseQuiz($course, $quiz);

        if ($question->quiz_id !== $quiz->id || $option->question_id !== $question->id) {
            abort(404);
        }

        $option->delete();

        return redirect()->route('guru.courses.quizzes.edit', [$course, $quiz])
            ->with('success', 'Opsi berhasil dihapus.');
    }

    private function ensureTeacherCourse(Request $request, Course $course): void
    {
        if ($course->teacher_id !== $request->user()->id) {
            abort(403);
        }
    }

    private function ensureCourseQuiz(Course $course, Quiz $quiz): void
    {
        if ($quiz->course_id !== $course->id) {
            abort(404);
        }
    }
}
