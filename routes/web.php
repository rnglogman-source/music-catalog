<?php
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// --- Sākumlapa → albumu saraksts ---
Route::get('/', fn() => redirect()->route('albums.index'));

// --- Albumi (publiski lasāmi) ---
Route::get('/albums', [AlbumController::class, 'index'])->name('albums.index');

// --- Albumi (reģistrētiem lietotājiem) ---
Route::middleware('auth')->group(function () {
    Route::get('/albums/create', [AlbumController::class, 'create'])->name('albums.create');
    Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
    Route::get('/albums/{album}/edit', [AlbumController::class, 'edit'])->name('albums.edit');
    Route::put('/albums/{album}', [AlbumController::class, 'update'])->name('albums.update');
    Route::delete('/albums/{album}', [AlbumController::class, 'destroy'])->name('albums.destroy');
    // Vērtēšana
    Route::post('/albums/{album}/ratings', [RatingController::class, 'store'])->name('ratings.store');
    Route::delete('/albums/{album}/ratings', [RatingController::class, 'destroy'])->name('ratings.destroy');
});

// --- Albums publiski skatāms (pēc auth grupas!) ---
Route::get('/albums/{album}', [AlbumController::class, 'show'])->name('albums.show');

// --- Autorizācija ---
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// --- Administrācija ---
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});