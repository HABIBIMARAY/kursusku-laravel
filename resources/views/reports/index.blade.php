@extends('layouts.kursusku-addon')
@section('title', $title.' - KursusKu')

@section('content')
<p class="text-xs font-semibold tracking-widest text-sky-700 uppercase">Reporting</p>
<h1 class="text-2xl font-bold">{{ $title }}</h1>
<p class="text-sm text-slate-500 mb-4">Filter data lalu ekspor hasil yang sama ke CSV atau PDF.</p>

<div class="flex gap-2 mb-4 text-sm">
    @foreach (['enrollments' => 'Enrollment', 'participants' => 'Participant', 'courses' => 'Course'] as $t => $label)
        <a href="{{ route('reports.show', $t) }}"
           class="px-3 py-1.5 rounded-md border {{ $type === $t ? 'bg-sky-700 text-white border-sky-700' : 'border-slate-300 hover:bg-slate-100' }}">{{ $label }}</a>
    @endforeach
</div>

{{-- Satu form: tombol Terapkan, Export CSV, dan Export PDF memakai nilai filter yang sama --}}
<form method="GET" action="{{ route('reports.show', $type) }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-6">
    <div class="grid gap-3 md:grid-cols-4">
        @foreach ($filters as $f)
            <label class="text-sm">{{ $f['label'] }}
                @if ($f['type'] === 'select')
                    <select name="{{ $f['name'] }}" class="mt-1 w-full rounded-md border border-slate-300 px-2 py-2">
                        <option value="">Semua</option>
                        @foreach ($f['options'] as $val => $text)
                            <option value="{{ $val }}" @selected((string) request($f['name']) === (string) $val)>{{ $text }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="{{ $f['type'] }}" name="{{ $f['name'] }}" value="{{ request($f['name']) }}"
                           class="mt-1 w-full rounded-md border border-slate-300 px-2 py-2">
                @endif
            </label>
        @endforeach
    </div>
    <div class="flex flex-wrap justify-end gap-2 mt-4 text-sm">
        <a href="{{ route('reports.show', $type) }}" class="px-4 py-2 rounded-md border border-slate-300 hover:bg-slate-100">Reset</a>
        <button type="submit" class="px-4 py-2 rounded-md bg-sky-700 text-white hover:bg-sky-800">Terapkan Filter</button>
        <button type="submit" formaction="{{ route('reports.csv', $type) }}" class="px-4 py-2 rounded-md border border-sky-600 text-sky-700 hover:bg-sky-50">Export CSV</button>
        <button type="submit" formaction="{{ route('reports.pdf', $type) }}" class="px-4 py-2 rounded-md border border-red-500 text-red-600 hover:bg-red-50">Export PDF</button>
    </div>
</form>

<p class="text-sm text-slate-500 mb-2">Filter aktif: <span class="font-medium text-slate-700">{{ $summary }}</span> &middot; {{ count($rows) }} data</p>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>@foreach ($headers as $h)<th class="text-left px-4 py-3">{{ $h }}</th>@endforeach</tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($rows as $i => $row)
                <tr>
                    @foreach ($row as $c => $cell)
                        <td class="px-4 py-3">
                            @if (in_array($type, ['participants', 'enrollments']) && $c === 1)
                                <div class="flex items-center gap-3">
                                    @if (! empty($meta[$i]['photo_url']))
                                        <img src="{{ $meta[$i]['photo_url'] }}" alt="" class="w-9 h-9 rounded-full object-cover">
                                    @else
                                        <span class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 grid place-items-center font-semibold">{{ $meta[$i]['initial'] ?? '?' }}</span>
                                    @endif
                                    <span class="font-semibold">{{ $cell }}</span>
                                </div>
                            @else
                                {{ $cell }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($headers) }}" class="px-4 py-8 text-center text-slate-500">Tidak ada data sesuai filter.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
