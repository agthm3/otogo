<?php

namespace App\Console\Commands;

use App\Services\DepartureService;
use Illuminate\Console\Command;

class ExpireTravelDepartures extends Command
{
    protected $signature = 'travel:expire-departures';

    protected $description = 'Menandai keberangkatan travel yang melewati batas waktu penerimaan sebagai kedaluwarsa.';

    public function handle(DepartureService $departureService): int
    {
        $count = $departureService->expireStaleDepartures();
        $this->info("Berhasil memperbarui {$count} keberangkatan kedaluwarsa.");

        return self::SUCCESS;
    }
}
