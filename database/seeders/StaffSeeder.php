<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Opsional: membuat akun Operator untuk pengujian ("Operator melakukan aktivitas").
 * Jalankan: php artisan db:seed --class=StaffSeeder
 * Sesuaikan nilai 'status' kalau di database kamu memakai istilah lain.
 */
class StaffSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'operator@kursusku.test'],
            [
                'name' => 'Operator KursusKu',
                'password' => 'password', // otomatis di-hash oleh cast 'hashed'
                'role' => 'operator',
                'status' => 'active',
            ]
        );
    }
}
