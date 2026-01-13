<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $query = Grade::with(['course', 'student']);

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->input('course_id'));
        }

        return view('admin.grades.index', [
            'grades' => $query->orderByDesc('id')->paginate(10)->withQueryString(),
            'courses' => Course::orderBy('title')->get(),
        ]);
    }
}
