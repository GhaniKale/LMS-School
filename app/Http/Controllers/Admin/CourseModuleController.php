<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;

class CourseModuleController extends Controller
{
    public function index(Course $course)
    {
        return view('admin.modules.index', [
            'course' => $course,
            'modules' => $course->modules()->paginate(10),
        ]);
    }

    public function create(Course $course)
    {
        return view('admin.modules.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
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

        return redirect()->route('admin.courses.modules.index', $course)->with('success', 'Modul berhasil ditambahkan.');
    }

    public function edit(Course $course, Module $module)
    {
        $this->ensureCourseModule($course, $module);

        return view('admin.modules.edit', compact('course', 'module'));
    }

    public function update(Request $request, Course $course, Module $module)
    {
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

        return redirect()->route('admin.courses.modules.index', $course)->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroy(Course $course, Module $module)
    {
        $this->ensureCourseModule($course, $module);

        $module->delete();

        return redirect()->route('admin.courses.modules.index', $course)->with('success', 'Modul berhasil dihapus.');
    }

    private function ensureCourseModule(Course $course, Module $module): void
    {
        if ($module->course_id !== $course->id) {
            abort(404);
        }
    }
}
