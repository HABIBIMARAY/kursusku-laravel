@extends('layouts.kursusku-addon')

@section('title', 'Edit Participant - KursusKu')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">
        Edit Participant
    </h1>
    <p class="text-sm text-slate-500 mt-1">
        Perbarui informasi peserta dan foto profil.
    </p>
</div>

<form method="POST"
    action="{{ route('participants.update', $participant) }}"
    enctype="multipart/form-data"
    class="bg-white rounded-xl border border-slate-200 p-6">

    @csrf
    @method('PUT')

    @include('participants._form', ['p' => $participant])

    <div class="mt-6 flex gap-2">

        <button type="submit"
            class="px-4 py-2 rounded-md bg-sky-700 text-white text-sm hover:bg-sky-800">
            Simpan Perubahan
        </button>

        <a href="{{ route('participants.index') }}"
            class="px-4 py-2 rounded-md border border-slate-300 text-sm hover:bg-slate-100">
            Batal
        </a>

    </div>

</form>

@endsection