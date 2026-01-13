@extends('layouts.admin')

@section('content')
    <div class="max-w-2xl">
        <h1 class="font-display text-2xl font-semibold">Edit Mata Pelajaran</h1>

        <form method="POST" action="{{ route('admin.subjects.update', $subject) }}" class="mt-6 space-y-4 rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="text-sm font-semibold">Nama</label>
                <input name="name" value="{{ old('name', $subject->name) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div class="flex items-center gap-3">
                <button class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                <a href="{{ route('admin.subjects.index') }}" class="text-sm text-slate-500">Batal</a>
            </div>
        </form>
    </div>
@endsection
