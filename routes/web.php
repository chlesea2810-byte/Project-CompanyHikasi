<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;

Route::get('/cek-db', function () {
    $dbPath = config('database.connections.sqlite.database');
    return [
        'koneksi_aktif' => config('database.default'),
        'lokasi_file_db' => $dbPath,
        'file_ditemukan' => file_exists($dbPath),
        'ukuran_file_bytes' => file_exists($dbPath) ? filesize($dbPath) : 0,
        'jumlah_user' => \Illuminate\Support\Facades\DB::table('users')->count(),
        'daftar_email_user' => \Illuminate\Support\Facades\DB::table('users')->pluck('email'),
    ];
});

// --- Authentication Routes ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/actionlogin', [LoginController::class, 'actionLogin'])->name('action.login');
});

Route::post('/logout', [LoginController::class, 'actionLogout'])
    ->middleware('auth')
    ->name('logout');

// --- Public Routes ---
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/profil', function () {
    return view('profil');
})->name('profil');

Route::get('/organisasi', function () {
    return view('organisasi');
})->name('organisasi');

Route::get('/cabang-ekskul', [SchoolController::class, 'project'])->name('project');
Route::get('/cabang-ekskul/{id}', [SchoolController::class, 'show'])->name('cabang.show');
Route::get('/schools/{id}', [SchoolController::class, 'show'])->name('schools.show');

Route::resource('projects', AdminProjectController::class);

// --- Admin Routes (CRUD) ---
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', function () {
            return view('admin.home');
        })->name('home');

        Route::get('/template', function () {
            return view('admin.home');
        })->name('template');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');

        // Custom project routes must stay above Route::resource('projects', ...)
        Route::get('projects/pdf', [AdminProjectController::class, 'exportPdf'])
        ->name('projects.pdf');
        Route::resource('projects', AdminProjectController::class);
    });