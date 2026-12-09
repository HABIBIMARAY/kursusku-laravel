@extends('layouts.kursusku-addon')
@section('title', 'Kelola Enrollment - KursusKu')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Kelola Enrollment</h1>
        <p class="text-sm text-slate-500">Ubah status/course atau hapus pendaftaran.</p>
    </div>
    <div class="flex gap-2 text-sm">
        @if (Route::has('enrollments.index'))
            <a href="{{ route('enrollments.index') }}" class="px-4 py-2 rounded-md border border-slate-300 hover:bg-slate-100">Daftar Enrollment</a>
        @endif
        @if (Route::has('enrollments.create'))
            <a href="{{ route('enrollments.create') }}" class="px-4 py-2 rounded-md bg-sky-700 text-white hover:bg-sky-800">Tambah Enrollment</a>
        @endif
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Participant</th>
                <th class="text-left px-4 py-3">Course</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-left px-4 py-3">Tanggal Daftar</th>
                <th class="text-right px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($enrollments as $e)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if ($e->participant?->photo_url)
                                <img src="{{ $e->participant->photo_url }}" alt="" class="w-9 h-9 rounded-full object-cover">
                            @else
                                <span class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 grid place-items-center font-semibold">{{ mb_strtoupper(mb_substr($e->participant?->name ?? '?', 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="font-semibold">{{ $e->participant?->name }}</div>
                                <div class="text-xs text-slate-500">{{ $e->participant?->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $e->course?->code }} - {{ $e->course?->name }}</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-blue-100 text-blue-700 text-xs font-semibold">{{ $e->status }}</span></td>
                    <td class="px-4 py-3">{{ $e->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('enrollments.edit', $e) }}" class="px-3 py-1.5 rounded-md border border-slate-300 hover:bg-slate-100">Edit</a>
                            @if (auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('enrollments.destroy', $e) }}" onsubmit="return confirm('Hapus enrollment ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 rounded-md border border-red-300 text-red-600 hover:bg-red-50">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada enrollment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $enrollments->links() }}</div>
@endsection
