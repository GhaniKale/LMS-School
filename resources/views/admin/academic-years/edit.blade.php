@extends('layouts.admin')

@section('content')
    <div class="max-w-2xl">
        <h1 class="font-display text-2xl font-semibold">Edit Tahun Ajaran</h1>

        <form method="POST" action="{{ route('admin.academic-years.update', $academicYear) }}" class="mt-6 space-y-4 rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="text-sm font-semibold">Nama</label>
                <input name="name" value="{{ old('name', $academicYear->name) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div class="flex items-center gap-2">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $academicYear->is_active)) class="h-4 w-4 rounded border-slate-300">
                <label for="is_active" class="text-sm text-slate-600">Jadikan aktif</label>
            </div>
            <div class="flex items-center gap-3">
                <button class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                <a href="{{ route('admin.academic-years.index') }}" class="text-sm text-slate-500">Batal</a>
            </div>
        </form>
    </div>
@endsection
