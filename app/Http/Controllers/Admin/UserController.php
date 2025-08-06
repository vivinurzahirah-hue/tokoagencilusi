<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // Impor model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all(); // Ambil semua pengguna
        return view('admin.users.index', compact('users'));
    }

    public function toggleAdminStatus(User $user)
    {
        // Tidak bisa mengubah role admin utama (diri sendiri)
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah status admin Anda sendiri.');
        }

        DB::beginTransaction();
        try {
            $user->is_admin = !$user->is_admin; // Toggle status
            $user->save();
            DB::commit();

            $statusText = $user->is_admin ? 'Admin' : 'Pengguna Biasa';
            return redirect()->back()->with('success', 'Status pengguna ' . $user->name . ' berhasil diubah menjadi ' . $statusText . '.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal mengubah status admin untuk user ' . $user->id . ': ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengubah status admin. Silakan coba lagi.');
        }
    }

    public function destroy(User $user)
    {
        // Tidak bisa menghapus admin utama (diri sendiri)
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        DB::beginTransaction();
        try {
            $user->delete();
            DB::commit();
            return redirect()->back()->with('success', 'Pengguna ' . $user->name . ' berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menghapus user ' . $user->id . ': ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus pengguna. Silakan coba lagi.');
        }
    }
}