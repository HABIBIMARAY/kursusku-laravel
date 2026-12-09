<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $staff = User::whereIn('role', ['admin', 'operator'])
            ->orderBy('name')
            ->get(['id', 'name']);

        // Halaman tetap dapat dibuka sebelum migrasi dijalankan; tampilkan petunjuk.
        if (! Schema::hasTable('audit_logs')) {
            $logs = new LengthAwarePaginator([], 0, 15, LengthAwarePaginator::resolveCurrentPage(), [
                'path' => $request->url(), 'query' => $request->query(),
            ]);
            return view('audit-logs.index', compact('logs', 'staff') + ['migrationMissing' => true]);
        }

        $logs = AuditLog::query()
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->input('action')))
            ->when($request->filled('module'), fn ($q) => $q->where('module', $request->input('module')))
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->input('user_id')))
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('created_at', $request->input('tanggal')))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('audit-logs.index', compact('logs', 'staff') + ['migrationMissing' => false]);
    }
}
