@extends('layouts.kursusku-addon')
@section('title', 'Tambah Participant - KursusKu')

@section('content')
<h1 class="text-2xl font-bold mb-6">Tambah Participant</h1>
<form method="POST" action="{{ route('participants.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6">
    @csrf
    @include('participants._form')
    <div class="mt-6 flex gap-2">
        <button class="px-4 py-2 rounded-md bg-sky-700 text-white text-sm hover:bg-sky-800">Simpan</button>
        <a href="{{ route('participants.index') }}" class="px-4 py-2 rounded-md border border-slate-300 text-sm hover:bg-slate-100">Batal</a>
    </div>
</form>
@endsection
