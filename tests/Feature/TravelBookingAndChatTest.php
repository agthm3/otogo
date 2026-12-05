<?php

namespace Tests\Feature;

use App\Models\DriverProfile;
use App\Models\Region;
use App\Models\TravelBooking;
use App\Models\TravelConversation;
use App\Models\TravelDeparture;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TravelBookingAndChatTest extends TestCase
{
    use RefreshDatabase;

    protected Region $makassar;
    protected Region $bulukumba;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->makassar = Region::create(['name' => 'Makassar', 'slug' => 'makassar', 'is_active' => true]);
        $this->bulukumba = Region::create(['name' => 'Bulukumba', 'slug' => 'bulukumba', 'is_active' => true]);
    }

    private function createDepartureWithDriver(): array
    {
        $driverUser = User::factory()->create();
        $driverUser->assignRole(['passenger', 'driver']);

        $profile = DriverProfile::create([
            'user_id' => $driverUser->id,
            'display_name' => 'Daeng Rahmat',
            'whatsapp_number' => '081241000001',
            'status' => DriverProfile::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        $vehicle = Vehicle::create([
            'driver_profile_id' => $profile->id,
            'brand_model' => 'Toyota Avanza',
            'plate_number' => 'DD 1421 AB',
            'passenger_capacity' => 6,
            'status' => Vehicle::STATUS_APPROVED,
            'verified_at' => now(),
        ]);

        $departure = TravelDeparture::create([
            'driver_profile_id' => $profile->id,
            'vehicle_id' => $vehicle->id,
            'origin_region_id' => $this->makassar->id,
            'destination_region_id' => $this->bulukumba->id,
            'driver_display_name' => $profile->display_name,
            'vehicle_snapshot' => $vehicle->displayLabel(),
            'boarding_name' => 'Pertigaan Alauddin',
            'boarding_latitude' => -5.1665,
            'boarding_longitude' => 119.4335,
            'dropoff_area' => 'Kota Bulukumba',
            'departure_date' => today(),
            'schedule_mode' => TravelDeparture::SCHEDULE_WAITING,
            'accepting_until' => now()->addHours(4),
            'price_per_seat' => 100000,
            'total_seats' => 3,
            'available_seats' => 3,
            'status' => TravelDeparture::STATUS_NGETEM,
        ]);

        return [$driverUser, $profile, $departure];
    }

    public function test_passenger_can_book_in_app_receive_ticket_and_cancel_restoring_seats(): void
    {
        [$driverUser, $profile, $departure] = $this->createDepartureWithDriver();
        $passenger = User::factory()->create();
        $passenger->assignRole('passenger');

        $otherPassenger = User::factory()->create();
        $otherPassenger->assignRole('passenger');

        // Overbooking rejected
        $this->actingAs($passenger)
            ->post(route('travel.book', $departure), ['seats_count' => 5])
            ->assertSessionHasErrors('seats_count');

        // Book 2 seats
        $response = $this->actingAs($passenger)
            ->post(route('travel.book', $departure), ['seats_count' => 2]);

        $booking = TravelBooking::first();
        $this->assertNotNull($booking);
        $response->assertRedirect(route('akun.tickets.show', $booking));
        $this->assertEquals(1, $departure->fresh()->available_seats);
        $this->assertEquals(200000, $booking->total_price);

        // Ticket page renders
        $this->actingAs($passenger)
            ->get(route('akun.tickets.show', $booking))
            ->assertOk()
            ->assertSee($booking->ticket_code);

        // Another passenger cannot view or cancel
        $this->actingAs($otherPassenger)->get(route('akun.tickets.show', $booking))->assertForbidden();
        $this->actingAs($otherPassenger)->post(route('akun.tickets.cancel', $booking))->assertForbidden();

        // Driver marks paid
        $this->actingAs($driverUser)->post(route('sopir.bookings.paid', $booking))->assertRedirect();
        $this->assertEquals(TravelBooking::PAYMENT_PAID, $booking->fresh()->payment_status);

        // Passenger cancels -> seats restored
        $this->actingAs($passenger)->post(route('akun.tickets.cancel', $booking))->assertRedirect();
        $this->assertEquals(TravelBooking::STATUS_CANCELLED, $booking->fresh()->status);
        $this->assertEquals(3, $departure->fresh()->available_seats);
    }

    public function test_passenger_and_driver_can_chat_in_app_and_third_party_is_blocked(): void
    {
        [$driverUser, $profile, $departure] = $this->createDepartureWithDriver();
        $passenger = User::factory()->create();
        $passenger->assignRole('passenger');

        $stranger = User::factory()->create();
        $stranger->assignRole('passenger');

        // Passenger starts chat
        $startRes = $this->actingAs($passenger)->post(route('travel.chat.start', $departure));
        $conversation = TravelConversation::first();
        $this->assertNotNull($conversation);
        $startRes->assertRedirect(route('chat.show', $conversation));

        // Passenger sends message
        $this->actingAs($passenger)
            ->post(route('chat.send', $conversation), ['body' => 'Halo Pak, masih ada 2 kursi?'])
            ->assertRedirect();

        // Driver views & replies via JSON
        $this->actingAs($driverUser)
            ->get(route('chat.show', $conversation))
            ->assertOk()
            ->assertSee('Halo Pak, masih ada 2 kursi?');

        $this->actingAs($driverUser)
            ->postJson(route('chat.send', $conversation), ['body' => 'Masih ada, silakan merapat.'])
            ->assertOk()
            ->assertJsonPath('message.body', 'Masih ada, silakan merapat.');

        // Passenger polls messages
        $this->actingAs($passenger)
            ->getJson(route('chat.poll', $conversation))
            ->assertOk()
            ->assertJsonCount(2, 'messages');

        // Stranger cannot view, send, or poll
        $this->actingAs($stranger)->get(route('chat.show', $conversation))->assertForbidden();
        $this->actingAs($stranger)->post(route('chat.send', $conversation), ['body' => 'Hack'])->assertForbidden();
        $this->actingAs($stranger)->getJson(route('chat.poll', $conversation))->assertForbidden();
    }

    public function test_passenger_can_review_driver_and_only_admin_can_upload_driver_photo(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        [$driverUser, $profile, $departure] = $this->createDepartureWithDriver();
        $passenger = User::factory()->create();
        $passenger->assignRole('passenger');

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Passenger books and submits review
        $this->actingAs($passenger)->post(route('travel.book', $departure), ['seats_count' => 1]);
        $booking = TravelBooking::first();

        $this->actingAs($passenger)
            ->post(route('akun.tickets.review', $booking), [
                'rating' => 5,
                'comment' => 'Sopir ramah dan tepat waktu!',
            ])
            ->assertRedirect();

        $this->assertEquals(5.0, $profile->fresh()->averageRating());
        $this->get(route('travel.show', $departure))
            ->assertOk()
            ->assertSee('Sopir ramah dan tepat waktu!');

        // Non-admin cannot upload driver profile photo
        $photo = \Illuminate\Http\UploadedFile::fake()->image('driver.jpg');
        $this->actingAs($driverUser)
            ->post(route('admin.profiles.photo', $profile), ['photo' => $photo])
            ->assertForbidden();

        // Admin uploads driver profile photo
        $this->actingAs($admin)
            ->post(route('admin.profiles.photo', $profile), ['photo' => $photo])
            ->assertRedirect();

        $this->assertNotNull($profile->fresh()->photo_path);
    }
}
