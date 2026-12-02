<?php

use App\Http\Controllers\Account\AccountDriverController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\CarterController;
use App\Http\Controllers\DirectionController;
use App\Http\Controllers\Driver\DriverDashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Travel\PublicTravelController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Travel Antarkota (Fitur Utama - Publik)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicTravelController::class, 'home'])->name('travel.home');
Route::get('/travel', [PublicTravelController::class, 'search'])->name('travel.search');
Route::get('/travel/{departure}', [PublicTravelController::class, 'show'])->name('travel.show');
Route::post('/travel/{departure}/report', [PublicTravelController::class, 'report'])->name('travel.report');

/*
|--------------------------------------------------------------------------
| Angkot Makassar (Fitur Pendukung & Kompatibilitas Legacy)
|--------------------------------------------------------------------------
*/
Route::get('/angkot', [DirectionController::class, 'index'])->name('angkot.index');
Route::get('/angkot/{id}', [DirectionController::class, 'show'])->name('angkot.show');
Route::get('/angkot-beranda', fn () => redirect()->route('travel.home'))->name('home.index');

Route::get('/direction', [DirectionController::class, 'index'])->name('direction.index');
Route::get('/direction/{id}', [DirectionController::class, 'show'])->name('direction.show');
Route::get('/search-routes', [DirectionController::class, 'searchRoutes'])->name('search.routes');

Route::get('/carter', [CarterController::class, 'index'])->name('carter.index');
Route::post('/carter', [CarterController::class, 'store'])->name('carter.store');
Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
Route::get('/panduan', [SettingController::class, 'showPanduan'])->name('panduan.index');
Route::get('/qna', [SettingController::class, 'showQna'])->name('qna.index');

/*
|--------------------------------------------------------------------------
| Landing Setelah Login (/dashboard) & Area Akun
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();

        if ($user->can('admin.access')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isActiveDriver()) {
            return redirect()->route('sopir.dashboard');
        }

        return redirect()->route('account.driver');
    })->name('dashboard');

    Route::get('/akun/sopir', [AccountDriverController::class, 'show'])->name('account.driver');
    Route::post('/akun/sopir', [AccountDriverController::class, 'storeOrUpdate'])->name('account.driver.store');
    Route::get('/akun/sopir/dokumen/{driverProfile}', [AccountDriverController::class, 'downloadDocument'])->name('account.driver.document');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur pendukung yang butuh login
    Route::get('/ticket', [TicketController::class, 'index'])->name('ticket.index');
    Route::get('/ticket/show', [TicketController::class, 'show'])->name('ticket.show');
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
    Route::get('/payment/show/{id}', [PaymentController::class, 'show'])->name('payment.show');
    Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/account', [SettingController::class, 'showAccount'])->name('account.index');
});

/*
|--------------------------------------------------------------------------
| Area Sopir Travel (/sopir/*)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'permission:driver.operate'])
    ->prefix('sopir')
    ->name('sopir.')
    ->group(function () {
        Route::get('/', [DriverDashboardController::class, 'index'])->name('dashboard');
        Route::get('/kendaraan', [DriverDashboardController::class, 'vehicles'])->name('vehicles.index');
        Route::post('/kendaraan', [DriverDashboardController::class, 'storeVehicle'])->name('vehicles.store');
        Route::put('/kendaraan/{vehicle}', [DriverDashboardController::class, 'updateVehicle'])->name('vehicles.update');

        Route::get('/keberangkatan/buat', [DriverDashboardController::class, 'createDeparture'])->name('departures.create');
        Route::post('/keberangkatan', [DriverDashboardController::class, 'storeDeparture'])->name('departures.store');
        Route::post('/keberangkatan/{departure}/kursi', [DriverDashboardController::class, 'adjustSeats'])->name('departures.seats');
        Route::post('/keberangkatan/{departure}/status', [DriverDashboardController::class, 'transitionStatus'])->name('departures.status');
    });

/*
|--------------------------------------------------------------------------
| Area Admin (/admin/*)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'permission:admin.access'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::middleware('permission:admin.verifications.manage')->group(function () {
            Route::get('/verifikasi', [AdminDashboardController::class, 'verifications'])->name('verifications');
            Route::post('/profil/{profile}/approve', [AdminDashboardController::class, 'approveProfile'])->name('profiles.approve');
            Route::post('/profil/{profile}/reject', [AdminDashboardController::class, 'rejectProfile'])->name('profiles.reject');
            Route::post('/profil/{profile}/suspend', [AdminDashboardController::class, 'suspendProfile'])->name('profiles.suspend');
            Route::post('/kendaraan/{vehicle}/approve', [AdminDashboardController::class, 'approveVehicle'])->name('vehicles.approve');
            Route::post('/kendaraan/{vehicle}/reject', [AdminDashboardController::class, 'rejectVehicle'])->name('vehicles.reject');
            Route::post('/kendaraan/{vehicle}/suspend', [AdminDashboardController::class, 'suspendVehicle'])->name('vehicles.suspend');
        });

        Route::middleware('permission:admin.departures.moderate')->group(function () {
            Route::get('/keberangkatan', [AdminDashboardController::class, 'departures'])->name('departures');
            Route::post('/keberangkatan/{departure}/hide', [AdminDashboardController::class, 'hideDeparture'])->name('departures.hide');
            Route::post('/keberangkatan/{departure}/restore', [AdminDashboardController::class, 'restoreDeparture'])->name('departures.restore');
        });

        Route::middleware('permission:admin.catalog.manage')->group(function () {
            Route::get('/katalog', [AdminDashboardController::class, 'catalog'])->name('catalog');
            Route::post('/wilayah', [AdminDashboardController::class, 'storeRegion'])->name('regions.store');
            Route::post('/wilayah/{region}/toggle', [AdminDashboardController::class, 'toggleRegion'])->name('regions.toggle');
            Route::post('/titik-naik', [AdminDashboardController::class, 'storeBoardingPoint'])->name('boarding-points.store');
            Route::post('/titik-naik/{boardingPoint}/toggle', [AdminDashboardController::class, 'toggleBoardingPoint'])->name('boarding-points.toggle');
        });

        Route::middleware('permission:admin.reports.manage')->group(function () {
            Route::get('/laporan', [AdminDashboardController::class, 'reports'])->name('reports');
            Route::post('/laporan/{report}', [AdminDashboardController::class, 'updateReport'])->name('reports.update');
        });

        Route::middleware('permission:admin.users.manage')->group(function () {
            Route::get('/pengguna', [AdminDashboardController::class, 'users'])->name('users');
            Route::post('/pengguna/{user}/roles', [AdminDashboardController::class, 'updateUserRoles'])->name('users.roles');
        });
    });

/*
|--------------------------------------------------------------------------
| Legacy Dashboard Redirects & Protected Mutations
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'permission:admin.access'])->group(function () {
    Route::get('/dashboard-legacy', fn () => redirect()->route('admin.dashboard'))->name('dashboard.index');
    Route::get('/dashboard/jalur', fn () => redirect()->route('admin.catalog'))->name('dashboard-jalur.index');
    Route::get('/dashboard/jalur/create', fn () => redirect()->route('admin.catalog'))->name('dashboard-jalur.create');
    Route::get('/pending-driver', fn () => redirect()->route('admin.verifications', ['status' => 'pending']))->name('pending.index');
    Route::get('/all-driver', fn () => redirect()->route('admin.verifications'))->name('allDriver.index');
    Route::get('/report-driver', fn () => redirect()->route('admin.reports'))->name('reportDriver.index');
});

Route::middleware(['auth', 'permission:admin.catalog.manage'])->group(function () {
    Route::get('/jalur', [RouteController::class, 'index'])->name('jalur.index');
    Route::get('/jalur/create', [RouteController::class, 'create'])->name('jalur.create');
    Route::post('/jalur', [RouteController::class, 'store'])->name('jalur.store');
    Route::get('/jalur/{id}', [RouteController::class, 'show'])->name('jalur.show');
    Route::get('/jalur/{id}/edit', [RouteController::class, 'edit'])->name('jalur.edit');
    Route::put('/jalur/{id}', [RouteController::class, 'update'])->name('jalur.update');
    Route::delete('/jalur/{id}', [RouteController::class, 'destroy'])->name('jalur.destroy');
});

Route::get('/driver', [DriverController::class, 'index'])->name('driver.index');

require __DIR__.'/auth.php';
