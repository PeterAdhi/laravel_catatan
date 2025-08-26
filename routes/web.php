    <?php

    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\PerjalananController;
    use App\Http\Controllers\Admin\AdminController;
    use App\Http\Controllers\Admin\AdminPerjalananController;
    use App\Http\Controllers\Admin\AdminUserController;
    use Illuminate\Support\Facades\Route;

    Route::get('/', function () {
        return view('welcome');
    });

    // Route untuk dashboard user biasa
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(['auth', 'verified'])
        ->name('dashboard');

    // Route untuk catatan perjalanan (user biasa)
    Route::resource('perjalanan', PerjalananController::class)
        ->middleware(['auth', 'verified']);

    // Route untuk admin
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        // Dashboard admin
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // Kelola User
        Route::resource('users', AdminUserController::class);

        // Kelola Catatan Perjalanan (khusus admin)
        Route::resource('perjalanan', AdminPerjalananController::class);

        // Export PDF (khusus admin)
        Route::get('/perjalanan/export/pdf', [AdminPerjalananController::class, 'exportPdf'])
        ->name('perjalanan.export.pdf');

    });

    // BARIS INI WAJIB ADA untuk memuat rute profil dan otentikasi lainnya
    require __DIR__.'/auth.php';
