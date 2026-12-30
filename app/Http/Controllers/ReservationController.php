<?php

namespace App\Http\Controllers;

use App\Mail\ReservationConfirmation;
use App\Models\Reservation;
use App\Models\RoomBooking;
use App\Services\AdminNotifier;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function kunjungan(): View
    {
        return view('reservasi.kunjungan');
    }

    public function storeKunjungan(Request $request, AdminNotifier $notifier): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^(?:\+62|62|0)[0-9\s-]{7,15}$/'],
            'visit_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:' . now()->addDays(90)->toDateString(),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($this->isClosedDay($value)) {
                        $fail(__('messages.form.validation.visit_date_closed'));
                    }
                },
            ],
            'visit_time' => ['required', 'date_format:H:i', 'after_or_equal:08:00', 'before_or_equal:18:00'],
            'group_size' => ['required', 'integer', 'min:1', 'max:200'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'visit_date.after_or_equal' => __('messages.form.validation.visit_date_past'),
            'visit_date.before_or_equal' => __('messages.form.validation.date_too_far'),
            'visit_time.after_or_equal' => __('messages.form.validation.visit_time_min'),
            'visit_time.before_or_equal' => __('messages.form.validation.visit_time_max'),
            'email.required' => __('messages.form.validation.email_required'),
            'email.email' => __('messages.form.validation.email_invalid'),
            'phone.required' => __('messages.form.validation.phone_required'),
            'phone.regex' => __('messages.form.validation.phone_invalid'),
            'group_size.min' => __('messages.form.validation.group_size_min'),
            'group_size.max' => __('messages.form.validation.group_size_max'),
        ]);

        $validated['code'] = $this->generateCode('MHG-KUN', Reservation::class);
        $validated['status'] = 'pending_confirmation';
        $validated['confirmation_token'] = Str::random(64);

        $reservation = Reservation::create($validated);

        Mail::to($reservation->email)->queue(new ReservationConfirmation($reservation));

        $notifier->notify($this->adminPayload(
            event: 'reservation_created',
            title: 'Reservasi Kunjungan Baru',
            reservation: $reservation,
            type: 'kunjungan',
            extra: [
                'Status: Menunggu konfirmasi email pengunjung',
            ]
        ));

        return redirect()->route('reservasi.kunjungan')
            ->with('reservation_code', $reservation->code)
            ->with('reservation_summary', [
                'date' => $reservation->visit_date?->format('d M Y'),
                'time' => (string) $reservation->visit_time,
                'quantity_label' => __('messages.form.summary_visitors'),
                'quantity' => $reservation->group_size,
            ])
            ->with('success', __('messages.form.validation.success_visit_confirmation', [
                'code' => $reservation->code,
                'email' => $reservation->email,
            ]));
    }

    public function ruang(): View
    {
        return view('reservasi.ruang-rapat');
    }

    public function storeRuang(Request $request, AdminNotifier $notifier): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^(?:\+62|62|0)[0-9\s-]{7,15}$/'],
            'institution' => ['nullable', 'string', 'max:150'],
            'booking_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:' . now()->addDays(90)->toDateString(),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($this->isClosedDay($value)) {
                        $fail(__('messages.form.validation.booking_date_closed'));
                    }
                },
            ],
            'start_time' => ['required', 'date_format:H:i', 'after_or_equal:09:00', 'before_or_equal:16:30'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time', 'before_or_equal:17:00'],
            'participants' => ['required', 'integer', 'min:1', 'max:50'],
            'purpose' => ['nullable', 'string', 'max:1000'],
        ], [
            'booking_date.after_or_equal' => __('messages.form.validation.booking_date_past'),
            'booking_date.before_or_equal' => __('messages.form.validation.date_too_far'),
            'start_time.after_or_equal' => __('messages.form.validation.start_time_min'),
            'start_time.before_or_equal' => __('messages.form.validation.start_time_max'),
            'end_time.after' => __('messages.form.validation.end_time_after'),
            'end_time.before_or_equal' => __('messages.form.validation.end_time_max'),
            'email.required' => __('messages.form.validation.email_required'),
            'email.email' => __('messages.form.validation.email_invalid'),
            'phone.required' => __('messages.form.validation.phone_required'),
            'phone.regex' => __('messages.form.validation.phone_invalid'),
            'participants.min' => __('messages.form.validation.participants_min'),
            'participants.max' => __('messages.form.validation.participants_max'),
        ]);

        // Cek bentrok dan simpan dalam satu transaksi agar jadwal tidak bertumpang tindih
        $booking = DB::transaction(function () use ($validated) {
            $conflict = RoomBooking::whereDate('booking_date', $validated['booking_date'])
                ->whereIn('status', ['pending_confirmation', 'pending', 'confirmed'])
                ->where(function ($query) use ($validated) {
                    $query->where('start_time', '<', $validated['end_time'])
                          ->where('end_time', '>', $validated['start_time']);
                })
                ->exists();

            if ($conflict) {
                return null;
            }

            $validated['code'] = $this->generateCode('MHG-RPT', RoomBooking::class);
            $validated['status'] = 'pending_confirmation';
            $validated['confirmation_token'] = Str::random(64);

            $booking = RoomBooking::create($validated);

            Mail::to($booking->email)->queue(new ReservationConfirmation($booking));

            return $booking;
        });

        if (! $booking) {
            return redirect()->back()->withInput()->withErrors([
                'start_time' => __('messages.form.validation.conflict'),
            ]);
        }

        $notifier->notify($this->adminPayload(
            event: 'reservation_created',
            title: 'Reservasi Ruang Rapat Baru',
            reservation: $booking,
            type: 'ruang',
            extra: [
                'Status: Menunggu konfirmasi email pengunjung',
            ]
        ));

        return redirect()->route('reservasi.ruang')
            ->with('reservation_code', $booking->code)
            ->with('reservation_summary', [
                'date' => $booking->booking_date?->format('d M Y'),
                'time' => $booking->start_time . ' – ' . $booking->end_time . ' WIB',
                'quantity_label' => __('messages.form.summary_participants'),
                'quantity' => $booking->participants,
            ])
            ->with('success', __('messages.form.validation.success_room_confirmation', [
                'code' => $booking->code,
                'email' => $booking->email,
            ]));
    }

    /**
     * Live availability check for the meeting room (F5).
     */
    public function checkAvailability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        if ($this->isClosedDay($validated['booking_date'])) {
            return response()->json([
                'available' => false,
                'message' => __('messages.form.validation.available_closed'),
            ]);
        }

        $conflict = RoomBooking::whereDate('booking_date', $validated['booking_date'])
            ->whereIn('status', ['pending_confirmation', 'pending', 'confirmed'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->first();

        return response()->json([
            'available' => ! $conflict,
            'message' => $conflict
                ? __('messages.form.validation.available_conflict', [
                    'start' => (string) $conflict->start_time,
                    'end' => (string) $conflict->end_time,
                ])
                : __('messages.form.validation.available_ok'),
        ]);
    }

    private function isClosedDay(mixed $date): bool
    {
        try {
            // Galeri dan ruang rapat hanya beroperasi Senin (1) sampai Kamis (4).
            return Carbon::parse((string) $date)->dayOfWeekIso >= 5;
        } catch (\Throwable) {
            return false;
        }
    }

    private function generateCode(string $prefix, string $model): string
    {
        do {
            $code = $prefix.'-'.now()->format('Ymd').'-'.strtoupper(str()->random(5));
        } while ($model::where('code', $code)->exists());

        return $code;
    }

    /**
     * @return array{event:string,title:string,message:string,url:?string,meta:array,email_subject:string,email_lines:array<int,string>}
     */
    private function adminPayload(string $event, string $title, Reservation|RoomBooking $reservation, string $type, array $extra = []): array
    {
        $isVisit = $type === 'kunjungan';
        $date = $isVisit ? $reservation->visit_date : $reservation->booking_date;
        $dateText = $date ? $date->format('d M Y') : '-';
        $timeText = $isVisit
            ? (string) $reservation->visit_time
            : ((string) $reservation->start_time . ' - ' . (string) $reservation->end_time . ' WIB');
        $qty = $isVisit ? $reservation->group_size : $reservation->participants;
        $url = null;
        try {
            $url = route('admin.reservasi.show', ['type' => $type, 'reservation' => $reservation->id]);
        } catch (\Throwable $e) {
            $url = route('admin.reservasi.index');
        }

        $lines = array_values(array_filter([
            'Kode: ' . $reservation->code,
            'Nama: ' . $reservation->name,
            'Email: ' . $reservation->email,
            'Telepon: ' . $reservation->phone,
            'Tanggal: ' . $dateText,
            'Waktu: ' . $timeText,
            ($isVisit ? 'Jumlah: ' : 'Peserta: ') . $qty . ' orang',
            (! $isVisit && $reservation->institution) ? 'Institusi: ' . $reservation->institution : null,
            ...$extra,
        ]));

        return [
            'event' => $event,
            'title' => $title,
            'message' => implode(' | ', array_slice($lines, 0, 3)),
            'url' => $url,
            'meta' => [
                'code' => $reservation->code,
                'type' => $type,
                'reservation_id' => $reservation->id,
                'status' => $reservation->status,
            ],
            'email_subject' => '[MHG] ' . $title . ' - ' . $reservation->code,
            'email_lines' => $lines,
        ];
    }

    public function confirm(Request $request, string $token, AdminNotifier $notifier): RedirectResponse
    {
        $type = 'kunjungan';
        $reservation = Reservation::where('confirmation_token', $token)
            ->whereNull('confirmed_at')
            ->first();

        if (!$reservation) {
            $reservation = RoomBooking::where('confirmation_token', $token)
                ->whereNull('confirmed_at')
                ->first();
            $type = 'ruang';
        }

        if (!$reservation) {
            return redirect()->route('beranda')->with('error', __('messages.email.confirmation.invalid'));
        }

        // Check if token expired (24 hours)
        if ($reservation->created_at->addHours(24)->isPast()) {
            $reservation->update(['status' => 'cancelled']);
            return redirect()->route('beranda')->with('error', __('messages.email.confirmation.expired'));
        }

        $reservation->update([
            'status' => 'pending',
            'confirmed_at' => now(),
        ]);

        $notifier->notify($this->adminPayload(
            event: 'reservation_confirmed',
            title: $type === 'kunjungan' ? 'Reservasi Kunjungan Terkonfirmasi' : 'Reservasi Ruang Rapat Terkonfirmasi',
            reservation: $reservation,
            type: $type,
            extra: [
                'Status: Email sudah dikonfirmasi, menunggu approval admin',
                'Dikonfirmasi: ' . now()->format('d M Y H:i'),
            ]
        ));

        return redirect()->route('beranda')->with('success', __('messages.email.confirmation.success', ['code' => $reservation->code ?? $reservation->booking_code]));
    }
}
