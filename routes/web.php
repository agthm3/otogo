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
use App\Http\Controllers\Travel\TravelBookingController;
use App\Http\Controllers\Travel\TravelChatController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Travel Antarkota (Fitur Utama - Publik)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicTravelController::class, 'home'])->name('travel.home');
Route::get('/travel', [PublicTravelController::class, 'search'])->name('travel.search');
Route::get('/sopir-kami', [PublicTravelController::class, 'drivers'])->name('travel.drivers');
Route::get('/sopir-kami/{driverProfile}', [PublicTravelController::class, 'showDriver'])->name('travel.drivers.show');
Route::get('/travel/{departure}', [PublicTravelController::class, 'show'])->name('travel.show');
Route::post('/travel/{departure}/report', [PublicTravelController::class, 'report'])->name('travel.report');

/*
|--------------------------------------------------------------------------
| Otogo Versi Lama (Sudah Tidak Disupport — Tampilkan Popup Notifikasi)
|--------------------------------------------------------------------------
*/
Route::view('/angkot', 'pages.legacy-deprecated')->name('angkot.index');
Route::view('/angkot/{id}', 'pages.legacy-deprecated')->name('angkot.show');
Route::get('/angkot-beranda', fn () => redirect()->route('travel.home'))->name('home.index');

Route::view('/direction', 'pages.legacy-deprecated')->name('direction.index');
Route::view('/direction/{id}', 'pages.legacy-deprecated')->name('direction.show');
Route::view('/search-routes', 'pages.legacy-deprecated')->name('search.routes');

Route::view('/carter', 'pages.legacy-deprecated')->name('carter.index');
Route::post('/carter', fn () => redirect()->route('travel.home'))->name('carter.store');
Route::view('/setting', 'pages.legacy-deprecated')->name('setting.index');
Route::view('/panduan', 'pages.legacy-deprecated')->name('panduan.index');
Route::view('/qna', 'pages.legacy-deprecated')->name('qna.index');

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

    // Pesanan, E-Tiket & Chat In-App Travel Antarkota
    Route::post('/travel/{departure}/pesan', [TravelBookingController::class, 'store'])->name('travel.book');
    Route::post('/travel/{departure}/chat', [TravelChatController::class, 'start'])->name('travel.chat.start');
    Route::get('/akun/tiket', [TravelBookingController::class, 'index'])->name('akun.tickets.index');
    Route::get('/akun/tiket/{booking}', [TravelBookingController::class, 'show'])->name('akun.tickets.show');
    Route::post('/akun/tiket/{booking}/batal', [TravelBookingController::class, 'cancel'])->name('akun.tickets.cancel');
    Route::post('/akun/tiket/{booking}/ulasan', [TravelBookingController::class, 'storeReview'])->name('akun.tickets.review');

    Route::get('/pesan', [TravelChatController::class, 'index'])->name('chat.index');
    Route::get('/pesan/{conversation}', [TravelChatController::class, 'show'])->name('chat.show');
    Route::post('/pesan/{conversation}', [TravelChatController::class, 'send'])->name('chat.send');
    Route::get('/pesan/{conversation}/messages', [TravelChatController::class, 'poll'])->name('chat.poll');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur Otogo lama yang sudah tidak disupport
    Route::view('/ticket', 'pages.legacy-deprecated')->name('ticket.index');
    Route::view('/ticket/show', 'pages.legacy-deprecated')->name('ticket.show');
    Route::view('/payment', 'pages.legacy-deprecated')->name('payment.index');
    Route::view('/payment/show/{id}', 'pages.legacy-deprecated')->name('payment.show');
    Route::view('/payment/success', 'pages.legacy-deprecated')->name('payment.success');
    Route::view('/account', 'pages.legacy-deprecated')->name('account.index');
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
        Route::post('/pesanan/{booking}/lunas', [TravelBookingController::class, 'markPaid'])->name('bookings.paid');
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
            Route::post('/profil/{profile}/photo', [AdminDashboardController::class, 'uploadProfilePhoto'])->name('profiles.photo');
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

Route::view('/driver', 'pages.legacy-deprecated')->name('driver.index');

require __DIR__.'/auth.php';

if (app()->environment('local', 'testing')) {
    Route::post('/dev/switch-role', function (Request $request) {
        $role = $request->input('role');

        if ($role === 'guest') {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('travel.home');
        }

        $emailMap = [
            'admin' => 'admin.demo@otogo.test',
            'driver' => 'driver.demo@otogo.test',
            'passenger' => 'penumpang.demo@otogo.test',
        ];

        abort_unless(isset($emailMap[$role]), 404);

        $user = \App\Models\User::where('email', $emailMap[$role])->first()
            ?? \App\Models\User::role($role)->first();

        abort_unless($user, 404, "Akun demo untuk role {$role} belum tersedia.");

        \Illuminate\Support\Facades\Auth::login($user);
        $request->session()->regenerate();

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'driver' => redirect()->route('sopir.dashboard'),
            default => redirect()->route('travel.home'),
        };
    })->name('dev.switch-role');
}
