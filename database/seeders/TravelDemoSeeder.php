<?php

namespace Database\Seeders;

use App\Models\BoardingPoint;
use App\Models\DriverProfile;
use App\Models\Region;
use App\Models\TravelDeparture;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TravelDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $regionsData = [
            ['name' => 'Makassar', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Bulukumba', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Parepare', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Bone', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Toraja', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Pinrang', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Sinjai', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Bantaeng', 'province' => 'Sulawesi Selatan'],
        ];

        $regions = [];
        foreach ($regionsData as $item) {
            $regions[$item['name']] = Region::firstOrCreate(
                ['slug' => Str::slug($item['name'])],
                ['name' => $item['name'], 'province' => $item['province'], 'is_active' => true]
            );
        }

        $boardingPointsData = [
            [
                'region' => 'Makassar',
                'name' => 'Pertigaan Jl. Sultan Alauddin - Pettarani',
                'landmark' => 'Depan SPBU Alauddin',
                'latitude' => -5.1665,
                'longitude' => 119.4335,
            ],
            [
                'region' => 'Makassar',
                'name' => 'Terminal Regional Daya',
                'landmark' => 'Pintu Keluar Timur Terminal Daya',
                'latitude' => -5.1112,
                'longitude' => 119.5138,
            ],
            [
                'region' => 'Makassar',
                'name' => 'Perintis Kemerdekaan (Pintu 1 UNHAS)',
                'landmark' => 'Seberang Pintu 1 UNHAS',
                'latitude' => -5.1342,
                'longitude' => 119.4881,
            ],
            [
                'region' => 'Bulukumba',
                'name' => 'Bundaran Pinisi Bulukumba',
                'landmark' => 'Dekat Masjid Agung Bulukumba',
                'latitude' => -5.5553,
                'longitude' => 120.1932,
            ],
            [
                'region' => 'Parepare',
                'name' => 'Lapangan Andi Makkasau Parepare',
                'landmark' => 'Sisi Selatan Lapangan',
                'latitude' => -4.0135,
                'longitude' => 119.6256,
            ],
        ];

        $points = [];
        foreach ($boardingPointsData as $bp) {
            $region = $regions[$bp['region']];
            $points[$bp['name']] = BoardingPoint::firstOrCreate(
                ['region_id' => $region->id, 'name' => $bp['name']],
                [
                    'landmark' => $bp['landmark'],
                    'latitude' => $bp['latitude'],
                    'longitude' => $bp['longitude'],
                    'is_official' => true,
                    'is_active' => true,
                ]
            );
        }

        // Demo driver 1 (Makassar -> Bulukumba, Sedang ngetem)
        $driverUser1 = User::firstOrCreate(
            ['email' => 'driver.demo@otogo.test'],
            [
                'name' => 'Daeng Rahmat (Demo)',
                'address' => 'Makassar, Sulawesi Selatan',
                'password' => Hash::make('password'),
            ]
        );
        $driverUser1->syncRoles(['passenger', 'driver']);

        $profile1 = DriverProfile::firstOrCreate(
            ['user_id' => $driverUser1->id],
            [
                'display_name' => 'Daeng Rahmat',
                'whatsapp_number' => '081241000001',
                'status' => DriverProfile::STATUS_APPROVED,
                'verified_at' => now(),
            ]
        );

        $vehicle1 = Vehicle::firstOrCreate(
            ['driver_profile_id' => $profile1->id, 'plate_number' => 'DD 1421 AB'],
            [
                'brand_model' => 'Toyota Avanza Veloz',
                'passenger_capacity' => 6,
                'color' => 'Putih',
                'status' => Vehicle::STATUS_APPROVED,
                'verified_at' => now(),
            ]
        );

        // Demo driver 2 (Makassar -> Parepare, Dijadwalkan)
        $driverUser2 = User::firstOrCreate(
            ['email' => 'driver2.demo@otogo.test'],
            [
                'name' => 'Haji Rusdi (Demo)',
                'address' => 'Makassar, Sulawesi Selatan',
                'password' => Hash::make('password'),
            ]
        );
        $driverUser2->syncRoles(['passenger', 'driver']);

        $profile2 = DriverProfile::firstOrCreate(
            ['user_id' => $driverUser2->id],
            [
                'display_name' => 'Haji Rusdi',
                'whatsapp_number' => '081355000002',
                'status' => DriverProfile::STATUS_APPROVED,
                'verified_at' => now(),
            ]
        );

        $vehicle2 = Vehicle::firstOrCreate(
            ['driver_profile_id' => $profile2->id, 'plate_number' => 'DD 1889 XY'],
            [
                'brand_model' => 'Daihatsu Xenia',
                'passenger_capacity' => 6,
                'color' => 'Silver',
                'status' => Vehicle::STATUS_APPROVED,
                'verified_at' => now(),
            ]
        );

        if (TravelDeparture::count() === 0) {
            $bpAlauddin = $points['Pertigaan Jl. Sultan Alauddin - Pettarani'];
            $bpDaya = $points['Terminal Regional Daya'];

            TravelDeparture::create([
                'driver_profile_id' => $profile1->id,
                'vehicle_id' => $vehicle1->id,
                'origin_region_id' => $regions['Makassar']->id,
                'destination_region_id' => $regions['Bulukumba']->id,
                'boarding_point_id' => $bpAlauddin->id,
                'driver_display_name' => $profile1->display_name,
                'vehicle_snapshot' => $vehicle1->displayLabel(),
                'boarding_name' => $bpAlauddin->name,
                'boarding_landmark' => $bpAlauddin->landmark,
                'boarding_latitude' => $bpAlauddin->latitude,
                'boarding_longitude' => $bpAlauddin->longitude,
                'dropoff_area' => 'Kota Bulukumba - Bundaran Pinisi / Bira',
                'offers_pickup' => true,
                'pickup_area' => 'Area Pettarani, Alauddin, Sungguminasa',
                'pickup_notes' => 'Bisa jemput di pinggir jalan poros selama searah ke Gowa.',
                'departure_date' => today(),
                'schedule_mode' => TravelDeparture::SCHEDULE_WAITING,
                'estimated_departure_time' => now()->addHours(2)->format('H:i'),
                'accepting_until' => now()->addHours(4),
                'price_per_seat' => 100000,
                'total_seats' => 4,
                'available_seats' => 3,
                'status' => TravelDeparture::STATUS_NGETEM,
            ]);

            TravelDeparture::create([
                'driver_profile_id' => $profile2->id,
                'vehicle_id' => $vehicle2->id,
                'origin_region_id' => $regions['Makassar']->id,
                'destination_region_id' => $regions['Parepare']->id,
                'boarding_point_id' => $bpDaya->id,
                'driver_display_name' => $profile2->display_name,
                'vehicle_snapshot' => $vehicle2->displayLabel(),
                'boarding_name' => $bpDaya->name,
                'boarding_landmark' => $bpDaya->landmark,
                'boarding_latitude' => $bpDaya->latitude,
                'boarding_longitude' => $bpDaya->longitude,
                'dropoff_area' => 'Kota Parepare - Lapangan Andi Makkasau',
                'offers_pickup' => false,
                'departure_date' => today(),
                'schedule_mode' => TravelDeparture::SCHEDULE_FIXED,
                'departure_time' => now()->addHours(3)->format('H:i'),
                'accepting_until' => now()->addHours(2)->addMinutes(45),
                'price_per_seat' => 90000,
                'total_seats' => 5,
                'available_seats' => 4,
                'status' => TravelDeparture::STATUS_SCHEDULED,
            ]);
        }
    }
}
