@extends('layouts.admin')

@section('content')
    <div class="max-w-2xl">
        <h1 class="font-display text-2xl font-semibold">Tambah User</h1>
        <p class="text-sm text-slate-500">Isi data admin, guru, atau siswa.</p>

        <form method="POST" action="{{ route('admin.users.store') }}" class="mt-6 space-y-4 rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            <div>
                <label class="text-sm font-semibold">Nama</label>
                <input name="name" value="{{ old('name') }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div>
                <label class="text-sm font-semibold">Email</label>
                <input name="email" type="email" value="{{ old('email') }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div>
                <label class="text-sm font-semibold">Role</label>
                <select name="role" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                    <option value="admin">Admin</option>
                    <option value="guru">Guru</option>
                    <option value="siswa">Siswa</option>
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold">Password</label>
                <input name="password" type="password" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div class="flex items-center gap-3">
                <button class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-500">Batal</a>
            </div>
        </form>
    </div>
@endsection
