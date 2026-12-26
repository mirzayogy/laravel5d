<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Booking Saya') }}
            </h2>
            <a href="{{ route('venues.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                Cari Venue
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg text-sm">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded-lg text-sm">{{ session('error') }}</div>
            @endif

            @php
                $statusLabels = [
                    'pending' => ['Menunggu', 'bg-yellow-100 text-yellow-800'],
                    'confirmed' => ['Dikonfirmasi', 'bg-green-100 text-green-800'],
                    'cancelled' => ['Dibatalkan', 'bg-red-100 text-red-800'],
                    'completed' => ['Selesai', 'bg-blue-100 text-blue-800'],
                ];
                $paymentLabels = [
                    'unpaid' => ['Belum Bayar', 'bg-gray-100 text-gray-700'],
                    'partially_paid' => ['DP / Sebagian', 'bg-amber-100 text-amber-800'],
                    'paid' => ['Lunas', 'bg-emerald-100 text-emerald-800'],
                    'refunded' => ['Refund', 'bg-purple-100 text-purple-800'],
                ];
            @endphp

            @if ($bookings->isEmpty())
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <p class="text-gray-500 text-sm mb-4">Kamu belum memiliki riwayat booking.</p>
                    <a href="{{ route('venues.index') }}"
                       class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                        Lihat Daftar Venue
                    </a>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Venue & Lapangan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jadwal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pembayaran</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($bookings as $booking)
                                    @php
                                        [$statusText, $statusClass] = $statusLabels[$booking->status] ?? [$booking->status, 'bg-gray-100 text-gray-700'];
                                        [$payText, $payClass] = $paymentLabels[$booking->payment_status] ?? [$booking->payment_status, 'bg-gray-100 text-gray-700'];
                                    @endphp
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-mono font-medium text-gray-900">
                                            {{ $booking->booking_code }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <div class="font-medium text-gray-900">{{ $booking->court->venue->name }}</div>
                                            <div class="text-gray-500 text-xs">{{ $booking->court->name }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            <div>{{ $booking->booking_date->format('d M Y') }}</div>
                                            <div class="text-xs text-gray-500">
                                                {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration }} jam)
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $statusClass }}">
                                                {{ $statusText }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $payClass }}">
                                                {{ $payText }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <a href="{{ route('bookings.show', $booking) }}"
                                               class="text-indigo-600 hover:underline font-medium">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4">{{ $bookings->links() }}</div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
