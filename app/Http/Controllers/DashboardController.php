<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $payments = fn () => Payment::visibleTo($user);
        $bookings = fn () => Booking::visibleTo($user);
        $requests = fn () => MaintenanceRequest::visibleTo($user);

        if ($user && $user->isTenant()) {
            $cards = [
                ['Booking Saya', $bookings()->whereIn('status', Booking::BLOCKING_STATUSES)->count(), 'fa-calendar-check', 'info', 'bookings.index'],
                ['Tagihan Belum Dibayar', $payments()->whereIn('status', ['unpaid', 'overdue'])->count(), 'fa-file-invoice-dollar', 'warning', 'payments.index'],
                ['Terlambat', $payments()->where('status', 'overdue')->count(), 'fa-exclamation-triangle', 'danger', 'payments.index'],
                ['Laporan Terbuka', $requests()->where('status', '!=', 'resolved')->count(), 'fa-tools', 'secondary', 'maintenance-requests.index'],
            ];
        } else {
            $rooms = fn () => Room::visibleTo($user);
            $roomsTotal = $rooms()->count();
            $roomsMaintenance = $rooms()->where('status', 'maintenance')->count();
            $roomsOccupied = $rooms()->where('status', 'available')
                ->whereHas('bookings', fn ($b) => $b->whereIn('status', Booking::BLOCKING_STATUSES)
                    ->whereDate('start_date', '<=', today()->toDateString())
                    ->whereDate('end_date', '>', today()->toDateString()))
                ->count();

            $cards = [
                ['Kos', Property::visibleTo($user)->count(), 'fa-building', 'primary', 'properties.index'],
                ['Kamar Kosong Hari Ini', $roomsTotal - $roomsMaintenance - $roomsOccupied, 'fa-door-open', 'success', 'rooms.index'],
                ['Kamar Terisi', $roomsOccupied, 'fa-bed', 'warning', 'rooms.index'],
                ['Kamar Perbaikan', $roomsMaintenance, 'fa-hammer', 'secondary', 'rooms.index'],
                ['Booking Menunggu Bayar', $bookings()->where('status', 'pending')->count(), 'fa-hourglass-half', 'info', 'bookings.index'],
                ['Menunggu Verifikasi', $payments()->where('status', 'waiting_verification')->count(), 'fa-receipt', 'warning', 'payments.index'],
                ['Pembayaran Terlambat', $payments()->where('status', 'overdue')->count(), 'fa-exclamation-triangle', 'danger', 'payments.index'],
                ['Laporan Terbuka', $requests()->where('status', '!=', 'resolved')->count(), 'fa-tools', 'secondary', 'maintenance-requests.index'],
            ];
        }

        // Pendapatan (sewa + denda yang sudah lunas) per bulan, 6 bulan terakhir
        $chart = collect(range(5, 0))->map(function (int $ago) use ($payments) {
            $month = Carbon::now()->subMonthsNoOverflow($ago);

            return [
                'label' => $month->locale('id')->translatedFormat('M Y'),
                'total' => (float) $payments()
                    ->where('status', 'paid')
                    ->whereIn('type', ['rent', 'late_fee'])
                    ->whereBetween('paid_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                    ->sum('amount'),
            ];
        });

        $revenueThisMonth = $chart->last()['total'];

        $latestBookings = $bookings()->with(['tenant', 'room.property'])->latest()->limit(5)->get();
        $attention = $payments()->with('booking.tenant')
            ->whereIn('status', ['waiting_verification', 'overdue'])->orderBy('due_date')->limit(5)->get();
        $openRequests = $requests()->with(['room.property', 'tenant'])
            ->where('status', '!=', 'resolved')->latest()->limit(5)->get();

        $isTenant = (bool) ($user && $user->isTenant());

        return view('dashboard', compact('isTenant', 'cards', 'chart', 'revenueThisMonth', 'latestBookings', 'attention', 'openRequests'));
    }
}
