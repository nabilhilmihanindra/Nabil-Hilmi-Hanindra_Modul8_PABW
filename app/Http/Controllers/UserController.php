<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Hanya user yang sudah login yang boleh mengakses controller ini
     */
    public function __construct()
    {
        $this->middleware('auth');
    }



    /**
     * Hapus user dari sistem (hanya admin yang bisa)
     */
    public function destroy(User $user)
    {
        $authUser = Auth::user();

        // Pastikan hanya admin yang boleh hapus user lain
        if (!$authUser->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus user.');
        }

        // Cegah admin menghapus dirinya sendiri
        if ($user->id === $authUser->id) {
            return back()->with('error', 'Admin tidak boleh menghapus dirinya sendiri.');
        }


        // Hapus user
        $user->delete();

        return back()->with('success', 'User berhasil dihapus!');
    }
}
