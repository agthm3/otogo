<?php

namespace App\Services;

use App\Models\TravelBooking;
use App\Models\TravelDeparture;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function createBooking(TravelDeparture $departure, User $passenger, int $seatsCount, ?string $pickupNotes = null): TravelBooking
    {
        return DB::transaction(function () use ($departure, $passenger, $seatsCount, $pickupNotes) {
            /** @var TravelDeparture $locked */
            $locked = TravelDeparture::whereKey($departure->id)->lockForUpdate()->firstOrFail();
            $locked->loadMissing(['driverProfile', 'vehicle']);

            if ($locked->driverProfile?->user_id === $passenger->id) {
                throw ValidationException::withMessages([
                    'seats_count' => 'Anda tidak dapat memesan kursi pada keberangkatan Anda sendiri.',
                ]);
            }

            if (! $locked->isAcceptingPassengers()) {
                throw ValidationException::withMessages([
                    'seats_count' => 'Keberangkatan ini sudah tidak menerima penumpang.',
                ]);
            }

            if ($seatsCount < 1 || $seatsCount > $locked->available_seats) {
                throw ValidationException::withMessages([
                    'seats_count' => "Jumlah kursi harus antara 1 hingga {$locked->available_seats}.",
                ]);
            }

            $locked->decrement('available_seats', $seatsCount);

            return TravelBooking::create([
                'travel_departure_id' => $locked->id,
                'passenger_user_id' => $passenger->id,
                'seats_count' => $seatsCount,
                'total_price' => $seatsCount * $locked->price_per_seat,
                'pickup_notes' => $pickupNotes,
                'status' => TravelBooking::STATUS_CONFIRMED,
                'payment_status' => TravelBooking::PAYMENT_UNPAID,
            ]);
        });
    }

    public function cancelBooking(TravelBooking $booking): TravelBooking
    {
        return DB::transaction(function () use ($booking) {
            /** @var TravelBooking $lockedBooking */
            $lockedBooking = TravelBooking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status !== TravelBooking::STATUS_CONFIRMED) {
                throw ValidationException::withMessages([
                    'booking' => 'Pesanan ini tidak dapat dibatalkan.',
                ]);
            }

            /** @var TravelDeparture $lockedDeparture */
            $lockedDeparture = TravelDeparture::whereKey($lockedBooking->travel_departure_id)->lockForUpdate()->firstOrFail();

            if ($lockedDeparture->isTerminal() || $lockedDeparture->isExpired()) {
                throw ValidationException::withMessages([
                    'booking' => 'Keberangkatan sudah berangkat atau berakhir sehingga tiket tidak dapat dibatalkan.',
                ]);
            }

            $restoredSeats = min($lockedDeparture->total_seats, $lockedDeparture->available_seats + $lockedBooking->seats_count);
            $lockedDeparture->update(['available_seats' => $restoredSeats]);

            $lockedBooking->update([
                'status' => TravelBooking::STATUS_CANCELLED,
                'cancelled_at' => now(),
            ]);

            return $lockedBooking->fresh();
        });
    }
}
