<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ReservationStatusMail;
use App\Models\Reservation;
use App\Models\RoomBooking;
use App\Services\AdminNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ReservationManagementController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type', 'all');
        $status = $request->query('status', 'all');
        $q = trim((string) $request->query('q', ''));
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $visitQuery = Reservation::query();
        $roomQuery = RoomBooking::query();

        if ($status !== 'all') {
            $visitQuery->where('status', $status);
            $roomQuery->where('status', $status);
        }

        if ($q !== '') {
            $like = '%' . $q . '%';
            $visitQuery->where(function ($query) use ($like) {
                $query->where('code', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like);
            });
            $roomQuery->where(function ($query) use ($like) {
                $query->where('code', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('institution', 'like', $like);
            });
        }

        if ($dateFrom) {
            $visitQuery->whereDate('visit_date', '>=', $dateFrom);
            $roomQuery->whereDate('booking_date', '>=', $dateFrom);
        }
        if ($dateTo) {
            $visitQuery->whereDate('visit_date', '<=', $dateTo);
            $roomQuery->whereDate('booking_date', '<=', $dateTo);
        }

        $items = collect();

        if ($type === 'all' || $type === 'kunjungan') {
            $items = $items->merge(
                $visitQuery->latest()->get()->map(function (Reservation $r) {
                    return (object) [
                        'id' => $r->id,
                        'type' => 'kunjungan',
                        'type_label' => __('messages.admin.reservasi.type_visit'),
                        'code' => $r->code,
                        'name' => $r->name,
                        'email' => $r->email,
                        'phone' => $r->phone,
                        'date' => $r->visit_date,
                        'time' => $r->visit_time,
                        'quantity' => $r->group_size,
                        'status' => $r->status,
                        'created_at' => $r->created_at,
                        'confirmed_at' => $r->confirmed_at,
                        'model' => $r,
                    ];
                })
            );
        }

        if ($type === 'all' || $type === 'ruang') {
            $items = $items->merge(
                $roomQuery->latest()->get()->map(function (RoomBooking $r) {
                    return (object) [
                        'id' => $r->id,
                        'type' => 'ruang',
                        'type_label' => __('messages.admin.reservasi.type_room'),
                        'code' => $r->code,
                        'name' => $r->name,
                        'email' => $r->email,
                        'phone' => $r->phone,
                        'date' => $r->booking_date,
                        'time' => $r->start_time . ' - ' . $r->end_time,
                        'quantity' => $r->participants,
                        'status' => $r->status,
                        'created_at' => $r->created_at,
                        'confirmed_at' => $r->confirmed_at,
                        'model' => $r,
                    ];
                })
            );
        }

        $items = $items->sortByDesc('created_at')->values();

        // Simple manual pagination
        $perPage = 15;
        $page = max(1, (int) $request->query('page', 1));
        $total = $items->count();
        $items = $items->slice(($page - 1) * $perPage, $perPage)->values();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator($items, $total, $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        $counts = [
            'pending' => Reservation::where('status', 'pending')->count() + RoomBooking::where('status', 'pending')->count(),
            'pending_confirmation' => Reservation::where('status', 'pending_confirmation')->count() + RoomBooking::where('status', 'pending_confirmation')->count(),
            'confirmed' => Reservation::where('status', 'confirmed')->count() + RoomBooking::where('status', 'confirmed')->count(),
            'cancelled' => Reservation::where('status', 'cancelled')->count() + RoomBooking::where('status', 'cancelled')->count(),
        ];

        return view('admin.reservasi.index', [
            'items' => $paginator,
            'counts' => $counts,
            'filters' => [
                'type' => $type,
                'status' => $status,
                'q' => $q,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
        ]);
    }

    public function show(string $type, int $reservation): View
    {
        [$model, $type] = $this->resolveReservation($type, $reservation);

        return view('admin.reservasi.show', [
            'reservation' => $model,
            'type' => $type,
        ]);
    }

    public function approve(Request $request, string $type, int $reservation, AdminNotifier $notifier): RedirectResponse
    {
        [$model, $type] = $this->resolveReservation($type, $reservation);

        if ($model->status !== 'pending') {
            $message = $model->status === 'pending_confirmation'
                ? __('messages.admin.reservasi.awaiting_email_note')
                : __('messages.admin.reservasi.already_processed');

            return back()->with('error', $message);
        }

        $model->update(['status' => 'confirmed']);

        Mail::to($model->email)->queue(new ReservationStatusMail($model, 'approved'));

        $notifier->notify([
            'event' => 'reservation_approved',
            'title' => 'Reservasi Disetujui',
            'message' => $model->code . ' - ' . $model->name . ' disetujui.',
            'url' => route('admin.reservasi.show', ['type' => $type, 'reservation' => $model->id]),
            'meta' => ['code' => $model->code, 'type' => $type, 'reservation_id' => $model->id, 'status' => 'confirmed'],
            'email_subject' => '[MHG] Reservasi Disetujui - ' . $model->code,
            'email_lines' => [
                'Kode: ' . $model->code,
                'Nama: ' . $model->name,
                'Status: Disetujui (confirmed)',
                'Email konfirmasi status telah dikirim ke pengunjung.',
            ],
        ]);

        return back()->with('success', __('messages.admin.reservasi.approved'));
    }

    public function reject(Request $request, string $type, int $reservation, AdminNotifier $notifier): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        [$model, $type] = $this->resolveReservation($type, $reservation);

        if (! in_array($model->status, ['pending', 'pending_confirmation', 'confirmed'], true)) {
            return back()->with('success', __('messages.admin.reservasi.already_processed'));
        }

        $model->update(['status' => 'cancelled']);

        Mail::to($model->email)->queue(new ReservationStatusMail($model, 'rejected', $validated['reason'] ?? null));

        $notifier->notify([
            'event' => 'reservation_rejected',
            'title' => 'Reservasi Ditolak/Dibatalkan',
            'message' => $model->code . ' - ' . $model->name . ' dibatalkan.',
            'url' => route('admin.reservasi.show', ['type' => $type, 'reservation' => $model->id]),
            'meta' => ['code' => $model->code, 'type' => $type, 'reservation_id' => $model->id, 'status' => 'cancelled'],
            'email_subject' => '[MHG] Reservasi Ditolak - ' . $model->code,
            'email_lines' => array_filter([
                'Kode: ' . $model->code,
                'Nama: ' . $model->name,
                'Status: Ditolak/dibatalkan',
                ($validated['reason'] ?? null) ? 'Alasan: ' . $validated['reason'] : null,
            ]),
        ]);

        return back()->with('success', __('messages.admin.reservasi.rejected'));
    }

    /**
     * @return array{0: Reservation|RoomBooking, 1: string}
     */
    private function resolveReservation(string $type, int $id): array
    {
        if ($type === 'kunjungan') {
            return [Reservation::findOrFail($id), 'kunjungan'];
        }
        if ($type === 'ruang') {
            return [RoomBooking::findOrFail($id), 'ruang'];
        }
        abort(404);
    }
}
