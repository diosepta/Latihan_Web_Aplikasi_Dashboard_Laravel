<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class DeleteAccountController extends Controller
{
    public function show()
    {
        return view('auth.delete-account');
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => __('Password yang Anda masukkan salah.'),
            ]);
        }

        // Hapus foto profil jika ada
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        // Logout user
        Auth::logout();

        // Hapus akun
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Akun Anda berhasil dihapus.');
    }
}