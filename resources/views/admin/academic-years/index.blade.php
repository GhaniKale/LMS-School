@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-semibold">Tahun Ajaran</h1>
            <p class="text-sm text-slate-500">Kelola tahun ajaran aktif.</p>
        </div>
        <a href="{{ route('admin.academic-years.create') }}" class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm">
            Tambah
        </a>
    </div>

    <div class="mt-6">
        <x-table>
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach ($years as $year)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $year->name }}</td>
                        <td class="px-4 py-3">
                            @if ($year->is_active)
                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600">Aktif</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.academic-years.edit', $year) }}" class="rounded-xl border border-slate-200 px-3 py-1 text-xs text-slate-600">Edit</a>
                                <form method="POST" action="{{ route('admin.academic-years.destroy', $year) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-rose-200 px-3 py-1 text-xs text-rose-600" onclick="return confirm('Hapus tahun ajaran?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>
    </div>

    <div class="mt-4">{{ $years->links() }}</div>
@endsection
