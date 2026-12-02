<?php

namespace App\Http\Controllers\Travel;

use App\Http\Controllers\Controller;
use App\Models\TravelBooking;
use App\Models\TravelDeparture;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TravelBookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService)
    {
    }

    public function index(Request $request): View
    {
        $bookings = TravelBooking::with(['departure.originRegion', 'departure.destinationRegion', 'departure.driverProfile'])
            ->where('passenger_user_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('pages.account.tickets.index', compact('bookings'));
    }

    public function store(Request $request, TravelDeparture $departure): RedirectResponse
    {
        $validated = $request->validate([
            'seats_count' => 'required|integer|min:1|max:20',
            'pickup_notes' => 'nullable|string|max:500',
        ]);

        $booking = $this->bookingService->createBooking(
            $departure,
            $request->user(),
            (int) $validated['seats_count'],
            $validated['pickup_notes'] ?? null
        );

        return redirect()->route('akun.tickets.show', $booking)
            ->with('success', "Pesanan berhasil dibuat! Kode tiket Anda: {$booking->ticket_code}");
    }

    public function show(TravelBooking $booking): View
    {
        $this->authorize('view', $booking);
        $booking->load(['departure.originRegion', 'departure.destinationRegion', 'departure.driverProfile.user', 'passenger', 'review']);

        return view('pages.account.tickets.show', compact('booking'));
    }

    public function storeReview(Request $request, TravelBooking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        if ($booking->status === TravelBooking::STATUS_CANCELLED) {
            return back()->with('error', 'Tiket yang dibatalkan tidak dapat diberi ulasan.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ], [
            'rating.required' => 'Pilih jumlah bintang (1-5).',
        ]);

        $booking->loadMissing('departure');

        \App\Models\DriverReview::updateOrCreate(
            ['travel_booking_id' => $booking->id],
            [
                'travel_departure_id' => $booking->travel_departure_id,
                'driver_profile_id' => $booking->departure->driver_profile_id,
                'passenger_user_id' => $request->user()->id,
                'rating' => (int) $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return back()->with('success', 'Terima kasih! Ulasan dan bintang Anda telah disimpan.');
    }

    public function cancel(TravelBooking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);
        $this->bookingService->cancelBooking($booking);

        return back()->with('success', 'Pesanan berhasil dibatalkan dan stok kursi telah dikembalikan.');
    }

    public function markPaid(TravelBooking $booking): RedirectResponse
    {
        $this->authorize('manageAsDriver', $booking);

        if ($booking->status === TravelBooking::STATUS_CANCELLED) {
            return back()->with('error', 'Pesanan yang dibatalkan tidak dapat ditandai lunas.');
        }

        $booking->update([
            'payment_status' => TravelBooking::PAYMENT_PAID,
            'paid_at' => now(),
        ]);

        return back()->with('success', "Pembayaran tiket {$booking->ticket_code} ditandai Lunas.");
    }
}
