<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use App\Models\Quiz;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $teacherId = $request->user()->id;

        return view('guru.dashboard', [
            'stats' => [
                'courses' => Course::where('teacher_id', $teacherId)->count(),
                'modules' => Module::whereHas('course', fn ($q) => $q->where('teacher_id', $teacherId))->count(),
                'quizzes' => Quiz::whereHas('course', fn ($q) => $q->where('teacher_id', $teacherId))->count(),
            ],
        ]);
    }
}
