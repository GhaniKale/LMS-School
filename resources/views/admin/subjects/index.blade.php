@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-semibold">Mata Pelajaran</h1>
            <p class="text-sm text-slate-500">Kelola daftar mapel.</p>
        </div>
        <a href="{{ route('admin.subjects.create') }}" class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm">
            Tambah
        </a>
    </div>

    <div class="mt-6">
        <x-table>
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach ($subjects as $subject)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $subject->name }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.subjects.edit', $subject) }}" class="rounded-xl border border-slate-200 px-3 py-1 text-xs text-slate-600">Edit</a>
                                <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-rose-200 px-3 py-1 text-xs text-rose-600" onclick="return confirm('Hapus mapel?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>
    </div>

    <div class="mt-4">{{ $subjects->links() }}</div>
@endsection
