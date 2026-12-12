<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DessertController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kue/{dessert}', [HomeController::class, 'show'])->name('kue.show');
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 404);
    $disk = Storage::disk('public');
    if ($disk->exists($path)) {
        return response()->file($disk->path($path));
    }
    $fallback = public_path('images/' . ltrim($path, '/'));
    abort_unless(is_file($fallback), 404);
    return response()->file($fallback);
})->where('path', '.*')->name('storage.serve');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::prefix('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('desserts/export-pdf', [DessertController::class, 'exportPdf'])->name('desserts.pdf');
        Route::resource('desserts', DessertController::class)->except('show');
        Route::resource('features', FeatureController::class)->except('show');
    });
});
