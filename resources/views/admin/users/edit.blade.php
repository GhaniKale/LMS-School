@extends('layouts.admin')

@section('content')
    <div class="max-w-2xl">
        <h1 class="font-display text-2xl font-semibold">Edit User</h1>
        <p class="text-sm text-slate-500">Perbarui data user.</p>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-6 space-y-4 rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="text-sm font-semibold">Nama</label>
                <input name="name" value="{{ old('name', $user->name) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div>
                <label class="text-sm font-semibold">Email</label>
                <input name="email" type="email" value="{{ old('email', $user->email) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div>
                <label class="text-sm font-semibold">Role</label>
                <select name="role" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                    @foreach (['admin' => 'Admin', 'guru' => 'Guru', 'siswa' => 'Siswa'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold">Password Baru (opsional)</label>
                <input name="password" type="password" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div class="flex items-center gap-3">
                <button class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-500">Batal</a>
            </div>
        </form>
    </div>
@endsection
