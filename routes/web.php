
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Halaman pilihan akun
// Harus berada di luar middleware auth
Route::view('/pilihan-akun', 'auth.choice')
    ->name('account.choice');

// Dashboard hanya untuk pengguna yang sudah login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // CRUD Buku
    Route::resource('books', BookController::class);

});

require __DIR__.'/auth.php';
