<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\Module;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $studentId = $request->user()->id;

        $courseIds = Enrollment::where('student_id', $studentId)->pluck('course_id');
        $modulesCount = Module::whereIn('course_id', $courseIds)->count();

        return view('siswa.dashboard', [
            'stats' => [
                'courses' => $courseIds->count(),
                'modules' => $modulesCount,
                'quizzes' => QuizAttempt::where('student_id', $studentId)->whereNotNull('submitted_at')->count(),
                'tasks' => 0,
                'avg_score' => round((float) Grade::where('student_id', $studentId)->avg('final_score'), 2),
            ],
        ]);
    }
}
