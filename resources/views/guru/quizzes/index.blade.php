@extends('layouts.guru')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-semibold">Quiz: {{ $course->title }}</h1>
            <p class="text-sm text-slate-500">Kelola quiz course Anda.</p>
        </div>
        <a href="{{ route('guru.courses.quizzes.create', $course) }}" class="rounded-2xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm">
            Tambah Quiz
        </a>
    </div>

    <div class="mt-6">
        <x-table>
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Soal</th>
                    <th class="px-4 py-3">Limit</th>
                    <th class="px-4 py-3">Attempt</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach ($quizzes as $quiz)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $quiz->title }}</td>
                        <td class="px-4 py-3">{{ $quiz->questions_count }}</td>
                        <td class="px-4 py-3">{{ $quiz->time_limit ?? '-' }} menit</td>
                        <td class="px-4 py-3">{{ $quiz->attempts }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('guru.courses.quizzes.edit', [$course, $quiz]) }}" class="rounded-xl border border-slate-200 px-3 py-1 text-xs text-slate-600">Review</a>
                                <form method="POST" action="{{ route('guru.courses.quizzes.destroy', [$course, $quiz]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-rose-200 px-3 py-1 text-xs text-rose-600" onclick="return confirm('Hapus quiz?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>
    </div>

    <div class="mt-4">{{ $quizzes->links() }}</div>
@endsection
