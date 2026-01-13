<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;

class CourseModuleController extends Controller
{
    public function index(Request $request, Course $course)
    {
        $this->ensureTeacherCourse($request, $course);

        return view('guru.modules.index', [
            'course' => $course,
            'modules' => $course->modules()->paginate(10),
        ]);
    }

    public function create(Request $request, Course $course)
    {
        $this->ensureTeacherCourse($request, $course);

        return view('guru.modules.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->ensureTeacherCourse($request, $course);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:text,quiz'],
            'content' => ['nullable', 'string'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_locked' => ['nullable', 'boolean'],
        ]);

        $data['order'] = $data['order'] ?? 0;
        $data['is_locked'] = (bool) ($data['is_locked'] ?? false);

        $course->modules()->create($data);

        return redirect()->route('guru.courses.modules.index', $course)->with('success', 'Modul berhasil ditambahkan.');
    }

    public function edit(Request $request, Course $course, Module $module)
    {
        $this->ensureTeacherCourse($request, $course);
        $this->ensureCourseModule($course, $module);

        return view('guru.modules.edit', compact('course', 'module'));
    }

    public function update(Request $request, Course $course, Module $module)
    {
        $this->ensureTeacherCourse($request, $course);
        $this->ensureCourseModule($course, $module);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:text,quiz'],
            'content' => ['nullable', 'string'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_locked' => ['nullable', 'boolean'],
        ]);

        $data['order'] = $data['order'] ?? 0;
        $data['is_locked'] = (bool) ($data['is_locked'] ?? false);

        $module->update($data);

        return redirect()->route('guru.courses.modules.index', $course)->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroy(Request $request, Course $course, Module $module)
    {
        $this->ensureTeacherCourse($request, $course);
        $this->ensureCourseModule($course, $module);

        $module->delete();

        return redirect()->route('guru.courses.modules.index', $course)->with('success', 'Modul berhasil dihapus.');
    }

    private function ensureTeacherCourse(Request $request, Course $course): void
    {
        if ($course->teacher_id !== $request->user()->id) {
            abort(403);
        }
    }

    private function ensureCourseModule(Course $course, Module $module): void
    {
        if ($module->course_id !== $course->id) {
            abort(404);
        }
    }
}
