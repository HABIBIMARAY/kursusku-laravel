<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Melengkapi EnrollmentController yang sudah ada (index/create/store):
 * daftar kelola, ubah, dan hapus enrollment.
 */
class EnrollmentManageController extends Controller
{
    public const STATUSES = ['registered', 'paid', 'completed', 'cancelled'];

    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->paginate(10);

        return view('enrollments.manage', compact('enrollments'));
    }

    public function edit(Enrollment $enrollment)
    {
        $enrollment->load(['participant', 'course']);
        $courses = Course::orderBy('name')->get();
        $statuses = array_values(array_unique(array_merge(self::STATUSES, [$enrollment->status])));

        return view('enrollments.edit', compact('enrollment', 'courses', 'statuses'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'course_id' => [
                'required', 'exists:courses,id',
                Rule::unique('enrollments', 'course_id')
                    ->where('participant_id', $enrollment->participant_id)
                    ->ignore($enrollment->id),
            ],
            'status' => ['required', 'string', 'max:20'],
        ], [
            'course_id.unique' => 'Participant ini sudah terdaftar di course tersebut.',
        ]);

        $enrollment->update($data);

        return redirect()->route('enrollments.manage')->with('success', 'Enrollment berhasil diperbarui.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.manage')->with('success', 'Enrollment berhasil dihapus.');
    }
}
