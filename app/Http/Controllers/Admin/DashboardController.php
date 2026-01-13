<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'courses' => Course::count(),
                'modules' => Module::count(),
                'quizzes' => Quiz::count(),
                'grades' => Grade::count(),
            ],
        ]);
    }
}
