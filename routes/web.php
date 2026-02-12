<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\{
    DashboardController,
    BarangController,
    KategoriController,
    StokLogController,
    SupplierController,
    NotificationController,
    GoogleController,
    ProfileController  // TAMBAHKAN INI
};

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| GOOGLE OAUTH
|--------------------------------------------------------------------------
*/
Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    | DASHBOARD
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    | PROFILE ROUTES - TAMBAHKAN INI
    */
    Route::prefix('profile')->group(function () {
        Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/update-password', [ProfileController::class, 'updatePassword'])->name('profile.update.password');
        Route::get('/settings', [ProfileController::class, 'settings'])->name('profile.settings');
        Route::get('/activity', [ProfileController::class, 'activity'])->name('profile.activity');
    });

    /*
    | MASTER DATA
    */
    Route::resource('kategoris', KategoriController::class);
    Route::resource('barangs', BarangController::class);
    
    // Export routes
    Route::get('/barangs/export/excel', [BarangController::class, 'exportExcel'])
        ->name('barangs.export.excel');
    Route::get('/barangs/export/pdf', [BarangController::class, 'exportPdf'])
        ->name('barangs.export.pdf');
    
    Route::resource('suppliers', SupplierController::class);

    /*
    | STOK LOG
    */
    Route::controller(StokLogController::class)->group(function () {
        Route::get('/stok-logs', 'index')->name('stok_logs.index');
        Route::get('/stok-logs/create', 'create')->name('stok_logs.create');
        Route::post('/stok-logs', 'store')->name('stok_logs.store');
        Route::get('/stok-logs/{stok_log}/edit', 'edit')->name('stok_logs.edit');
        Route::put('/stok-logs/{stok_log}', 'update')->name('stok_logs.update');
    });

    /*
    | NOTIFICATIONS
    */
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
});

/*
|--------------------------------------------------------------------------
| UTILITIES
|--------------------------------------------------------------------------
*/
Route::get('/test-email', function () {
    Mail::raw('Ini email testing SMTP (Mailtrap)', function ($message) {
        $message->to('dummy@mail.com')
                ->subject('Tes SMTP');
    });
    return 'Email berhasil dikirim (cek Mailtrap)';
});

Route::get('/refresh-captcha', function () {
    return response()->json([
        'captcha' => captcha_img()
    ]);
})->name('refresh.captcha');