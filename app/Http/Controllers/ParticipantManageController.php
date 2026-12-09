<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ParticipantManageController extends Controller
{
    public function index(Request $request)
    {
        $participants = Participant::withCount('enrollments')
            ->when($request->filled('q'), function ($q) use ($request) {
                $k = '%'.$request->input('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $k)
                    ->orWhere('email', 'like', $k)
                    ->orWhere('phone', 'like', $k));
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact('participants'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('participants', 'public');
        }

        Participant::create($data);

        return redirect()->route('participants.index')->with('success', 'Participant berhasil ditambahkan.');
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate($this->rules($participant->id));

        if ($request->hasFile('photo')) {
            if ($participant->photo) {
                Storage::disk('public')->delete($participant->photo);
            }
            $data['photo'] = $request->file('photo')->store('participants', 'public');
        } elseif ($request->boolean('remove_photo') && $participant->photo) {
            Storage::disk('public')->delete($participant->photo);
            $data['photo'] = null;
        }

        unset($data['remove_photo']);
        $participant->update($data);

        return redirect()->route('participants.index')->with('success', 'Participant berhasil diperbarui.');
    }

    public function destroy(Participant $participant)
    {
        DB::transaction(function () use ($participant) {
            // Hapus enrollment lewat model supaya setiap penghapusan tercatat di audit log
            $participant->enrollments()->get()->each->delete();

            if ($participant->photo) {
                Storage::disk('public')->delete($participant->photo);
            }

            $participant->delete();
        });

        return redirect()->route('participants.index')->with('success', 'Participant berhasil dihapus.');
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', Rule::unique('participants', 'email')->ignore($ignoreId)],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }
}
