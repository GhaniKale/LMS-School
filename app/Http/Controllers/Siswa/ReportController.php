<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $grades = Grade::with(['course.academicYear', 'course.schoolClass', 'course.subject'])
            ->where('student_id', $request->user()->id)
            ->get()
            ->groupBy(fn ($grade) => optional($grade->course->academicYear)->name ?? 'Tanpa Tahun');

        return view('siswa.reports.index', [
            'groupedGrades' => $grades,
        ]);
    }
}
