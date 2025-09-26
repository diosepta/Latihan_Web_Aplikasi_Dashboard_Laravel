<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store']);

// Di routes/web.php tambahkan sementara:
Route::get('/test-foto', function() {
    $user = Auth::user();
    if ($user && !$user->foto) {
        // Update user dengan foto dummy atau upload baru
        return "User perlu upload foto";
    }
    return "User sudah punya foto: " . $user->foto;
});
require __DIR__.'/auth.php';