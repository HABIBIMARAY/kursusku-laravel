<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    // Menampilkan daftar akun
    public function index()
    {
        $users = User::whereIn('role', ['admin', 'operator'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users'));
    }

    // Menghapus akun Operator
    public function destroy(User $user)
    {
        if ($user->role !== 'operator') {
            abort(403, 'Akun Admin tidak boleh dihapus.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun Operator berhasil dihapus.');
    }
}
