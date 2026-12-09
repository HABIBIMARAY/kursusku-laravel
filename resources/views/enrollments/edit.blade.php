@extends('layouts.kursusku-addon')
@section('title', 'Edit Enrollment - KursusKu')

@section('content')
<h1 class="text-2xl font-bold mb-1">Edit Enrollment</h1>
<p class="text-sm text-slate-500 mb-6">Participant: <strong>{{ $enrollment->participant?->name }}</strong> ({{ $enrollment->participant?->email }})</p>

<form method="POST" action="{{ route('enrollments.update', $enrollment) }}" class="bg-white rounded-xl border border-slate-200 p-6 max-w-xl">
    @csrf @method('PUT')
    <label class="text-sm block mb-4">Course
        <select name="course_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
            @foreach ($courses as $c)
                <option value="{{ $c->id }}" @selected(old('course_id', $enrollment->course_id) == $c->id)>{{ $c->code }} - {{ $c->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="text-sm block mb-6">Status
        <select name="status" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
            @foreach ($statuses as $s)
                <option value="{{ $s }}" @selected(old('status', $enrollment->status) === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </label>
    <div class="flex gap-2">
        <button class="px-4 py-2 rounded-md bg-sky-700 text-white text-sm hover:bg-sky-800">Simpan Perubahan</button>
        <a href="{{ route('enrollments.manage') }}" class="px-4 py-2 rounded-md border border-slate-300 text-sm hover:bg-slate-100">Batal</a>
    </div>
</form>
@endsection
