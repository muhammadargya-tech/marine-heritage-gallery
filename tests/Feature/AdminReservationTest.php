<?php

namespace Tests\Feature;

use App\Mail\ReservationStatusMail;
use App\Models\Reservation;
use App\Models\RoomBooking;
use App\Models\TelegramChat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminReservationTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        return $user;
    }

    public function test_guest_cannot_access_admin_reservations(): void
    {
        $this->get(route('admin.reservasi.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_and_filter_reservations(): void
    {
        $this->actingAsAdmin();

        Reservation::create([
            'code' => 'MHG-KUN-20261229-AAAAA',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'visit_date' => now()->addDays(2)->toDateString(),
            'visit_time' => '10:00',
            'group_size' => 5,
            'status' => 'pending',
            'confirmed_at' => now(),
        ]);

        RoomBooking::create([
            'code' => 'MHG-RPT-20261229-BBBBB',
            'name' => 'Siti Rahmawati',
            'email' => 'siti@example.com',
            'phone' => '081298765432',
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'participants' => 12,
            'status' => 'pending_confirmation',
        ]);

        $this->get(route('admin.reservasi.index'))
            ->assertOk()
            ->assertSee('MHG-KUN-20261229-AAAAA')
            ->assertSee('MHG-RPT-20261229-BBBBB');

        $this->get(route('admin.reservasi.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('MHG-KUN-20261229-AAAAA')
            ->assertDontSee('MHG-RPT-20261229-BBBBB');

        $this->get(route('admin.reservasi.index', ['q' => 'Siti']))
            ->assertOk()
            ->assertSee('MHG-RPT-20261229-BBBBB')
            ->assertDontSee('MHG-KUN-20261229-AAAAA');
    }

    public function test_admin_can_approve_and_reject_reservation_with_email(): void
    {
        Mail::fake();
        $user = $this->actingAsAdmin();

        $reservation = Reservation::create([
            'code' => 'MHG-KUN-20261229-CCCCC',
            'name' => 'Andi Wijaya',
            'email' => 'andi@example.com',
            'phone' => '081234567891',
            'visit_date' => now()->addDays(2)->toDateString(),
            'visit_time' => '10:00',
            'group_size' => 8,
            'status' => 'pending',
            'confirmed_at' => now(),
        ]);

        $this->get(route('admin.reservasi.show', ['type' => 'kunjungan', 'reservation' => $reservation->id]))
            ->assertOk()
            ->assertSee('Andi Wijaya');

        $this->post(route('admin.reservasi.approve', ['type' => 'kunjungan', 'reservation' => $reservation->id]))
            ->assertRedirect();

        $this->assertSame('confirmed', $reservation->fresh()->status);
        Mail::assertQueued(ReservationStatusMail::class, fn ($mail) => $mail->status === 'approved' && $mail->hasTo('andi@example.com'));

        $this->assertGreaterThan(0, $user->unreadNotifications()->count());

        $this->post(route('admin.reservasi.reject', ['type' => 'kunjungan', 'reservation' => $reservation->id]), [
            'reason' => 'Jadwal penuh',
        ])->assertRedirect();

        $this->assertSame('cancelled', $reservation->fresh()->status);
        Mail::assertQueued(ReservationStatusMail::class, fn ($mail) => $mail->status === 'rejected' && $mail->adminNote === 'Jadwal penuh');
    }

    public function test_admin_cannot_approve_unconfirmed_reservation(): void
    {
        Mail::fake();
        $this->actingAsAdmin();

        $reservation = Reservation::create([
            'code' => 'MHG-KUN-20261229-UNVER',
            'name' => 'Belum Verifikasi',
            'email' => 'belum@example.com',
            'phone' => '081234567893',
            'visit_date' => now()->next('Monday')->toDateString(),
            'visit_time' => '10:00',
            'group_size' => 3,
            'status' => 'pending_confirmation',
        ]);

        $this->get(route('admin.reservasi.show', ['type' => 'kunjungan', 'reservation' => $reservation->id]))
            ->assertOk()
            ->assertSee(__('messages.admin.reservasi.awaiting_email_note'))
            ->assertDontSee(__('messages.admin.reservasi.approve'));

        $this->post(route('admin.reservasi.approve', ['type' => 'kunjungan', 'reservation' => $reservation->id]))
            ->assertRedirect()
            ->assertSessionHas('error', __('messages.admin.reservasi.awaiting_email_note'));

        $this->assertSame('pending_confirmation', $reservation->fresh()->status);
        Mail::assertNothingQueued();
    }

    public function test_notification_endpoints_work(): void
    {
        $user = $this->actingAsAdmin();

        $this->get(route('admin.notifikasi.index'))->assertOk();
        $this->get(route('admin.notifikasi.latest'))
            ->assertOk()
            ->assertJsonStructure(['unread', 'pending', 'notifications']);

        $this->post(route('admin.notifikasi.read_all'))->assertRedirect();
        $this->assertSame(0, $user->unreadNotifications()->count());
    }

    public function test_telegram_subscribers_receive_reservation_notifications(): void
    {
        $this->actingAsAdmin();
        config()->set('services.telegram.bot_token', 'test-token');
        config()->set('services.admin.notification_email', null);
        Mail::fake();
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true, 'result' => ['message_id' => 1]], 200),
        ]);

        TelegramChat::create(['chat_id' => '123456789', 'name' => 'Admin', 'is_active' => true]);

        $reservation = Reservation::create([
            'code' => 'MHG-KUN-20261229-DDDDD',
            'name' => 'Rina Putri',
            'email' => 'rina@example.com',
            'phone' => '081234567892',
            'visit_date' => now()->addDays(2)->toDateString(),
            'visit_time' => '10:00',
            'group_size' => 4,
            'status' => 'pending',
            'confirmed_at' => now(),
        ]);

        $this->post(route('admin.reservasi.approve', ['type' => 'kunjungan', 'reservation' => $reservation->id]))
            ->assertRedirect();

        Http::assertSent(fn ($request) => str_contains($request->url(), 'sendMessage')
            && $request['chat_id'] === '123456789'
            && str_contains($request['text'], 'MHG-KUN-20261229-DDDDD'));
    }
}
