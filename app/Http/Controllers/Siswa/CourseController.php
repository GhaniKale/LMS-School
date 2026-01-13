<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courseIds = Enrollment::where('student_id', $request->user()->id)->pluck('course_id');

        return view('siswa.courses.index', [
            'courses' => Course::with(['subject', 'teacher', 'schoolClass'])
                ->withCount('modules')
                ->whereIn('id', $courseIds)
                ->orderBy('title')
                ->paginate(10),
        ]);
    }

    public function show(Request $request, Course $course)
    {
        $this->ensureEnrollment($request, $course);

        return view('siswa.courses.show', [
            'course' => $course->load(['modules', 'quizzes', 'teacher', 'subject', 'schoolClass']),
        ]);
    }

    private function ensureEnrollment(Request $request, Course $course): void
    {
        $isEnrolled = Enrollment::where('student_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->exists();

        if (! $isEnrolled) {
            abort(403);
        }
    }
}
