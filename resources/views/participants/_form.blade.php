@php $p = $participant ?? null; @endphp
<div class="grid gap-4 md:grid-cols-2">
    <label class="text-sm">Nama
        <input type="text" name="name" value="{{ old('name', $p?->name) }}" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
    </label>
    <label class="text-sm">Email
        <input type="email" name="email" value="{{ old('email', $p?->email) }}" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
    </label>
    <label class="text-sm">Telepon
        <input type="text" name="phone" value="{{ old('phone', $p?->phone) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
    </label>
    <div class="text-sm">
        Foto (jpg, png, webp, maks 2 MB)
        @if ($p?->photo_url)
            <div class="flex items-center gap-3 mt-1">
                <img src="{{ $p->photo_url }}" alt="Foto saat ini" class="w-14 h-14 rounded-full object-cover">
                <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="remove_photo" value="1"> Hapus foto
                </label>
            </div>
        @endif
        <input type="file" name="photo" accept="image/*" class="mt-2 block w-full text-sm">
    </div>
</div>
