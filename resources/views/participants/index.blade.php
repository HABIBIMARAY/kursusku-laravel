@extends('layouts.kursusku-addon')
@section('title', 'Participant - KursusKu')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Participant</h1>
        <p class="text-sm text-slate-500">Kelola data peserta beserta foto profilnya.</p>
    </div>
    <a href="{{ route('participants.create') }}" class="px-4 py-2 rounded-md bg-sky-700 text-white text-sm hover:bg-sky-800">Tambah Participant</a>
</div>

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, telepon" class="w-full md:w-80 rounded-md border border-slate-300 px-3 py-2 text-sm">
    <button class="px-4 py-2 rounded-md border border-slate-300 text-sm hover:bg-slate-100">Cari</button>
</form>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Participant</th>
                <th class="text-left px-4 py-3">Telepon</th>
                <th class="text-left px-4 py-3">Course</th>
                <th class="text-right px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($participants as $p)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if ($p->photo_url)
                                <img src="{{ $p->photo_url }}" alt="Foto {{ $p->name }}" class="w-10 h-10 rounded-full object-cover">
                            @else
                                <span class="w-10 h-10 rounded-full bg-sky-100 text-sky-700 grid place-items-center font-semibold">{{ mb_strtoupper(mb_substr($p->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="font-semibold">{{ $p->name }}</div>
                                <div class="text-xs text-slate-500">{{ $p->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $p->phone ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $p->enrollments_count }}</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('participants.edit', $p) }}" class="px-3 py-1.5 rounded-md border border-slate-300 hover:bg-slate-100">Edit</a>
                            @if (auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('participants.destroy', $p) }}" onsubmit="return confirm('Hapus participant {{ addslashes($p->name) }}? Enrollment miliknya ikut terhapus.')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 rounded-md border border-red-300 text-red-600 hover:bg-red-50">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada participant.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $participants->links() }}</div>
@endsection
