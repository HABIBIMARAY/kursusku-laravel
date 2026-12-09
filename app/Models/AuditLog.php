<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'action',
        'module',
        'record_id',
        'description',
        'ip_address',
    ];

    public static function record(string $action, Model $model): void
    {
        $user = Auth::user();

        // Hanya aktivitas Admin/Operator yang dicatat
        if (! $user || ! in_array($user->role, ['admin', 'operator'])) {
            return;
        }

        $verb = [
            'CREATE' => 'Menambah',
            'UPDATE' => 'Mengubah',
            'DELETE' => 'Menghapus',
        ][$action];

        static::create([
            'user_id'     => $user->id,
            'user_name'   => $user->name,
            'user_role'   => $user->role,
            'action'      => $action,
            'module'      => $model->auditModule(),
            'record_id'   => $model->getKey(),
            'description' => "{$verb} {$model->auditModule()} {$model->auditLabel()}",
            'ip_address'  => request()->ip(),
        ]);
    }
}
