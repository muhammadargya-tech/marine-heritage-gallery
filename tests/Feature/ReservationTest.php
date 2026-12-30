<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\RoomBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_reservation_pages_can_be_viewed(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Koleksi')
            ->assertSee('Tata Tertib Kunjungan')
            ->assertDontSee('id="reservasi"', false);
        $this->get(route('reservasi.index'))
            ->assertOk()
            ->assertSee('Reservasi Kunjungan')
            ->assertSee('Booking Ruang Rapat')
            ->assertSee('Tur Virtual');
        $this->get(route('reservasi.kunjungan'))->assertOk()->assertSee('Reservasi Kunjungan');
        $this->get(route('reservasi.ruang'))->assertOk()->assertSee('Booking Ruang Rapat');
    }

    public function test_kunjungan_requires_valid_fields(): void
    {
        $this->post(route('reservasi.kunjungan.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'phone', 'visit_date', 'visit_time', 'group_size']);

        $this->assertDatabaseCount('reservations', 0);
    }

    private function nextOpenDay(int $offset = 1): string
    {
        $date = now()->addDays($offset);
        while ($date->dayOfWeekIso >= 5) {
            $date->addDay();
        }

        return $date->toDateString();
    }

    public function test_kunjungan_is_saved_with_pending_status(): void
    {
        $response = $this->post(route('reservasi.kunjungan.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'visit_date' => $this->nextOpenDay(3),
            'visit_time' => '10:00',
            'group_size' => 5,
            'notes' => 'Rombongan sekolah',
        ]);

        $response->assertRedirect(route('reservasi.kunjungan'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('reservation_summary');

        $reservation = Reservation::first();
        $this->assertNotNull($reservation);
        $this->assertSame('pending_confirmation', $reservation->status);
        $this->assertStringStartsWith('MHG-KUN-', $reservation->code);
        $this->assertSame('budi@example.com', $reservation->email);
        $this->assertNotNull($reservation->confirmation_token);
    }

    public function test_kunjungan_rejects_closed_days_and_out_of_hours(): void
    {
        $friday = now()->next('Friday')->toDateString();

        $this->post(route('reservasi.kunjungan.store'), [
            'name' => 'Pengunjung Jumat',
            'email' => 'jumat@example.com',
            'phone' => '081234567890',
            'visit_date' => $friday,
            'visit_time' => '07:00',
            'group_size' => 2,
        ])->assertSessionHasErrors(['visit_date', 'visit_time']);

        $this->post(route('reservasi.kunjungan.store'), [
            'name' => 'Pengunjung Malam',
            'email' => 'malam@example.com',
            'phone' => '081234567890',
            'visit_date' => $this->nextOpenDay(1),
            'visit_time' => '19:00',
            'group_size' => 2,
        ])->assertSessionHasErrors(['visit_time']);

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_ruang_rapat_is_saved_with_pending_status(): void
    {
        $response = $this->post(route('reservasi.ruang.store'), [
            'name' => 'Siti Rahmawati',
            'email' => 'siti@example.com',
            'phone' => '081298765432',
            'institution' => 'Universitas Maritim',
            'booking_date' => $this->nextOpenDay(2),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'participants' => 20,
            'purpose' => 'Diskusi riset kelautan',
        ]);

        $response->assertRedirect(route('reservasi.ruang'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('reservation_summary');

        $booking = RoomBooking::first();
        $this->assertNotNull($booking);
        $this->assertSame('pending_confirmation', $booking->status);
        $this->assertStringStartsWith('MHG-RPT-', $booking->code);
        $this->assertNotNull($booking->confirmation_token);
    }

    public function test_ruang_rapat_rejects_overlapping_booking(): void
    {
        $date = $this->nextOpenDay(4);

        RoomBooking::create([
            'code' => 'MHG-RPT-TEST-1',
            'name' => 'Booking Pertama',
            'email' => 'pertama@example.com',
            'phone' => '081111111111',
            'booking_date' => $date,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'participants' => 10,
            'status' => 'pending',
        ]);

        $payload = [
            'name' => 'Booking Kedua',
            'email' => 'kedua@example.com',
            'phone' => '082222222222',
            'booking_date' => $date,
            'start_time' => '11:00',
            'end_time' => '13:00',
            'participants' => 10,
        ];

        $this->post(route('reservasi.ruang.store'), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('room_bookings', 1);
    }

    public function test_ruang_rapat_allows_adjacent_time_and_ignores_rejected_booking(): void
    {
        $date = $this->nextOpenDay(5);

        RoomBooking::create([
            'code' => 'MHG-RPT-TEST-2',
            'name' => 'Booking Aktif',
            'email' => 'aktif@example.com',
            'phone' => '081111111111',
            'booking_date' => $date,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'participants' => 10,
            'status' => 'confirmed',
        ]);

        RoomBooking::create([
            'code' => 'MHG-RPT-TEST-3',
            'name' => 'Booking Ditolak',
            'email' => 'ditolak@example.com',
            'phone' => '082222222222',
            'booking_date' => $date,
            'start_time' => '13:00',
            'end_time' => '15:00',
            'participants' => 10,
            'status' => 'rejected',
        ]);

        $this->post(route('reservasi.ruang.store'), [
            'name' => 'Booking Ketiga',
            'email' => 'ketiga@example.com',
            'phone' => '083333333333',
            'booking_date' => $date,
            'start_time' => '11:00',
            'end_time' => '12:00',
            'participants' => 10,
        ])->assertSessionHas('success');

        $this->post(route('reservasi.ruang.store'), [
            'name' => 'Booking Keempat',
            'email' => 'keempat@example.com',
            'phone' => '084444444444',
            'booking_date' => $date,
            'start_time' => '13:00',
            'end_time' => '14:00',
            'participants' => 10,
        ])->assertSessionHas('success');

        $this->assertDatabaseCount('room_bookings', 4);
    }

    public function test_ruang_rapat_enforces_operating_hours_and_closed_days(): void
    {
        $payload = [
            'name' => 'Jam di Luar Operasional',
            'email' => 'jam@example.com',
            'phone' => '081234567890',
            'booking_date' => $this->nextOpenDay(1),
            'start_time' => '08:00',
            'end_time' => '18:00',
            'participants' => 10,
        ];

        $this->post(route('reservasi.ruang.store'), $payload)
            ->assertSessionHasErrors(['start_time', 'end_time']);

        $saturday = now()->next('Saturday')->toDateString();
        $this->post(route('reservasi.ruang.store'), array_merge($payload, [
            'booking_date' => $saturday,
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]))->assertSessionHasErrors(['booking_date']);

        $this->getJson(route('reservasi.availability', [
            'booking_date' => $saturday,
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]))->assertOk()->assertJson(['available' => false]);

        $this->assertDatabaseCount('room_bookings', 0);
    }
}
