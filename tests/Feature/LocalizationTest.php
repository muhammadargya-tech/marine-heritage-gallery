<?php

namespace Tests\Feature;

use App\Models\RoomBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_defaults_to_indonesian(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('lang="id"', false)
            ->assertSee('Tur Virtual')
            ->assertSee('Jejak sejarah maritim Indonesia')
            ->assertSee('Tata Tertib Kunjungan')
            ->assertDontSee('id="reservasi"', false)
            ->assertSee('Syarat &amp; Ketentuan', false);

        $this->get(route('reservasi.index'))
            ->assertOk()
            ->assertSee('lang="id"', false)
            ->assertSee('Reservasi Kunjungan')
            ->assertSee('Booking Ruang Rapat')
            ->assertSee('Tur Virtual');
    }

    public function test_switching_to_english_updates_homepage_and_persists(): void
    {
        $this->get('/locale/en')->assertRedirect('/');

        $this->get('/')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('Virtual Tour')
            ->assertSee("Traces of Indonesia's Maritime History")
            ->assertSee('Visitor Guidelines')
            ->assertDontSee('id="reservasi"', false)
            ->assertSee('Terms &amp; Conditions', false)
            ->assertDontSee('Jejak sejarah maritim Indonesia');

        $this->get(route('reservasi.index'))
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('Visit Reservation')
            ->assertSee('Meeting Room Booking')
            ->assertSee('Virtual Tour');

        $this->get('/')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('const labels = [\'Welcome\', \'Exhibition Hall\'];', false);
    }

    private function nextOpenDay(int $offset = 1): string
    {
        $date = now()->addDays($offset);
        while ($date->dayOfWeekIso >= 5) {
            $date->addDay();
        }

        return $date->toDateString();
    }

    public function test_english_applies_to_reservation_form_validation_and_success(): void
    {
        $this->get('/locale/en')->assertRedirect('/');

        $this->get(route('reservasi.kunjungan'))
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('Full Name')
            ->assertSee('Submit Reservation');

        $this->post(route('reservasi.kunjungan.store'), [])
            ->assertSessionHasErrors(['name' => 'The name field is required.']);

        $this->post(route('reservasi.kunjungan.store'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '081234567890',
            'visit_date' => $this->nextOpenDay(2),
            'visit_time' => '10:00',
            'group_size' => 2,
        ])->assertSessionHas('success', function ($message) {
            return str_contains($message, 'john@example.com');
        });
    }

    public function test_english_applies_to_room_booking_conflict_error(): void
    {
        $this->get('/locale/en')->assertRedirect('/');

        $date = $this->nextOpenDay(3);
        RoomBooking::create([
            'code' => 'MHG-RPT-LOCALE-1',
            'name' => 'Existing Booking',
            'email' => 'existing@example.com',
            'phone' => '081111111111',
            'booking_date' => $date,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'participants' => 10,
            'status' => 'pending',
        ]);

        $this->post(route('reservasi.ruang.store'), [
            'name' => 'Second Booking',
            'email' => 'second@example.com',
            'phone' => '082222222222',
            'booking_date' => $date,
            'start_time' => '11:00',
            'end_time' => '13:00',
            'participants' => 10,
        ])->assertRedirect()
            ->assertSessionHasErrors([
            'start_time' => __('messages.form.validation.conflict', [], 'en'),
        ]);
    }

    public function test_switching_back_to_indonesian_and_rejecting_unsupported_locale(): void
    {
        $this->get('/locale/en')->assertRedirect('/');
        $this->get('/')->assertSee('lang="en"', false);

        $this->get('/locale/id')->assertRedirect('/');
        $this->get('/')->assertSee('lang="id"', false)->assertSee('Tur Virtual');

        $this->get('/locale/fr')->assertNotFound();
    }
}
