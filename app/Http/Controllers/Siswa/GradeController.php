<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        return view('siswa.grades.index', [
            'grades' => Grade::with(['course.subject', 'course.teacher'])
                ->where('student_id', $request->user()->id)
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }
}
