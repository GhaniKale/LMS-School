@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-semibold">Modul: {{ $course->title }}</h1>
            <p class="text-sm text-slate-500">Kelola materi dan urutan modul.</p>
        </div>
        <a href="{{ route('admin.courses.modules.create', $course) }}" class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm">
            Tambah Modul
        </a>
    </div>

    <div class="mt-6">
        <x-table>
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach ($modules as $module)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $module->title }}</td>
                        <td class="px-4 py-3">{{ $module->type }}</td>
                        <td class="px-4 py-3">{{ $module->order }}</td>
                        <td class="px-4 py-3">
                            @if ($module->is_locked)
                                <span class="rounded-full bg-rose-100 px-3 py-1 text-xs text-rose-600">Terkunci</span>
                            @else
                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs text-emerald-600">Aktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.courses.modules.edit', [$course, $module]) }}" class="rounded-xl border border-slate-200 px-3 py-1 text-xs text-slate-600">Edit</a>
                                <form method="POST" action="{{ route('admin.courses.modules.destroy', [$course, $module]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-rose-200 px-3 py-1 text-xs text-rose-600" onclick="return confirm('Hapus modul?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>
    </div>

    <div class="mt-4">{{ $modules->links() }}</div>
@endsection
