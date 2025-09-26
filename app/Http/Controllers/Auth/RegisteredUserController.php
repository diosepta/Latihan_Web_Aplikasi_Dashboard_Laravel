<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

   public function store(Request $request)
{
    $request->validate([
        'nim' => 'required|string|max:20|unique:users',
        'nama_lengkap' => 'required|string|max:100',
        'tempat_lahir' => 'required|string|max:50',
        'tanggal_lahir' => 'required|date',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'email' => 'required|string|lowercase|email|max:255|unique:users',
        'password' => 'required|string|confirmed|min:6',
    ]);

    $path = null;
    if ($request->hasFile('foto')) {
        // Simpan di folder 'profiles' untuk lebih terorganisir
        $path = $request->file('foto')->store('profiles', 'public');
        
        // Debug: cek path yang disimpan
        \Log::info('Foto disimpan di: ' . $path);
    }

    $user = User::create([
        'nim' => $request->nim,
        'nama_lengkap' => $request->nama_lengkap,
        'tempat_lahir' => $request->tempat_lahir,
        'tanggal_lahir' => $request->tanggal_lahir,
        'foto' => $path,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    event(new Registered($user));
    Auth::login($user);

    return redirect(RouteServiceProvider::HOME);
}
}