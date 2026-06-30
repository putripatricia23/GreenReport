<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WasteReportController;
use App\Models\WasteReport;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminWasteReportController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Petugas\PetugasWasteReportController;


Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if (Auth::user()->role === 'petugas') {
        return redirect()->route('petugas.dashboard');
    }

    $userId = Auth::id();

    $totalReports = WasteReport::where('user_id', $userId)->count();

    $waitingReports = WasteReport::where('user_id', $userId)
        ->where('status', 'menunggu')
        ->count();

    $processedReports = WasteReport::where('user_id', $userId)
        ->where('status', 'diproses')
        ->count();

    $completedReports = WasteReport::where('user_id', $userId)
        ->where('status', 'selesai')
        ->count();

    $recentReports = WasteReport::where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalReports',
        'waitingReports',
        'processedReports',
        'completedReports',
        'recentReports'
    ));
})->middleware(['auth'])->name('dashboard');


Route::middleware(['auth'])->group(function () {
    Route::get('/laporan', [WasteReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/create', [WasteReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [WasteReportController::class, 'store'])->name('reports.store');
    Route::get('/laporan/{report}', [WasteReportController::class, 'show'])->name('reports.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//rute admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminWasteReportController::class, 'dashboard'])->name('dashboard');

    Route::get('/laporan', [AdminWasteReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/create', [AdminWasteReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [AdminWasteReportController::class, 'store'])->name('reports.store');

    Route::get('/laporan/{report}', [AdminWasteReportController::class, 'show'])->name('reports.show');
    Route::get('/laporan/{report}/edit', [AdminWasteReportController::class, 'edit'])->name('reports.edit');
    Route::put('/laporan/{report}', [AdminWasteReportController::class, 'update'])->name('reports.update');
    Route::delete('/laporan/{report}', [AdminWasteReportController::class, 'destroy'])->name('reports.destroy');

    Route::put('/laporan/{report}/assign', [AdminWasteReportController::class, 'assign'])->name('reports.assign');
    Route::put('/laporan/{report}/tolak', [AdminWasteReportController::class, 'reject'])->name('reports.reject');
    Route::delete('/laporan/{report}', [AdminWasteReportController::class, 'destroy'])->name('reports.destroy');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
});

//rute petugas
Route::middleware(['auth'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasWasteReportController::class, 'dashboard'])->name('dashboard');

    Route::get('/laporan', [PetugasWasteReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/{report}', [PetugasWasteReportController::class, 'show'])->name('reports.show');
    Route::put('/laporan/{report}/selesai', [PetugasWasteReportController::class, 'markAsCompleted'])->name('reports.completed');
    Route::get('/laporan-history', [PetugasWasteReportController::class, 'history']) ->name('reports.history');
});

require __DIR__.'/auth.php';
