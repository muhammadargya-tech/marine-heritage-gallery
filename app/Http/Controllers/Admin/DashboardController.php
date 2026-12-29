<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Reservation;
use App\Models\RoomBooking;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $collectionsCount = Collection::active()->count();
        $pendingCount = Reservation::where('status', 'pending')->count()
            + RoomBooking::where('status', 'pending')->count();
        $unreadCount = auth()->user()->unreadNotifications()->count();
        $todayCount = Reservation::whereDate('visit_date', $today)
            ->whereIn('status', ['pending', 'confirmed'])->count()
            + RoomBooking::whereDate('booking_date', $today)
                ->whereIn('status', ['pending', 'confirmed'])->count();

        $upcoming = collect();
        Reservation::whereDate('visit_date', '>=', $today)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('visit_date')->orderBy('visit_time')
            ->limit(8)->get()->each(function ($r) use (&$upcoming) {
                $upcoming->push((object) [
                    'code' => $r->code,
                    'name' => $r->name,
                    'type' => 'kunjungan',
                    'type_label' => __('messages.admin.reservasi.type_visit'),
                    'date' => $r->visit_date,
                    'time' => $r->visit_time,
                    'quantity' => $r->group_size,
                    'status' => $r->status,
                    'url' => route('admin.reservasi.show', ['type' => 'kunjungan', 'reservation' => $r->id]),
                ]);
            });
        RoomBooking::whereDate('booking_date', '>=', $today)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('booking_date')->orderBy('start_time')
            ->limit(8)->get()->each(function ($r) use (&$upcoming) {
                $upcoming->push((object) [
                    'code' => $r->code,
                    'name' => $r->name,
                    'type' => 'ruang',
                    'type_label' => __('messages.admin.reservasi.type_room'),
                    'date' => $r->booking_date,
                    'time' => $r->start_time . ' - ' . $r->end_time,
                    'quantity' => $r->participants,
                    'status' => $r->status,
                    'url' => route('admin.reservasi.show', ['type' => 'ruang', 'reservation' => $r->id]),
                ]);
            });

        $upcoming = $upcoming->sortBy(fn ($i) => $i->date->toDateString() . ' ' . $i->time)->take(5)->values();
        $notifications = auth()->user()->notifications()->latest()->limit(4)->get();

        $statusClasses = [
            'pending_confirmation' => 'bg-sky-50 text-sky-800 border-sky-200',
            'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
            'confirmed' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'cancelled' => 'bg-slate-100 text-slate-600 border-slate-200',
        ];

        return view('admin.dashboard', compact(
            'collectionsCount', 'pendingCount', 'unreadCount', 'todayCount',
            'upcoming', 'notifications', 'statusClasses'
        ));
    }
}
