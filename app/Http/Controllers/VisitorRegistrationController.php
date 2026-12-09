<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitorRegistrationController extends Controller
{
    /**
     * Menampilkan halaman pendaftaran Visitor.
     */
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('visitor.register', compact('courses'));
    }

    /**
     * Menyimpan pendaftaran Visitor.
     */
    public function store(Request $request)
    {
        // Validasi data pendaftaran
        $validated = $request->validate([
            'course_id' => [
                'required',
                'integer',
                'exists:courses,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'email' => [
                'required',
                'email',
                'max:120',
                'unique:participants,email',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Memastikan kursus masih tersedia
        $course = Course::where('id', $validated['course_id'])
            ->where('status', 'open')
            ->first();

        if (!$course) {
            return back()
                ->withInput()
                ->withErrors([
                    'course_id' => 'Kursus tidak tersedia atau sudah ditutup.',
                ]);
        }

        // Menyimpan data dengan transaksi database
        DB::transaction(function () use ($validated, $request, $course) {

            // Menyimpan foto peserta
            $photoPath = $request->file('photo')
                ->store('participants', 'public');

            // Membuat data peserta
            $participant = Participant::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'photo' => $photoPath,
            ]);

            // Membuat enrollment
            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id' => $course->id,
                'status' => 'registered',
            ]);
        });

        return redirect()
            ->route('pendaftaran')
            ->with('success', 'Pendaftaran berhasil dikirim. Silakan menunggu konfirmasi.');
    }
}
