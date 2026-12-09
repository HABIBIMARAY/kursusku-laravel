<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardAnalytics
{
    public function summary(): array
    {
        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $participants = Participant::count();
        $enrollments = Enrollment::count();

        // ---- KPI tambahan (semua dari query database) ----
        $enrollThisMonth = Enrollment::where('created_at', '>=', now()->startOfMonth())->count();

        $perCourse = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->get();

        $top = $perCourse->first();
        $topCourse = ($top && $top->enrollments_count > 0) ? $top->name : '-';

        $avgPerCourse = $totalCourses ? round($enrollments / $totalCourses, 1) : 0;

        $totalQuota = (int) Course::sum('quota');
        $quotaUsage = $totalQuota ? round($enrollments / $totalQuota * 100, 1) : 0;

        // ---- Grafik 1: Enrollment per Course ----
        $perCourseChart = [
            'labels' => $perCourse->pluck('name')->values()->all(),
            'values' => $perCourse->pluck('enrollments_count')->values()->all(),
        ];

        // ---- Grafik 2: Trend Enrollment 6 bulan terakhir ----
        $start = now()->startOfMonth()->subMonths(5);
        $created = Enrollment::where('created_at', '>=', $start)
            ->pluck('created_at')
            ->map(fn ($d) => Carbon::parse($d));

        $months = collect(range(0, 5))->map(fn ($i) => $start->copy()->addMonths($i));

        $trendChart = [
            'labels' => $months->map(fn ($m) => $m->copy()->locale('id')->translatedFormat('M Y'))->all(),
            'values' => $months->map(fn ($m) => $created->filter(fn ($d) => $d->isSameMonth($m))->count())->all(),
        ];

        // ---- Grafik 3: Komposisi status enrollment ----
        $status = Enrollment::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusChart = [
            'labels' => $status->keys()->values()->all(),
            'values' => $status->values()->all(),
        ];

        // ---- Course hampir penuh (>= 80% kuota) ----
        $almostFull = $perCourse
            ->filter(fn ($c) => $c->quota > 0 && ($c->enrollments_count / $c->quota) >= 0.8)
            ->map(fn ($c) => [
                'name' => $c->name,
                'terisi' => $c->enrollments_count,
                'quota' => $c->quota,
                'persen' => round($c->enrollments_count / $c->quota * 100),
            ])->values()->all();

        return [
            'totals' => [
                'courses' => $totalCourses,
                'open_courses' => $openCourses,
                'participants' => $participants,
                'enrollments' => $enrollments,
            ],
            'kpi' => [
                'enroll_this_month' => $enrollThisMonth,
                'top_course' => $topCourse,
                'avg_per_course' => $avgPerCourse,
                'quota_usage' => $quotaUsage,
            ],
            'perCourse' => $perCourseChart,
            'trend' => $trendChart,
            'status' => $statusChart,
            'almostFull' => $almostFull,
        ];
    }
}
