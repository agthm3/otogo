<?php

namespace Database\Seeders;

use App\Models\BoardingPoint;
use App\Models\DepartureReport;
use App\Models\DriverProfile;
use App\Models\Region;
use App\Models\TravelBooking;
use App\Models\TravelConversation;
use App\Models\TravelDeparture;
use App\Models\TravelMessage;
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
            ['name' => 'Gowa (Sungguminasa)', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Takalar', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Jeneponto', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Bantaeng', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Bulukumba', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Sinjai', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Maros', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Pangkep', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Barru', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Parepare', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Pinrang', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Sidrap', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Enrekang', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Toraja', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Toraja Utara (Rantepao)', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Bone', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Soppeng (Watansoppeng)', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Wajo (Sengkang)', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Luwu (Belopa)', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Palopo', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Luwu Utara (Masamba)', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Luwu Timur (Malili)', 'province' => 'Sulawesi Selatan'],
            ['name' => 'Selayar (Benteng)', 'province' => 'Sulawesi Selatan'],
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
                'region' => 'Makassar',
                'name' => 'Simpang Lima Bandara Hasanuddin',
                'landmark' => 'Dekat Halte Trans Mamminasata',
                'latitude' => -5.0754,
                'longitude' => 119.5382,
            ],
            [
                'region' => 'Makassar',
                'name' => 'Malengkeri / Terminal Mallengkeri',
                'landmark' => 'Gerbang Utama Terminal Malengkeri',
                'latitude' => -5.1835,
                'longitude' => 119.4241,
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
            [
                'region' => 'Bone',
                'name' => 'Terminal Petta Ponggawae Watampone',
                'landmark' => 'Area Parkir Depan Terminal',
                'latitude' => -4.5386,
                'longitude' => 120.3279,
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

        // Demo Admin & Passenger accounts
        $adminUser = User::firstOrCreate(
            ['email' => 'admin.demo@otogo.test'],
            [
                'name' => 'Admin Otogo (Demo)',
                'address' => 'Makassar, Sulawesi Selatan',
                'password' => Hash::make('password'),
            ]
        );
        $adminUser->syncRoles(['admin', 'passenger']);

        $passengerUser = User::firstOrCreate(
            ['email' => 'penumpang.demo@otogo.test'],
            [
                'name' => 'Andi Pratama (Demo)',
                'address' => 'Makassar, Sulawesi Selatan',
                'password' => Hash::make('password'),
            ]
        );
        $passengerUser->syncRoles(['passenger']);

        // Pending driver for admin verification queue
        $pendingDriverUser = User::firstOrCreate(
            ['email' => 'calon.sopir@otogo.test'],
            [
                'name' => 'Ilham Jaya (Calon Sopir)',
                'address' => 'Gowa, Sulawesi Selatan',
                'password' => Hash::make('password'),
            ]
        );
        $pendingDriverUser->syncRoles(['passenger']);
        $pendingProfile = DriverProfile::firstOrCreate(
            ['user_id' => $pendingDriverUser->id],
            [
                'display_name' => 'Ilham Jaya',
                'whatsapp_number' => '081299887766',
                'status' => DriverProfile::STATUS_PENDING,
            ]
        );
        Vehicle::firstOrCreate(
            ['driver_profile_id' => $pendingProfile->id, 'plate_number' => 'DD 7711 KL'],
            [
                'brand_model' => 'Toyota Calya',
                'passenger_capacity' => 5,
                'color' => 'Abu-abu',
                'status' => Vehicle::STATUS_PENDING,
            ]
        );

        // 14 Approved Drivers & Vehicles for Ngetem & Scheduled departures
        $fleet = [
            ['email' => 'driver.demo@otogo.test', 'name' => 'Daeng Rahmat', 'wa' => '081241000001', 'car' => 'Toyota Avanza Veloz', 'plate' => 'DD 1421 AB', 'color' => 'Putih', 'cap' => 6],
            ['email' => 'driver2.demo@otogo.test', 'name' => 'Haji Rusdi', 'wa' => '081355000002', 'car' => 'Daihatsu Xenia', 'plate' => 'DD 1889 XY', 'color' => 'Silver', 'cap' => 6],
            ['email' => 'driver3.demo@otogo.test', 'name' => 'Bang Rizal', 'wa' => '081242000003', 'car' => 'Toyota Innova Reborn', 'plate' => 'DD 1055 MK', 'color' => 'Hitam', 'cap' => 6],
            ['email' => 'driver4.demo@otogo.test', 'name' => 'Pak Hendra', 'wa' => '085244000004', 'car' => 'Suzuki Ertiga', 'plate' => 'DD 1320 BK', 'color' => 'Putih', 'cap' => 6],
            ['email' => 'driver5.demo@otogo.test', 'name' => 'Daeng Taufik', 'wa' => '081340000005', 'car' => 'Toyota Avanza G', 'plate' => 'DD 1672 PR', 'color' => 'Silver', 'cap' => 6],
            ['email' => 'driver6.demo@otogo.test', 'name' => 'Om Fajar', 'wa' => '082188000006', 'car' => 'Honda Mobilio', 'plate' => 'DD 1940 BN', 'color' => 'Merah', 'cap' => 6],
            ['email' => 'driver7.demo@otogo.test', 'name' => 'Pak Syahrul', 'wa' => '081241000007', 'car' => 'Toyota Rush', 'plate' => 'DD 1211 TJ', 'color' => 'Putih', 'cap' => 6],
            ['email' => 'driver8.demo@otogo.test', 'name' => 'Bang Akbar', 'wa' => '085399000008', 'car' => 'Daihatsu Terios', 'plate' => 'DD 1508 SJ', 'color' => 'Hitam', 'cap' => 6],
            ['email' => 'driver9.demo@otogo.test', 'name' => 'Daeng Iwan', 'wa' => '081245000009', 'car' => 'Toyota Calya', 'plate' => 'DD 1733 BT', 'color' => 'Abu-abu', 'cap' => 5],
            ['email' => 'driver10.demo@otogo.test', 'name' => 'Pak Arifin', 'wa' => '081342000010', 'car' => 'Mitsubishi Xpander', 'plate' => 'DD 1190 PN', 'color' => 'Putih', 'cap' => 6],
            ['email' => 'driver11.demo@otogo.test', 'name' => 'Bang Yusri', 'wa' => '082291000011', 'car' => 'Toyota Avanza', 'plate' => 'DD 1488 MK', 'color' => 'Hitam', 'cap' => 6],
            ['email' => 'driver12.demo@otogo.test', 'name' => 'Pak Wahyu', 'wa' => '081244000012', 'car' => 'Suzuki XL7', 'plate' => 'DD 1602 GL', 'color' => 'Oranye', 'cap' => 6],
            ['email' => 'driver13.demo@otogo.test', 'name' => 'Daeng Sattu', 'wa' => '085255000013', 'car' => 'Toyota Innova', 'plate' => 'DD 1822 BB', 'color' => 'Silver', 'cap' => 6],
            ['email' => 'driver14.demo@otogo.test', 'name' => 'Om Jamal', 'wa' => '081354000014', 'car' => 'Wuling Confero', 'plate' => 'DD 1991 CC', 'color' => 'Putih', 'cap' => 7],
        ];

        $tripsPlan = [
            ['Makassar', 'Bulukumba', 'Pertigaan Jl. Sultan Alauddin - Pettarani', 'Kota Bulukumba - Bundaran Pinisi / Bira', 100000, 4, 3, 'ngetem', true, 'Pettarani, Alauddin, Sungguminasa'],
            ['Makassar', 'Bulukumba', 'Malengkeri / Terminal Mallengkeri', 'Terminal Bulukumba / Pasar Sentral', 95000, 5, 2, 'ngetem', true, 'Malengkeri, Gowa, Takalar'],
            ['Makassar', 'Parepare', 'Terminal Regional Daya', 'Kota Parepare - Lapangan Andi Makkasau', 90000, 5, 4, 'ngetem', false, null],
            ['Makassar', 'Parepare', 'Perintis Kemerdekaan (Pintu 1 UNHAS)', 'Pelabuhan Nusantara Parepare', 95000, 4, 2, 'ngetem', true, 'Tamalanrea, BTP, Daya'],
            ['Makassar', 'Bone', 'Terminal Regional Daya', 'Watampone - Terminal Petta Ponggawae', 120000, 5, 3, 'ngetem', true, 'Daya, Sudiang, Maros'],
            ['Makassar', 'Bone', 'Simpang Lima Bandara Hasanuddin', 'Kota Watampone / Pelabuhan Bajoe', 130000, 4, 1, 'ngetem', true, 'Bandara, Mandai, Maros'],
            ['Makassar', 'Toraja', 'Terminal Regional Daya', 'Rantepao & Makale (Tana Toraja)', 180000, 6, 4, 'ngetem', true, 'Panakkukang, Daya, Sudiang'],
            ['Makassar', 'Toraja', 'Perintis Kemerdekaan (Pintu 1 UNHAS)', 'Alun-alun Rantepao Toraja Utara', 185000, 5, 3, 'ngetem', false, null],
            ['Makassar', 'Pinrang', 'Simpang Lima Bandara Hasanuddin', 'Kota Pinrang / Lasinrang Park', 100000, 5, 3, 'ngetem', true, 'Bandara, Maros, Pangkep'],
            ['Makassar', 'Sinjai', 'Malengkeri / Terminal Mallengkeri', 'Kota Sinjai / Lapangan Sinjai Bersatu', 115000, 4, 2, 'ngetem', true, 'Alauddin, Hertasning, Gowa'],
            ['Makassar', 'Bantaeng', 'Pertigaan Jl. Sultan Alauddin - Pettarani', 'Pantai Seruni Bantaeng', 85000, 5, 4, 'ngetem', true, 'Alauddin, Malengkeri, Sungguminasa'],
            ['Bulukumba', 'Makassar', 'Bundaran Pinisi Bulukumba', 'Makassar - Pettarani / Alauddin / Daya', 100000, 5, 3, 'ngetem', true, 'Kota Bulukumba & Bira'],
            ['Parepare', 'Makassar', 'Lapangan Andi Makkasau Parepare', 'Makassar - Bandara / Daya / Panakkukang', 90000, 5, 4, 'scheduled', false, null],
            ['Bone', 'Makassar', 'Terminal Petta Ponggawae Watampone', 'Makassar - Daya / Pettarani', 120000, 5, 5, 'scheduled', true, 'Kota Watampone'],
        ];

        $createdDepartures = [];

        foreach ($fleet as $idx => $item) {
            $driverUser = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'address' => 'Makassar, Sulawesi Selatan',
                    'password' => Hash::make('password'),
                ]
            );
            $driverUser->syncRoles(['passenger', 'driver']);

            $profile = DriverProfile::firstOrCreate(
                ['user_id' => $driverUser->id],
                [
                    'display_name' => $item['name'],
                    'whatsapp_number' => $item['wa'],
                    'status' => DriverProfile::STATUS_APPROVED,
                    'verified_at' => now(),
                ]
            );

            $vehicle = Vehicle::firstOrCreate(
                ['driver_profile_id' => $profile->id, 'plate_number' => $item['plate']],
                [
                    'brand_model' => $item['car'],
                    'passenger_capacity' => $item['cap'],
                    'color' => $item['color'],
                    'status' => Vehicle::STATUS_APPROVED,
                    'verified_at' => now(),
                ]
            );

            $plan = $tripsPlan[$idx];
            $bp = $points[$plan[2]];

            // Only create if this driver doesn't already have an active departure
            $existingTrip = TravelDeparture::where('driver_profile_id', $profile->id)
                ->whereIn('status', TravelDeparture::ACTIVE_STATUSES)
                ->where('accepting_until', '>', now())
                ->first();

            if (! $existingTrip) {
                $isNgetem = $plan[7] === 'ngetem';
                $trip = TravelDeparture::create([
                    'driver_profile_id' => $profile->id,
                    'vehicle_id' => $vehicle->id,
                    'origin_region_id' => $regions[$plan[0]]->id,
                    'destination_region_id' => $regions[$plan[1]]->id,
                    'boarding_point_id' => $bp->id,
                    'driver_display_name' => $profile->display_name,
                    'vehicle_snapshot' => $vehicle->displayLabel(),
                    'boarding_name' => $bp->name,
                    'boarding_landmark' => $bp->landmark,
                    'boarding_latitude' => $bp->latitude,
                    'boarding_longitude' => $bp->longitude,
                    'dropoff_area' => $plan[3],
                    'offers_pickup' => $plan[8],
                    'pickup_area' => $plan[9],
                    'pickup_notes' => $plan[8] ? 'Silakan hubungi via chat/WA untuk titik jemput.' : null,
                    'departure_date' => today(),
                    'schedule_mode' => $isNgetem ? TravelDeparture::SCHEDULE_WAITING : TravelDeparture::SCHEDULE_FIXED,
                    'departure_time' => $isNgetem ? null : now()->addHours(4)->format('H:i'),
                    'estimated_departure_time' => $isNgetem ? now()->addHours(2)->format('H:i') : null,
                    'accepting_until' => now()->addHours(5),
                    'price_per_seat' => $plan[4],
                    'total_seats' => $plan[5],
                    'available_seats' => $plan[6],
                    'status' => $plan[7],
                ]);
                $createdDepartures[] = $trip;
            } else {
                $createdDepartures[] = $existingTrip;
            }
        }

        // Seed sample booking, chat, and report if none exist yet
        if (TravelBooking::count() === 0 && count($createdDepartures) > 0) {
            $firstTrip = $createdDepartures[0];
            TravelBooking::create([
                'travel_departure_id' => $firstTrip->id,
                'passenger_user_id' => $passengerUser->id,
                'seats_count' => 1,
                'total_price' => $firstTrip->price_per_seat,
                'pickup_notes' => 'Tunggu di depan SPBU Alauddin ya Pak.',
                'status' => TravelBooking::STATUS_CONFIRMED,
                'payment_status' => TravelBooking::PAYMENT_UNPAID,
            ]);

            $conv = TravelConversation::firstOrCreate(
                [
                    'travel_departure_id' => $firstTrip->id,
                    'passenger_user_id' => $passengerUser->id,
                ],
                [
                    'driver_profile_id' => $firstTrip->driver_profile_id,
                    'last_message_at' => now(),
                ]
            );

            if ($conv->messages()->count() === 0) {
                TravelMessage::create([
                    'travel_conversation_id' => $conv->id,
                    'sender_user_id' => $passengerUser->id,
                    'body' => 'Halo Pak Daeng Rahmat, saya sudah pesan 1 kursi tujuan Bulukumba. Posisi mobil sekarang di SPBU Alauddin?',
                ]);
                TravelMessage::create([
                    'travel_conversation_id' => $conv->id,
                    'sender_user_id' => $firstTrip->driverProfile->user_id,
                    'body' => 'Iya dek, posisi lagi ngetem di depan SPBU Alauddin. Silakan merapat ya.',
                ]);
            }
        }

        if (DepartureReport::count() === 0 && count($createdDepartures) > 2) {
            DepartureReport::create([
                'travel_departure_id' => $createdDepartures[2]->id,
                'reporter_user_id' => $passengerUser->id,
                'category' => 'wrong_info',
                'description' => 'Contoh laporan: tarif di lapangan berbeda sedikit saat jam malam.',
                'status' => DepartureReport::STATUS_OPEN,
            ]);
        }
    }
}
