<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ModuleController extends Controller
{
    public function show(Request $request, Module $module)
    {
        $isEnrolled = Enrollment::where('student_id', $request->user()->id)
            ->where('course_id', $module->course_id)
            ->exists();

        if (! $isEnrolled) {
            abort(403);
        }

        return view('siswa.modules.show', [
            'module' => $module,
            'html' => $module->content ? Str::markdown($module->content) : '',
        ]);
    }
}
