<?php

namespace App\Services;

use App\Models\DriverProfile;
use App\Models\TravelDeparture;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DepartureService
{
    public static function normalizeWhatsappNumber(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public function adjustSeats(TravelDeparture $departure, int $delta): TravelDeparture
    {
        return DB::transaction(function () use ($departure, $delta) {
            /** @var TravelDeparture $locked */
            $locked = TravelDeparture::whereKey($departure->id)->lockForUpdate()->firstOrFail();

            if ($locked->isTerminal() || $locked->isExpired()) {
                throw ValidationException::withMessages([
                    'seats' => 'Keberangkatan sudah berakhir atau kedaluwarsa sehingga stok kursi tidak dapat diubah.',
                ]);
            }

            if ($locked->is_hidden) {
                throw ValidationException::withMessages([
                    'seats' => 'Keberangkatan sedang disembunyikan oleh admin.',
                ]);
            }

            $locked->loadMissing(['driverProfile', 'vehicle']);
            if (! $locked->driverProfile?->isApproved() || ! $locked->vehicle?->isApproved()) {
                throw ValidationException::withMessages([
                    'seats' => 'Profil sopir atau kendaraan tidak aktif.',
                ]);
            }

            $next = $locked->available_seats + $delta;

            if ($next < 0) {
                throw ValidationException::withMessages([
                    'seats' => 'Sisa kursi sudah 0 dan tidak dapat dikurangi lagi.',
                ]);
            }

            if ($next > $locked->total_seats) {
                throw ValidationException::withMessages([
                    'seats' => "Sisa kursi tidak dapat melebihi kapasitas yang dibuka ({$locked->total_seats}).",
                ]);
            }

            $locked->update(['available_seats' => $next]);

            return $locked->fresh();
        });
    }

    public function transitionStatus(TravelDeparture $departure, string $newStatus): TravelDeparture
    {
        return DB::transaction(function () use ($departure, $newStatus) {
            /** @var TravelDeparture $locked */
            $locked = TravelDeparture::whereKey($departure->id)->lockForUpdate()->firstOrFail();

            if ($locked->isTerminal() || $locked->isExpired()) {
                throw ValidationException::withMessages([
                    'status' => 'Status keberangkatan yang sudah selesai, berangkat, batal, atau kedaluwarsa tidak dapat diubah lagi. Gunakan Salin Keberangkatan untuk trip baru.',
                ]);
            }

            $allowed = match ($locked->status) {
                TravelDeparture::STATUS_SCHEDULED => [
                    TravelDeparture::STATUS_NGETEM,
                    TravelDeparture::STATUS_DEPARTED,
                    TravelDeparture::STATUS_CANCELLED,
                ],
                TravelDeparture::STATUS_NGETEM => [
                    TravelDeparture::STATUS_DEPARTED,
                    TravelDeparture::STATUS_CANCELLED,
                ],
                TravelDeparture::STATUS_DEPARTED => [
                    TravelDeparture::STATUS_COMPLETED,
                ],
                default => [],
            };

            if (! in_array($newStatus, $allowed, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perpindahan status tidak valid dari "' . $locked->publicStatusLabel() . '".',
                ]);
            }

            if ($newStatus === TravelDeparture::STATUS_NGETEM) {
                $locked->loadMissing(['driverProfile', 'vehicle']);
                if (! $locked->driverProfile?->isApproved() || ! $locked->vehicle?->isApproved()) {
                    throw ValidationException::withMessages([
                        'status' => 'Profil sopir dan kendaraan harus aktif untuk mulai ngetem.',
                    ]);
                }

                $this->ensureVehicleNotAlreadyNgetem($locked->vehicle_id, $locked->id);
            }

            $locked->update(['status' => $newStatus]);

            return $locked->fresh();
        });
    }

    public function ensureVehicleNotAlreadyNgetem(int $vehicleId, ?int $ignoreDepartureId = null): void
    {
        $exists = TravelDeparture::where('vehicle_id', $vehicleId)
            ->where('status', TravelDeparture::STATUS_NGETEM)
            ->where('accepting_until', '>', now())
            ->when($ignoreDepartureId, fn ($q) => $q->where('id', '!=', $ignoreDepartureId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'vehicle_id' => 'Kendaraan ini sedang digunakan pada keberangkatan lain yang berstatus Sedang ngetem.',
            ]);
        }
    }

    public function expireStaleDepartures(): int
    {
        return TravelDeparture::whereIn('status', TravelDeparture::ACTIVE_STATUSES)
            ->where('accepting_until', '<=', now())
            ->update(['status' => TravelDeparture::STATUS_EXPIRED]);
    }
}
