<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        return view('guru.courses.index', [
            'courses' => Course::with(['subject', 'schoolClass', 'academicYear'])
                ->where('teacher_id', $request->user()->id)
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }
}
