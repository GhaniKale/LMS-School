@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-semibold">Courses</h1>
            <p class="text-sm text-slate-500">Kelola course per kelas & mapel.</p>
        </div>
        <a href="{{ route('admin.courses.create') }}" class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm">
            Tambah Course
        </a>
    </div>

    <div class="mt-6">
        <x-table>
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Course</th>
                    <th class="px-4 py-3">Kelas</th>
                    <th class="px-4 py-3">Mapel</th>
                    <th class="px-4 py-3">Guru</th>
                    <th class="px-4 py-3">Tahun</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach ($courses as $course)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $course->title }}</td>
                        <td class="px-4 py-3">{{ $course->schoolClass?->name }}</td>
                        <td class="px-4 py-3">{{ $course->subject?->name }}</td>
                        <td class="px-4 py-3">{{ $course->teacher?->name }}</td>
                        <td class="px-4 py-3">{{ $course->academicYear?->name }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.courses.edit', $course) }}" class="rounded-xl border border-slate-200 px-3 py-1 text-xs text-slate-600">Edit</a>
                                <a href="{{ route('admin.courses.modules.index', $course) }}" class="rounded-xl border border-blue-200 px-3 py-1 text-xs text-blue-600">Modul</a>
                                <a href="{{ route('admin.courses.quizzes.index', $course) }}" class="rounded-xl border border-purple-200 px-3 py-1 text-xs text-purple-600">Quiz</a>
                                <form method="POST" action="{{ route('admin.courses.destroy', $course) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-rose-200 px-3 py-1 text-xs text-rose-600" onclick="return confirm('Hapus course?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>
    </div>

    <div class="mt-4">{{ $courses->links() }}</div>
@endsection
