<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Services\SimplePdfReport;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function show(Request $request, string $type)
    {
        return view('reports.index', $this->dataset($type, $request));
    }

    public function csv(Request $request, string $type)
    {
        $d = $this->dataset($type, $request);
        $filename = "laporan-{$type}-".now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
            fputcsv($out, $d['headers'], ',', '"', '\\');
            foreach ($d['rows'] as $row) {
                fputcsv($out, $row, ',', '"', '\\');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(Request $request, string $type)
    {
        $d = $this->dataset($type, $request);
        $d['printedBy'] = $request->user()->name;
        $filename = "laporan-{$type}-".now()->format('Ymd-His').'.pdf';

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', $d)
                ->setPaper('a4', 'landscape')
                ->download($filename);
        }

        // PDF mandiri sebagai cadangan agar tombol Export PDF tetap mengunduh file
        // meskipun paket DomPDF belum dipasang pada komputer pengguna.
        $pdf = app(SimplePdfReport::class)->make($d);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Content-Length' => strlen($pdf),
        ]);
    }

    // ------------------------------------------------------------------

    private function dataset(string $type, Request $r): array
    {
        return match ($type) {
            'courses' => $this->courses($r),
            'participants' => $this->participants($r),
            'enrollments' => $this->enrollments($r),
            default => abort(404),
        };
    }

    private function courseOptions(): array
    {
        return Course::orderBy('name')->get()
            ->mapWithKeys(fn ($c) => [$c->id => $c->code.' - '.$c->name])
            ->all();
    }

    private function summary(array $filters, Request $r): string
    {
        $parts = [];
        foreach ($filters as $f) {
            $v = $r->input($f['name']);
            if (! is_scalar($v) || $v === '') {
                continue;
            }
            if ($f['type'] === 'select') {
                $v = $f['options'][$v] ?? $v;
            }
            $parts[] = $f['label'].': '.$v;
        }

        return $parts ? implode(' | ', $parts) : 'Semua data (tanpa filter)';
    }

    private function courses(Request $r): array
    {
        $filters = [
            ['name' => 'q', 'label' => 'Cari', 'type' => 'text'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select',
                'options' => ['draft' => 'draft', 'open' => 'open', 'closed' => 'closed']],
            ['name' => 'from', 'label' => 'Mulai dari', 'type' => 'date'],
            ['name' => 'to', 'label' => 'Sampai', 'type' => 'date'],
        ];

        $items = Course::withCount('enrollments')
            ->when($r->filled('q'), function ($q) use ($r) {
                $k = '%'.$r->input('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $k)->orWhere('code', 'like', $k));
            })
            ->when($r->filled('status'), fn ($q) => $q->where('status', $r->input('status')))
            ->when($r->filled('from'), fn ($q) => $q->whereDate('start_date', '>=', $r->input('from')))
            ->when($r->filled('to'), fn ($q) => $q->whereDate('start_date', '<=', $r->input('to')))
            ->orderByDesc('start_date')
            ->get();

        $rows = $items->values()->map(fn ($c, $i) => [
            $i + 1,
            $c->code,
            $c->name,
            'Rp '.number_format($c->fee, 0, ',', '.'),
            $c->quota,
            $c->enrollments_count,
            $c->start_date?->format('d/m/Y'),
            $c->status,
        ])->all();

        return [
            'type' => 'courses',
            'title' => 'Laporan Course',
            'headers' => ['No', 'Kode', 'Nama Course', 'Biaya', 'Kuota', 'Terdaftar', 'Mulai', 'Status'],
            'rows' => $rows,
            'meta' => [],
            'filters' => $filters,
            'summary' => $this->summary($filters, $r),
        ];
    }

    private function participants(Request $r): array
    {
        $filters = [
            ['name' => 'q', 'label' => 'Cari', 'type' => 'text'],
            ['name' => 'course_id', 'label' => 'Course', 'type' => 'select', 'options' => $this->courseOptions()],
            ['name' => 'from', 'label' => 'Daftar dari', 'type' => 'date'],
            ['name' => 'to', 'label' => 'Sampai', 'type' => 'date'],
        ];

        $items = Participant::withCount('enrollments')
            ->when($r->filled('q'), function ($q) use ($r) {
                $k = '%'.$r->input('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $k)
                    ->orWhere('email', 'like', $k)
                    ->orWhere('phone', 'like', $k));
            })
            ->when($r->filled('course_id'), fn ($q) => $q->whereHas(
                'enrollments', fn ($e) => $e->where('course_id', $r->input('course_id'))
            ))
            ->when($r->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $r->input('from')))
            ->when($r->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $r->input('to')))
            ->orderBy('name')
            ->get()
            ->values();

        $rows = $items->map(fn ($p, $i) => [
            $i + 1,
            $p->name,
            $p->email,
            $p->phone ?? '-',
            $p->enrollments_count,
            $p->created_at?->format('d/m/Y H:i'),
        ])->all();

        $meta = $items->map(fn ($p) => [
            'photo_url' => $p->photo_url,
            'photo_path' => $p->photo ? storage_path('app/public/'.$p->photo) : null,
            'initial' => mb_strtoupper(mb_substr($p->name ?? '?', 0, 1)),
        ])->all();

        return [
            'type' => 'participants',
            'title' => 'Laporan Participant',
            'headers' => ['No', 'Nama', 'Email', 'Telepon', 'Jumlah Course', 'Tanggal Daftar'],
            'rows' => $rows,
            'meta' => $meta,
            'filters' => $filters,
            'summary' => $this->summary($filters, $r),
        ];
    }

    private function enrollments(Request $r): array
    {
        $statuses = Enrollment::query()->distinct()->orderBy('status')->pluck('status')
            ->mapWithKeys(fn ($s) => [$s => $s])->all();

        $filters = [
            ['name' => 'course_id', 'label' => 'Course', 'type' => 'select', 'options' => $this->courseOptions()],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => $statuses],
            ['name' => 'from', 'label' => 'Dari tanggal', 'type' => 'date'],
            ['name' => 'to', 'label' => 'Sampai tanggal', 'type' => 'date'],
        ];

        $items = Enrollment::with(['participant', 'course'])
            ->when($r->filled('course_id'), fn ($q) => $q->where('course_id', $r->input('course_id')))
            ->when($r->filled('status'), fn ($q) => $q->where('status', $r->input('status')))
            ->when($r->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $r->input('from')))
            ->when($r->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $r->input('to')))
            ->latest()
            ->get()
            ->values();

        $rows = $items->map(fn ($e, $i) => [
            $i + 1,
            $e->participant?->name ?? '-',
            $e->participant?->email ?? '-',
            ($e->course?->code ?? '').' - '.($e->course?->name ?? '-'),
            $e->course?->start_date?->format('d/m/Y') ?? '-',
            $e->status,
            $e->created_at?->format('d/m/Y H:i'),
        ])->all();

        $meta = $items->map(fn ($e) => [
            'photo_url' => $e->participant?->photo_url,
            'photo_path' => $e->participant?->photo ? storage_path('app/public/'.$e->participant->photo) : null,
            'initial' => mb_strtoupper(mb_substr($e->participant?->name ?? '?', 0, 1)),
        ])->all();

        return [
            'type' => 'enrollments',
            'title' => 'Laporan Enrollment',
            'headers' => ['No', 'Participant', 'Email', 'Course', 'Start Date', 'Status', 'Tanggal Daftar'],
            'rows' => $rows,
            'meta' => $meta,
            'filters' => $filters,
            'summary' => $this->summary($filters, $r),
        ];
    }
}
