@extends('layouts.kursusku-addon')
@section('title', 'Audit Log - KursusKu')

@section('content')
<p class="text-xs font-semibold tracking-widest text-sky-700 uppercase">Security &amp; Traceability</p>
<h1 class="text-2xl font-bold">Audit Log Aktivitas Staff</h1>
<p class="text-sm text-slate-500 mb-6">Mencatat siapa melakukan aktivitas, terhadap modul apa, dan kapan.</p>
@if(!empty($migrationMissing))
    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 text-amber-800 px-4 py-3 text-sm">Tabel Audit Log belum tersedia. Jalankan <strong>php artisan migrate</strong> pada terminal proyek, lalu muat ulang halaman ini.</div>
@endif

<form method="GET" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 grid gap-3 md:grid-cols-5 items-end">
    <label class="text-sm">Action
        <select name="action" class="mt-1 w-full rounded-md border-slate-300 border px-2 py-2">
            <option value="">Semua Action</option>
            @foreach (['CREATE', 'UPDATE', 'DELETE'] as $a)
                <option value="{{ $a }}" @selected(request('action') === $a)>{{ $a }}</option>
            @endforeach
        </select>
    </label>
    <label class="text-sm">Module
        <select name="module" class="mt-1 w-full rounded-md border-slate-300 border px-2 py-2">
            <option value="">Semua Module</option>
            @foreach (['Course', 'Participant', 'Enrollment'] as $m)
                <option value="{{ $m }}" @selected(request('module') === $m)>{{ $m }}</option>
            @endforeach
        </select>
    </label>
    <label class="text-sm">User
        <select name="user_id" class="mt-1 w-full rounded-md border-slate-300 border px-2 py-2">
            <option value="">Semua Staff</option>
            @foreach ($staff as $s)
                <option value="{{ $s->id }}" @selected((string) request('user_id') === (string) $s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="text-sm">Tanggal
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="mt-1 w-full rounded-md border-slate-300 border px-2 py-2">
    </label>
    <div class="flex gap-2">
        <a href="{{ route('audit-logs.index') }}" class="px-4 py-2 rounded-md border border-slate-300 text-sm hover:bg-slate-100">Reset</a>
        <button class="px-4 py-2 rounded-md bg-sky-700 text-white text-sm hover:bg-sky-800">Filter Log</button>
    </div>
</form>

<div class="kk-panel overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Waktu</th>
                <th class="text-left px-4 py-3">User</th>
                <th class="text-left px-4 py-3">Action</th>
                <th class="text-left px-4 py-3">Module</th>
                <th class="text-left px-4 py-3">Record</th>
                <th class="text-left px-4 py-3">Deskripsi</th>
                <th class="text-left px-4 py-3">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($logs as $log)
                @php
                    $badge = ['CREATE' => 'bg-sky-100 text-sky-700', 'UPDATE' => 'bg-blue-100 text-blue-700', 'DELETE' => 'bg-red-100 text-red-700'][$log->action] ?? 'bg-slate-100 text-slate-600';
                @endphp
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td class="px-4 py-3">
                        <span class="font-semibold">{{ $log->user_name }}</span>
                        <span class="block text-xs text-slate-500 capitalize">{{ $log->user_role }}</span>
                    </td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-xs font-semibold {{ $badge }}">{{ $log->action }}</span></td>
                    <td class="px-4 py-3">{{ $log->module }}</td>
                    <td class="px-4 py-3">{{ $log->record_id }}</td>
                    <td class="px-4 py-3">{{ $log->description }}</td>
                    <td class="px-4 py-3">{{ $log->ip_address }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada aktivitas yang sesuai filter.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
