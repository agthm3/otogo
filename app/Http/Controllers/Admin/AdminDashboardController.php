<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BoardingPoint;
use App\Models\DepartureReport;
use App\Models\DriverProfile;
use App\Models\Region;
use App\Models\TravelDeparture;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $activeDeparturesCount = TravelDeparture::publiclySearchable()->count();
        $pendingProfilesCount = DriverProfile::where('status', DriverProfile::STATUS_PENDING)->count();
        $pendingVehiclesCount = Vehicle::where('status', Vehicle::STATUS_PENDING)->count();
        $openReportsCount = DepartureReport::where('status', DepartureReport::STATUS_OPEN)->count();

        $recentReports = DepartureReport::with(['departure.originRegion', 'departure.destinationRegion'])
            ->where('status', DepartureReport::STATUS_OPEN)
            ->latest()
            ->take(5)
            ->get();

        $recentDepartures = TravelDeparture::with(['originRegion', 'destinationRegion', 'driverProfile'])
            ->latest()
            ->take(5)
            ->get();

        return view('pages.admin.dashboard', compact(
            'activeDeparturesCount',
            'pendingProfilesCount',
            'pendingVehiclesCount',
            'openReportsCount',
            'recentReports',
            'recentDepartures'
        ));
    }

    public function verifications(Request $request): View
    {
        $status = $request->input('status', 'all');

        $profiles = DriverProfile::with(['user', 'vehicles', 'verifier', 'suspender'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $vehicles = Vehicle::with(['driverProfile.user'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        return view('pages.admin.verifications', compact('profiles', 'vehicles', 'status'));
    }

    public function approveProfile(Request $request, DriverProfile $profile): RedirectResponse
    {
        DB::transaction(function () use ($request, $profile) {
            $profile->update([
                'status' => DriverProfile::STATUS_APPROVED,
                'rejection_reason' => null,
                'suspension_reason' => null,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            Role::findOrCreate('driver', 'web');
            $profile->user->assignRole('driver');
        });

        return back()->with('success', "Profil sopir {$profile->display_name} disetujui.");
    }

    public function rejectProfile(Request $request, DriverProfile $profile): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $profile->update([
            'status' => DriverProfile::STATUS_REJECTED,
            'rejection_reason' => $validated['reason'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return back()->with('success', "Profil sopir {$profile->display_name} ditolak.");
    }

    public function suspendProfile(Request $request, DriverProfile $profile): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $profile->update([
            'status' => DriverProfile::STATUS_SUSPENDED,
            'suspension_reason' => $validated['reason'],
            'suspended_by' => $request->user()->id,
            'suspended_at' => now(),
        ]);

        return back()->with('success', "Profil sopir {$profile->display_name} ditangguhkan. Keberangkatannya tidak lagi tampil di pencarian publik.");
    }

    public function uploadProfilePhoto(Request $request, DriverProfile $profile): RedirectResponse
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'photo.required' => 'Pilih foto profil sopir terlebih dahulu.',
            'photo.image' => 'File harus berupa gambar.',
        ]);

        if ($profile->photo_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->photo_path);
        }

        $path = $request->file('photo')->store('driver-photos', 'public');
        $profile->update(['photo_path' => $path]);

        return back()->with('success', "Foto profil sopir {$profile->display_name} berhasil diunggah oleh operator.");
    }

    public function approveVehicle(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update([
            'status' => Vehicle::STATUS_APPROVED,
            'rejection_reason' => null,
            'suspension_reason' => null,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return back()->with('success', "Kendaraan {$vehicle->plate_number} disetujui.");
    }

    public function rejectVehicle(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $vehicle->update([
            'status' => Vehicle::STATUS_REJECTED,
            'rejection_reason' => $validated['reason'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return back()->with('success', "Kendaraan {$vehicle->plate_number} ditolak.");
    }

    public function suspendVehicle(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $vehicle->update([
            'status' => Vehicle::STATUS_SUSPENDED,
            'suspension_reason' => $validated['reason'],
            'suspended_by' => $request->user()->id,
            'suspended_at' => now(),
        ]);

        return back()->with('success', "Kendaraan {$vehicle->plate_number} ditangguhkan.");
    }

    public function departures(Request $request): View
    {
        $status = $request->input('status', 'all');

        $departures = TravelDeparture::with(['originRegion', 'destinationRegion', 'driverProfile', 'vehicle', 'moderator'])
            ->when($status === 'hidden', fn ($q) => $q->where('is_hidden', true))
            ->when($status !== 'all' && $status !== 'hidden', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin.departures', compact('departures', 'status'));
    }

    public function hideDeparture(Request $request, TravelDeparture $departure): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $departure->update([
            'is_hidden' => true,
            'moderation_reason' => $validated['reason'],
            'moderated_by' => $request->user()->id,
            'moderated_at' => now(),
        ]);

        return back()->with('success', "Keberangkatan {$departure->public_id} disembunyikan dari publik.");
    }

    public function restoreDeparture(Request $request, TravelDeparture $departure): RedirectResponse
    {
        $departure->update([
            'is_hidden' => false,
            'moderation_reason' => null,
            'moderated_by' => $request->user()->id,
            'moderated_at' => now(),
        ]);

        return back()->with('success', "Keberangkatan {$departure->public_id} dipulihkan.");
    }

    public function catalog(): View
    {
        $regions = Region::orderBy('name')->get();
        $boardingPoints = BoardingPoint::with('region')->orderBy('name')->get();

        return view('pages.admin.catalog', compact('regions', 'boardingPoints'));
    }

    public function storeRegion(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:regions,name',
            'province' => 'nullable|string|max:120',
        ]);

        Region::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'province' => $validated['province'] ?? 'Sulawesi Selatan',
            'is_active' => true,
        ]);

        return back()->with('success', 'Wilayah berhasil ditambahkan.');
    }

    public function toggleRegion(Region $region): RedirectResponse
    {
        $region->update(['is_active' => ! $region->is_active]);

        return back()->with('success', "Status wilayah {$region->name} diperbarui.");
    }

    public function storeBoardingPoint(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'region_id' => 'required|integer|exists:regions,id',
            'name' => 'required|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        BoardingPoint::create([
            'region_id' => $validated['region_id'],
            'created_by' => $request->user()->id,
            'name' => $validated['name'],
            'landmark' => $validated['landmark'] ?? null,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'is_official' => true,
            'is_active' => true,
        ]);

        return back()->with('success', 'Titik naik resmi berhasil ditambahkan.');
    }

    public function toggleBoardingPoint(BoardingPoint $boardingPoint): RedirectResponse
    {
        $boardingPoint->update(['is_active' => ! $boardingPoint->is_active]);

        return back()->with('success', "Status titik naik {$boardingPoint->name} diperbarui.");
    }

    public function reports(Request $request): View
    {
        $status = $request->input('status', 'open');

        $reports = DepartureReport::with(['departure.originRegion', 'departure.destinationRegion', 'handler'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin.reports', compact('reports', 'status'));
    }

    public function updateReport(Request $request, DepartureReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:reviewed,closed',
            'resolution_notes' => 'nullable|string|max:500',
        ]);

        $report->update([
            'status' => $validated['status'],
            'resolution_notes' => $validated['resolution_notes'] ?? null,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function users(): View
    {
        $users = User::with('roles')->orderBy('name')->paginate(25);
        $roles = Role::orderBy('name')->pluck('name');

        return view('pages.admin.users', compact('users', 'roles'));
    }

    public function updateUserRoles(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'roles' => 'array',
            'roles.*' => 'string|exists:roles,name',
        ]);

        $newRoles = $validated['roles'] ?? [];

        if ($user->hasRole('admin') && ! in_array('admin', $newRoles, true)) {
            $activeAdminCount = User::role('admin')->count();
            if ($activeAdminCount <= 1) {
                return back()->with('error', 'Tidak dapat mencabut role admin dari akun admin terakhir yang aktif.');
            }
        }

        $user->syncRoles($newRoles);

        return back()->with('success', "Role untuk {$user->name} berhasil diperbarui.");
    }
}
