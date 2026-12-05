<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\BoardingPoint;
use App\Models\Region;
use App\Models\TravelDeparture;
use App\Models\Vehicle;
use App\Services\DepartureService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DriverDashboardController extends Controller
{
    public function __construct(private readonly DepartureService $departureService)
    {
    }

    public function index(Request $request): View
    {
        $this->departureService->expireStaleDepartures();

        $user = $request->user();
        $profile = $user->driverProfile;

        if (! $profile) {
            return view('pages.driver.dashboard', [
                'profile' => null,
                'activeToday' => collect(),
                'upcoming' => collect(),
                'history' => collect(),
                'approvedVehiclesCount' => 0,
            ]);
        }

        $today = today()->format('Y-m-d');

        $activeToday = $profile->departures()
            ->with(['originRegion', 'destinationRegion', 'vehicle'])
            ->whereIn('status', TravelDeparture::ACTIVE_STATUSES)
            ->whereDate('departure_date', $today)
            ->orderByRaw("CASE WHEN status = 'ngetem' THEN 0 ELSE 1 END")
            ->orderBy('accepting_until')
            ->get();

        $upcoming = $profile->departures()
            ->with(['originRegion', 'destinationRegion', 'vehicle'])
            ->whereIn('status', TravelDeparture::ACTIVE_STATUSES)
            ->whereDate('departure_date', '>', $today)
            ->orderBy('departure_date')
            ->get();

        $history = $profile->departures()
            ->with(['originRegion', 'destinationRegion', 'vehicle'])
            ->where(function ($q) use ($today) {
                $q->whereIn('status', TravelDeparture::TERMINAL_STATUSES)
                  ->orWhereDate('departure_date', '<', $today);
            })
            ->latest()
            ->take(20)
            ->get();

        $approvedVehiclesCount = $profile->approvedVehicles()->count();

        $recentBookings = \App\Models\TravelBooking::with(['passenger', 'departure.originRegion', 'departure.destinationRegion'])
            ->whereHas('departure', fn ($q) => $q->where('driver_profile_id', $profile->id))
            ->latest()
            ->take(10)
            ->get();

        return view('pages.driver.dashboard', compact('profile', 'activeToday', 'upcoming', 'history', 'approvedVehiclesCount', 'recentBookings'));
    }

    public function vehicles(Request $request): View
    {
        $profile = $request->user()->driverProfile;
        $vehicles = $profile ? $profile->vehicles()->latest()->get() : collect();

        return view('pages.driver.vehicles', compact('profile', 'vehicles'));
    }

    public function storeVehicle(Request $request): RedirectResponse
    {
        $profile = $request->user()->driverProfile;
        if (! $profile || $profile->isSuspended()) {
            return back()->with('error', 'Profil sopir belum tersedia atau sedang ditangguhkan.');
        }

        $validated = $request->validate([
            'brand_model' => 'required|string|max:120',
            'plate_number' => 'required|string|max:30',
            'passenger_capacity' => 'required|integer|min:1|max:20',
            'color' => 'nullable|string|max:50',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('vehicle-photos', 'public')
            : null;

        $profile->vehicles()->create([
            'brand_model' => $validated['brand_model'],
            'plate_number' => strtoupper($validated['plate_number']),
            'passenger_capacity' => $validated['passenger_capacity'],
            'color' => $validated['color'] ?? null,
            'photo_path' => $photoPath,
            'status' => Vehicle::STATUS_PENDING,
        ]);

        return back()->with('success', 'Kendaraan berhasil didaftarkan dan menunggu verifikasi admin.');
    }

    public function updateVehicle(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $this->authorize('update', $vehicle);

        $validated = $request->validate([
            'brand_model' => 'required|string|max:120',
            'plate_number' => 'required|string|max:30',
            'passenger_capacity' => 'required|integer|min:1|max:20',
            'color' => 'nullable|string|max:50',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $newPlate = strtoupper($validated['plate_number']);
        $needsReverification = $newPlate !== $vehicle->plate_number
            || (int) $validated['passenger_capacity'] !== (int) $vehicle->passenger_capacity;

        $photoPath = $vehicle->photo_path;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('vehicle-photos', 'public');
        }

        $vehicle->update([
            'brand_model' => $validated['brand_model'],
            'plate_number' => $newPlate,
            'passenger_capacity' => $validated['passenger_capacity'],
            'color' => $validated['color'] ?? null,
            'photo_path' => $photoPath,
            'status' => $needsReverification ? Vehicle::STATUS_PENDING : $vehicle->status,
            'rejection_reason' => $needsReverification ? null : $vehicle->rejection_reason,
        ]);

        $msg = $needsReverification
            ? 'Data kendaraan diperbarui. Karena pelat atau kapasitas berubah, kendaraan perlu verifikasi ulang admin.'
            : 'Data kendaraan berhasil diperbarui.';

        return back()->with('success', $msg);
    }

    public function createDeparture(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user->canPublishDepartures()) {
            return redirect()->route('sopir.dashboard')
                ->with('error', 'Profil sopir dan minimal 1 kendaraan harus disetujui admin sebelum menerbitkan keberangkatan.');
        }

        $profile = $user->driverProfile;
        $vehicles = $profile->approvedVehicles()->get();
        $regions = Region::active()->orderBy('name')->get();
        $boardingPoints = BoardingPoint::active()->official()->with('region')->orderBy('name')->get();

        $mode = $request->input('mode') === 'ngetem' ? 'ngetem' : 'scheduled';
        $copyFrom = null;

        if ($request->filled('copy')) {
            $candidate = TravelDeparture::where('public_id', $request->input('copy'))->first();
            if ($candidate) {
                $this->authorize('manage', $candidate);
                $copyFrom = $candidate;
            }
        }

        return view('pages.driver.departure-create', compact(
            'profile',
            'vehicles',
            'regions',
            'boardingPoints',
            'mode',
            'copyFrom'
        ));
    }

    public function storeDeparture(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user->canPublishDepartures()) {
            abort(403, 'Profil sopir atau kendaraan belum disetujui.');
        }

        $profile = $user->driverProfile;

        $validated = $request->validate([
            'action_mode' => 'required|in:ngetem,scheduled',
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'origin_region_id' => 'required|integer|exists:regions,id',
            'destination_region_id' => 'required|integer|exists:regions,id|different:origin_region_id',
            'departure_date' => 'required|date|after_or_equal:today',
            'schedule_mode' => 'required|in:fixed,waiting',
            'departure_time' => 'nullable|required_if:schedule_mode,fixed|date_format:H:i',
            'estimated_departure_time' => 'nullable|date_format:H:i',
            'accepting_until_time' => 'required|date_format:H:i',
            'boarding_point_id' => 'nullable|integer|exists:boarding_points,id',
            'boarding_name' => 'required_without:boarding_point_id|nullable|string|max:255',
            'boarding_landmark' => 'nullable|string|max:255',
            'boarding_latitude' => 'required_without:boarding_point_id|nullable|numeric|between:-90,90',
            'boarding_longitude' => 'required_without:boarding_point_id|nullable|numeric|between:-180,180',
            'dropoff_area' => 'required|string|max:255',
            'offers_pickup' => 'nullable|boolean',
            'pickup_area' => 'nullable|string|max:255',
            'pickup_notes' => 'nullable|string|max:500',
            'price_per_seat' => 'required|integer|min:1000|max:5000000',
            'total_seats' => 'required|integer|min:1|max:20',
            'via_region_ids' => 'nullable|array',
            'via_region_ids.*' => 'integer|exists:regions,id',
        ], [
            'destination_region_id.different' => 'Wilayah asal dan tujuan harus berbeda.',
            'departure_time.required_if' => 'Jam berangkat wajib diisi untuk jadwal tetap.',
        ]);

        $vehicle = Vehicle::where('id', $validated['vehicle_id'])
            ->where('driver_profile_id', $profile->id)
            ->where('status', Vehicle::STATUS_APPROVED)
            ->first();

        if (! $vehicle) {
            throw ValidationException::withMessages([
                'vehicle_id' => 'Kendaraan tidak valid atau belum disetujui.',
            ]);
        }

        if ((int) $validated['total_seats'] > (int) $vehicle->passenger_capacity) {
            throw ValidationException::withMessages([
                'total_seats' => "Jumlah kursi dibuka ({$validated['total_seats']}) melebihi kapasitas kendaraan ({$vehicle->passenger_capacity}).",
            ]);
        }

        $acceptingUntil = Carbon::parse($validated['departure_date'] . ' ' . $validated['accepting_until_time']);
        if ($acceptingUntil->lte(now())) {
            throw ValidationException::withMessages([
                'accepting_until_time' => 'Batas waktu penerimaan penumpang harus lebih dari waktu sekarang.',
            ]);
        }

        if ($validated['schedule_mode'] === TravelDeparture::SCHEDULE_FIXED && ! empty($validated['departure_time'])) {
            $departureAt = Carbon::parse($validated['departure_date'] . ' ' . $validated['departure_time']);
            if ($acceptingUntil->gt($departureAt)) {
                throw ValidationException::withMessages([
                    'accepting_until_time' => 'Batas penerimaan penumpang tidak boleh melewati jam berangkat.',
                ]);
            }
        }

        $status = $validated['action_mode'] === 'ngetem'
            ? TravelDeparture::STATUS_NGETEM
            : TravelDeparture::STATUS_SCHEDULED;

        if ($status === TravelDeparture::STATUS_NGETEM) {
            $this->departureService->ensureVehicleNotAlreadyNgetem($vehicle->id);
        }

        $boardingPoint = ! empty($validated['boarding_point_id'])
            ? BoardingPoint::find($validated['boarding_point_id'])
            : null;

        if (! $boardingPoint) {
            $boardingPoint = BoardingPoint::create([
                'region_id' => $validated['origin_region_id'],
                'created_by' => $user->id,
                'name' => $validated['boarding_name'],
                'landmark' => $validated['boarding_landmark'] ?? null,
                'latitude' => $validated['boarding_latitude'],
                'longitude' => $validated['boarding_longitude'],
                'is_official' => false,
                'is_active' => true,
            ]);
        }

        $departure = TravelDeparture::create([
            'driver_profile_id' => $profile->id,
            'vehicle_id' => $vehicle->id,
            'origin_region_id' => $validated['origin_region_id'],
            'destination_region_id' => $validated['destination_region_id'],
            'boarding_point_id' => $boardingPoint->id,
            'driver_display_name' => $profile->display_name,
            'vehicle_snapshot' => $vehicle->displayLabel(),
            'vehicle_photo_path' => $vehicle->photo_path,
            'boarding_name' => $boardingPoint->name,
            'boarding_landmark' => $boardingPoint->landmark,
            'boarding_latitude' => $boardingPoint->latitude,
            'boarding_longitude' => $boardingPoint->longitude,
            'dropoff_area' => $validated['dropoff_area'],
            'offers_pickup' => (bool) ($validated['offers_pickup'] ?? false),
            'pickup_area' => ($validated['offers_pickup'] ?? false) ? ($validated['pickup_area'] ?? null) : null,
            'pickup_notes' => ($validated['offers_pickup'] ?? false) ? ($validated['pickup_notes'] ?? null) : null,
            'departure_date' => $validated['departure_date'],
            'schedule_mode' => $validated['schedule_mode'],
            'departure_time' => $validated['schedule_mode'] === TravelDeparture::SCHEDULE_FIXED ? $validated['departure_time'] : null,
            'estimated_departure_time' => $validated['schedule_mode'] === TravelDeparture::SCHEDULE_WAITING ? ($validated['estimated_departure_time'] ?? null) : null,
            'accepting_until' => $acceptingUntil,
            'price_per_seat' => $validated['price_per_seat'],
            'total_seats' => $validated['total_seats'],
            'available_seats' => $validated['total_seats'],
            'status' => $status,
        ]);

        if (! empty($validated['via_region_ids'])) {
            $viaSync = [];
            $order = 1;
            foreach ($validated['via_region_ids'] as $regionId) {
                $rid = (int) $regionId;
                if ($rid !== (int) $validated['origin_region_id'] && $rid !== (int) $validated['destination_region_id']) {
                    $viaSync[$rid] = ['stop_order' => $order++];
                }
            }
            if (! empty($viaSync)) {
                $departure->viaRegions()->sync($viaSync);
            }
        }

        return redirect()->route('sopir.dashboard')
            ->with('success', 'Keberangkatan "' . $departure->publicStatusLabel() . '" berhasil diterbitkan.');
    }

    public function adjustSeats(Request $request, TravelDeparture $departure): RedirectResponse
    {
        $this->authorize('manage', $departure);

        $validated = $request->validate([
            'delta' => 'required|integer|in:-1,1',
        ]);

        $updated = $this->departureService->adjustSeats($departure, (int) $validated['delta']);

        return back()->with('success', "Sisa kursi diperbarui menjadi {$updated->available_seats} kursi.");
    }

    public function transitionStatus(Request $request, TravelDeparture $departure): RedirectResponse
    {
        $this->authorize('manage', $departure);

        $validated = $request->validate([
            'status' => 'required|in:ngetem,departed,completed,cancelled',
        ]);

        $updated = $this->departureService->transitionStatus($departure, $validated['status']);

        return back()->with('success', "Status keberangkatan diubah menjadi {$updated->publicStatusLabel()}.");
    }
}
