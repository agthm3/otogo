<?php

namespace App\Http\Controllers\Travel;

use App\Http\Controllers\Controller;
use App\Models\DepartureReport;
use App\Models\Region;
use App\Models\TravelDeparture;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class PublicTravelController extends Controller
{
    public function home(): View
    {
        $regions = Region::active()->orderBy('name')->get();
        $today = today()->format('Y-m-d');

        $featuredDepartures = TravelDeparture::with(['originRegion', 'destinationRegion', 'viaRegions', 'driverProfile', 'vehicle'])
            ->publiclySearchable()
            ->whereDate('departure_date', '>=', $today)
            ->orderByRaw("CASE WHEN status = 'ngetem' THEN 0 ELSE 1 END")
            ->orderBy('departure_date')
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        return view('pages.travel.home', compact('regions', 'today', 'featuredDepartures'));
    }

    public function search(Request $request): View
    {
        $regions = Region::active()->orderBy('name')->get();
        $originSlug = $request->input('origin');
        $destinationSlug = $request->input('destination');
        $date = $request->input('date') ?: today()->format('Y-m-d');

        $originRegion = $originSlug ? Region::where('slug', $originSlug)->first() : null;
        $destinationRegion = $destinationSlug ? Region::where('slug', $destinationSlug)->first() : null;

        $query = TravelDeparture::with(['originRegion', 'destinationRegion', 'viaRegions', 'driverProfile', 'vehicle'])
            ->publiclySearchable()
            ->whereDate('departure_date', $date);

        if ($originRegion) {
            $query->where(function ($q) use ($originRegion) {
                $q->where('origin_region_id', $originRegion->id)
                  ->orWhereHas('viaRegions', fn ($vq) => $vq->where('regions.id', $originRegion->id));
            });
        }

        if ($destinationRegion) {
            $query->where(function ($q) use ($destinationRegion) {
                $q->where('destination_region_id', $destinationRegion->id)
                  ->orWhereHas('viaRegions', fn ($vq) => $vq->where('regions.id', $destinationRegion->id));
            });
        }

        $isToday = $date === today()->format('Y-m-d');

        if ($isToday) {
            $query->orderByRaw("CASE WHEN status = 'ngetem' THEN 0 ELSE 1 END");
        }

        $departures = $query
            ->orderByRaw('COALESCE(departure_time, estimated_departure_time, "23:59:59") ASC')
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('pages.travel.search', compact(
            'regions',
            'departures',
            'originSlug',
            'destinationSlug',
            'originRegion',
            'destinationRegion',
            'date',
            'isToday'
        ));
    }

    public function show(TravelDeparture $departure): View
    {
        if ($departure->is_hidden) {
            return view('pages.travel.show-moderated', compact('departure'));
        }

        $departure->load(['originRegion', 'destinationRegion', 'viaRegions', 'driverProfile.user', 'driverProfile.reviews.passenger', 'vehicle']);

        return view('pages.travel.show', compact('departure'));
    }

    public function drivers(): \Illuminate\View\View
    {
        $drivers = \App\Models\DriverProfile::with(['user', 'approvedVehicles', 'reviews'])
            ->where('status', \App\Models\DriverProfile::STATUS_APPROVED)
            ->latest()
            ->paginate(12);

        return view('pages.travel.drivers', compact('drivers'));
    }

    public function showDriver(\App\Models\DriverProfile $driverProfile): \Illuminate\View\View
    {
        abort_unless($driverProfile->isApproved(), 404);

        $driverProfile->load(['user', 'approvedVehicles', 'reviews.passenger']);

        $activeDepartures = $driverProfile->departures()
            ->with(['originRegion', 'destinationRegion', 'viaRegions', 'vehicle'])
            ->publiclySearchable()
            ->latest()
            ->get();

        $tripHistory = $driverProfile->departures()
            ->with(['originRegion', 'destinationRegion'])
            ->where('is_hidden', false)
            ->latest('departure_date')
            ->take(15)
            ->get();

        $passengerHistory = \App\Models\TravelBooking::with(['passenger', 'departure.originRegion', 'departure.destinationRegion'])
            ->whereHas('departure', fn ($q) => $q->where('driver_profile_id', $driverProfile->id))
            ->where('status', '!=', \App\Models\TravelBooking::STATUS_CANCELLED)
            ->latest()
            ->take(15)
            ->get();

        return view('pages.travel.driver-show', compact(
            'driverProfile',
            'activeDepartures',
            'tripHistory',
            'passengerHistory'
        ));
    }

    public function report(Request $request, TravelDeparture $departure): RedirectResponse
    {
        $rateKey = 'report-departure:' . $departure->id . ':' . ($request->user()?->id ?? $request->ip());

        if (RateLimiter::tooManyAttempts($rateKey, 3)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return back()->with('error', "Terlalu banyak laporan dikirim. Silakan coba lagi dalam {$seconds} detik.");
        }

        $validated = $request->validate([
            'category' => 'required|in:' . implode(',', array_keys(DepartureReport::CATEGORIES)),
            'description' => 'nullable|string|max:1000',
        ], [
            'category.required' => 'Pilih kategori laporan.',
            'category.in' => 'Kategori laporan tidak valid.',
        ]);

        DepartureReport::create([
            'travel_departure_id' => $departure->id,
            'reporter_user_id' => $request->user()?->id,
            'reporter_ip' => $request->ip(),
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'status' => DepartureReport::STATUS_OPEN,
        ]);

        RateLimiter::hit($rateKey, 600);

        return back()->with('success', 'Terima kasih, laporan Anda telah diterima dan akan ditinjau oleh admin.');
    }
}
