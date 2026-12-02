<?php

namespace Tests\Feature;

use App\Models\DriverProfile;
use App\Models\Region;
use App\Models\TravelDeparture;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TravelAntarkotaTest extends TestCase
{
    use RefreshDatabase;

    protected Region $makassar;
    protected Region $bulukumba;
    protected Region $parepare;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->makassar = Region::create(['name' => 'Makassar', 'slug' => 'makassar', 'is_active' => true]);
        $this->bulukumba = Region::create(['name' => 'Bulukumba', 'slug' => 'bulukumba', 'is_active' => true]);
        $this->parepare = Region::create(['name' => 'Parepare', 'slug' => 'parepare', 'is_active' => true]);
    }

    private function createApprovedDriver(string $wa = '081234567890'): array
    {
        $user = User::factory()->create();
        $user->assignRole(['passenger', 'driver']);

        $profile = DriverProfile::create([
            'user_id' => $user->id,
            'display_name' => $user->name,
            'whatsapp_number' => $wa,
            'status' => DriverProfile::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        $vehicle = Vehicle::create([
            'driver_profile_id' => $profile->id,
            'brand_model' => 'Toyota Avanza',
            'plate_number' => 'DD ' . rand(1000, 9999) . ' AB',
            'passenger_capacity' => 6,
            'color' => 'Putih',
            'status' => Vehicle::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        return [$user, $profile, $vehicle];
    }

    private function createDeparture(DriverProfile $profile, Vehicle $vehicle, array $overrides = []): TravelDeparture
    {
        return TravelDeparture::create(array_merge([
            'driver_profile_id' => $profile->id,
            'vehicle_id' => $vehicle->id,
            'origin_region_id' => $this->makassar->id,
            'destination_region_id' => $this->bulukumba->id,
            'driver_display_name' => $profile->display_name,
            'vehicle_snapshot' => $vehicle->displayLabel(),
            'boarding_name' => 'Pertigaan Alauddin - Pettarani',
            'boarding_landmark' => 'Depan SPBU',
            'boarding_latitude' => -5.1665,
            'boarding_longitude' => 119.4335,
            'dropoff_area' => 'Kota Bulukumba',
            'offers_pickup' => false,
            'departure_date' => today(),
            'schedule_mode' => TravelDeparture::SCHEDULE_WAITING,
            'accepting_until' => now()->addHours(4),
            'price_per_seat' => 100000,
            'total_seats' => 3,
            'available_seats' => 3,
            'status' => TravelDeparture::STATUS_NGETEM,
        ], $overrides));
    }

    public function test_guest_can_search_and_view_travel_detail_with_ngetem_priority_and_whatsapp_link(): void
    {
        [$u1, $p1, $v1] = $this->createApprovedDriver('081241000001');
        [$u2, $p2, $v2] = $this->createApprovedDriver('081355000002');

        $scheduled = $this->createDeparture($p2, $v2, [
            'status' => TravelDeparture::STATUS_SCHEDULED,
            'schedule_mode' => TravelDeparture::SCHEDULE_FIXED,
            'departure_time' => '18:00',
            'boarding_name' => 'Terminal Daya',
        ]);

        $ngetem = $this->createDeparture($p1, $v1, [
            'status' => TravelDeparture::STATUS_NGETEM,
            'boarding_name' => 'Pertigaan Alauddin',
        ]);

        // Another destination should be filtered out
        $this->createDeparture($p2, $v2, [
            'destination_region_id' => $this->parepare->id,
            'boarding_name' => 'Parepare Point',
        ]);

        $response = $this->get(route('travel.search', [
            'origin' => 'makassar',
            'destination' => 'bulukumba',
            'date' => today()->format('Y-m-d'),
        ]));

        $response->assertOk();
        $response->assertSeeInOrder(['Pertigaan Alauddin', 'Terminal Daya']);
        $response->assertDontSee('Parepare Point');

        $detail = $this->get(route('travel.show', $ngetem));
        $detail->assertOk();
        $detail->assertSee('6281241000001');
        $detail->assertSee('Hubungi via WhatsApp');
        $this->assertEquals(3, $ngetem->fresh()->available_seats);
    }

    public function test_inactive_or_hidden_departures_are_excluded_from_search_and_protected_on_detail(): void
    {
        [$user, $profile, $vehicle] = $this->createApprovedDriver();

        $full = $this->createDeparture($profile, $vehicle, ['available_seats' => 0, 'boarding_name' => 'Titik Penuh']);
        $departed = $this->createDeparture($profile, $vehicle, ['status' => TravelDeparture::STATUS_DEPARTED, 'boarding_name' => 'Titik Berangkat']);
        $expired = $this->createDeparture($profile, $vehicle, ['accepting_until' => now()->subMinute(), 'boarding_name' => 'Titik Kedaluwarsa']);
        $hidden = $this->createDeparture($profile, $vehicle, ['is_hidden' => true, 'boarding_name' => 'Titik Tersembunyi']);

        $search = $this->get(route('travel.search', ['date' => today()->format('Y-m-d')]));
        $search->assertOk();
        $search->assertDontSee('Titik Penuh');
        $search->assertDontSee('Titik Berangkat');
        $search->assertDontSee('Titik Kedaluwarsa');
        $search->assertDontSee('Titik Tersembunyi');

        // Full & expired show status and hide WhatsApp button
        $this->get(route('travel.show', $full))->assertOk()->assertSee('Penuh')->assertDontSee('Hubungi via WhatsApp');
        $this->get(route('travel.show', $expired))->assertOk()->assertSee('Kedaluwarsa')->assertDontSee('Hubungi via WhatsApp');

        // Hidden departure hides driver and vehicle details
        $this->get(route('travel.show', $hidden))
            ->assertOk()
            ->assertSee('Keberangkatan ini sedang tidak tersedia')
            ->assertDontSee($profile->display_name)
            ->assertDontSee($vehicle->brand_model);
    }

    public function test_unapproved_driver_cannot_publish_and_admin_approval_grants_driver_role(): void
    {
        $applicant = User::factory()->create();
        $applicant->assignRole('passenger');

        $this->actingAs($applicant)
            ->post(route('account.driver.store'), [
                'display_name' => 'Sopir Baru',
                'whatsapp_number' => '081111222333',
            ])
            ->assertRedirect();

        $profile = $applicant->fresh()->driverProfile;
        $this->assertEquals(DriverProfile::STATUS_PENDING, $profile->status);
        $this->assertFalse($applicant->fresh()->hasRole('driver'));

        // Cannot access /sopir before approval
        $this->actingAs($applicant)->get(route('sopir.dashboard'))->assertForbidden();

        // Admin approves profile
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->post(route('admin.profiles.approve', $profile))
            ->assertRedirect();

        $this->assertTrue($applicant->fresh()->hasRole('driver'));
        $this->actingAs($applicant->fresh())->get(route('sopir.dashboard'))->assertOk();
    }

    public function test_driver_cannot_manage_other_driver_data_or_download_private_document(): void
    {
        Storage::fake('local');

        [$driver1, $profile1, $vehicle1] = $this->createApprovedDriver();
        [$driver2, $profile2, $vehicle2] = $this->createApprovedDriver();

        $docPath = UploadedFile::fake()->create('sim.pdf', 100)->store('driver-documents', 'local');
        $profile1->update(['verification_document_path' => $docPath]);

        $trip1 = $this->createDeparture($profile1, $vehicle1);

        // Driver 2 cannot adjust seats, transition status, update vehicle, or download Driver 1's document
        $this->actingAs($driver2)->post(route('sopir.departures.seats', $trip1), ['delta' => -1])->assertForbidden();
        $this->actingAs($driver2)->post(route('sopir.departures.status', $trip1), ['status' => 'departed'])->assertForbidden();
        $this->actingAs($driver2)->put(route('sopir.vehicles.update', $vehicle1), [
            'brand_model' => 'Hacked',
            'plate_number' => 'DD 9999 ZZ',
            'passenger_capacity' => 4,
        ])->assertForbidden();
        $this->actingAs($driver2)->get(route('account.driver.document', $profile1))->assertForbidden();

        // Unapproved vehicle cannot be used to publish
        $unapprovedVehicle = Vehicle::create([
            'driver_profile_id' => $profile2->id,
            'brand_model' => 'Honda Brio',
            'plate_number' => 'DD 5555 CC',
            'passenger_capacity' => 3,
            'status' => Vehicle::STATUS_PENDING,
        ]);

        $this->actingAs($driver2)->post(route('sopir.departures.store'), [
            'action_mode' => 'ngetem',
            'vehicle_id' => $unapprovedVehicle->id,
            'origin_region_id' => $this->makassar->id,
            'destination_region_id' => $this->bulukumba->id,
            'departure_date' => today()->format('Y-m-d'),
            'schedule_mode' => 'waiting',
            'accepting_until_time' => now()->addHours(2)->format('H:i'),
            'boarding_name' => 'Alauddin',
            'boarding_latitude' => -5.16,
            'boarding_longitude' => 119.43,
            'dropoff_area' => 'Bulukumba',
            'price_per_seat' => 100000,
            'total_seats' => 2,
        ])->assertSessionHasErrors('vehicle_id');
    }

    public function test_seat_adjustment_respects_bounds_and_expired_or_terminal_rules(): void
    {
        [$driver, $profile, $vehicle] = $this->createApprovedDriver();
        $trip = $this->createDeparture($profile, $vehicle, ['total_seats' => 2, 'available_seats' => 1]);

        // Reduce to 0 -> full
        $this->actingAs($driver)->post(route('sopir.departures.seats', $trip), ['delta' => -1])->assertRedirect();
        $this->assertEquals(0, $trip->fresh()->available_seats);
        $this->assertEquals('Penuh', $trip->fresh()->publicStatusLabel());

        // Cannot reduce below 0
        $this->actingAs($driver)->post(route('sopir.departures.seats', $trip), ['delta' => -1])->assertSessionHasErrors('seats');

        // Increase back to 1 -> reopens
        $this->actingAs($driver)->post(route('sopir.departures.seats', $trip), ['delta' => 1])->assertRedirect();
        $this->assertEquals(1, $trip->fresh()->available_seats);
        $this->assertTrue($trip->fresh()->isAcceptingPassengers());

        // Mark departed -> terminal, cannot reopen or adjust seats
        $this->actingAs($driver)->post(route('sopir.departures.status', $trip), ['status' => 'departed'])->assertRedirect();
        $this->actingAs($driver)->post(route('sopir.departures.status', $trip), ['status' => 'ngetem'])->assertSessionHasErrors('status');
        $this->actingAs($driver)->post(route('sopir.departures.seats', $trip), ['delta' => 1])->assertSessionHasErrors('seats');

        // Expired trip cannot adjust seats even before scheduler runs
        $expiredTrip = $this->createDeparture($profile, $vehicle, [
            'status' => TravelDeparture::STATUS_SCHEDULED,
            'accepting_until' => now()->subMinutes(5),
        ]);
        $this->actingAs($driver)->post(route('sopir.departures.seats', $expiredTrip), ['delta' => -1])->assertSessionHasErrors('seats');
    }

    public function test_admin_suspension_removes_listing_and_last_admin_cannot_be_revoked(): void
    {
        [$driver, $profile, $vehicle] = $this->createApprovedDriver();
        $trip = $this->createDeparture($profile, $vehicle, ['boarding_name' => 'Titik Suspend Test']);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Suspend profile -> listing disappears from public search
        $this->actingAs($admin)
            ->post(route('admin.profiles.suspend', $profile), ['reason' => 'Pelanggaran aturan'])
            ->assertRedirect();

        $this->get(route('travel.search', ['date' => today()->format('Y-m-d')]))
            ->assertDontSee('Titik Suspend Test');

        // Cannot revoke last admin role
        $this->actingAs($admin)
            ->post(route('admin.users.roles', $admin), ['roles' => ['passenger']])
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->hasRole('admin'));
    }

    public function test_dashboard_redirects_by_role_and_legacy_angkot_routes_remain_accessible(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));

        [$driver] = $this->createApprovedDriver();
        $this->actingAs($driver)->get('/dashboard')->assertRedirect(route('sopir.dashboard'));

        $passenger = User::factory()->create();
        $passenger->assignRole('passenger');
        $this->actingAs($passenger)->get('/dashboard')->assertRedirect(route('account.driver'));

        // Legacy routes show deprecation popup directing back to rental/travel
        $this->get('/angkot')->assertOk()->assertSee('Fitur Sudah Tidak Disupport');
        $this->get('/direction')->assertOk()->assertSee('Fitur Sudah Tidak Disupport');
        $this->get('/carter')->assertOk()->assertSee('Fitur Sudah Tidak Disupport');
    }

    public function test_driver_public_profile_shows_trip_history_and_censored_passenger_names(): void
    {
        [$driver, $profile, $vehicle] = $this->createApprovedDriver();
        $trip = $this->createDeparture($profile, $vehicle);

        $passenger = User::factory()->create(['name' => 'Andi Pratama']);
        $passenger->assignRole('passenger');

        \App\Models\TravelBooking::create([
            'travel_departure_id' => $trip->id,
            'passenger_user_id' => $passenger->id,
            'seats_count' => 1,
            'total_price' => 100000,
            'status' => \App\Models\TravelBooking::STATUS_CONFIRMED,
            'payment_status' => \App\Models\TravelBooking::PAYMENT_UNPAID,
        ]);

        $response = $this->get(route('travel.drivers.show', $profile));
        $response->assertOk();
        $response->assertSee($profile->display_name);
        $response->assertSee('An** Pr*****');
        $response->assertDontSee('Andi Pratama');
    }

    public function test_search_matches_intermediate_via_regions(): void
    {
        $bantaeng = Region::create(['name' => 'Bantaeng', 'slug' => 'bantaeng', 'is_active' => true]);
        $takalar = Region::create(['name' => 'Takalar', 'slug' => 'takalar', 'is_active' => true]);

        [$driver, $profile, $vehicle] = $this->createApprovedDriver();
        $trip = $this->createDeparture($profile, $vehicle, [
            'origin_region_id' => $this->makassar->id,
            'destination_region_id' => $this->bulukumba->id,
            'boarding_name' => 'Titik Via Test',
        ]);

        $trip->viaRegions()->sync([
            $takalar->id => ['stop_order' => 1],
            $bantaeng->id => ['stop_order' => 2],
        ]);

        // Search Makassar -> Bantaeng (via region)
        $this->get(route('travel.search', [
            'origin' => 'makassar',
            'destination' => 'bantaeng',
            'date' => today()->format('Y-m-d'),
        ]))->assertOk()->assertSee('Titik Via Test');

        // Search Takalar (via) -> Bulukumba (destination)
        $this->get(route('travel.search', [
            'origin' => 'takalar',
            'destination' => 'bulukumba',
            'date' => today()->format('Y-m-d'),
        ]))->assertOk()->assertSee('Titik Via Test');
    }
}
