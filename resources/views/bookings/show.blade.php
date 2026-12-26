<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center gap-2 text-sm">
            <a href="{{ route('bookings.index') }}" class="text-indigo-600 hover:underline">← Booking Saya</a>
            <span class="text-gray-400">/</span>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight font-mono">
                {{ $booking->booking_code }}
            </h2>
        </div>
    </x-slot>

    @php
        $statusLabels = [
            'pending' => ['Menunggu Pembayaran', 'bg-yellow-100 text-yellow-800'],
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
        $optionLabels = [
            'full_online' => 'Bayar Online Penuh',
            'onsite' => 'Bayar di Lokasi',
            'dp' => 'DP',
        ];
        [$statusText, $statusClass] = $statusLabels[$booking->status] ?? [$booking->status, 'bg-gray-100 text-gray-700'];
        [$payText, $payClass] = $paymentLabels[$booking->payment_status] ?? [$booking->payment_status, 'bg-gray-100 text-gray-700'];

        $scheduledStart = \Carbon\Carbon::parse($booking->booking_date->toDateString() . ' ' . $booking->start_time);
        $canCancel = ($booking->status === 'pending' || ($booking->status === 'confirmed' && $booking->payment_status === 'unpaid'))
            && $scheduledStart->gt(now());
    @endphp

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg text-sm">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Detail Booking --}}
            <div class="bg-white rounded-lg shadow p-6 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4">
                    <div>
                        <p class="text-xs text-gray-500">Kode Booking</p>
                        <h3 class="text-lg font-bold font-mono text-gray-900">{{ $booking->booking_code }}</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                            {{ $statusText }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $payClass }}">
                            {{ $payText }}
                        </span>
                    </div>
                </div>

                @if ($booking->status === 'pending' && $booking->expired_at)
                    <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-md text-sm text-yellow-800">
                        Batas waktu pembayaran hingga
                        <span class="font-semibold">{{ $booking->expired_at->format('d M Y H:i') }}</span>.
                        Booking otomatis dibatalkan jika melewati batas waktu.
                    </div>
                @endif

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Venue</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">{{ $booking->court->venue->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Lapangan</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">
                            {{ $booking->court->name }}
                            <span class="text-xs text-gray-500 capitalize">({{ $booking->court->sport_type }})</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Tanggal Main</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">{{ $booking->booking_date->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Jam & Durasi</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">
                            {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}
                            ({{ $booking->duration }} jam)
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Opsi Pembayaran</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">
                            {{ $optionLabels[$booking->payment_option] ?? $booking->payment_option }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Harga per Jam (Snapshot)</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">
                            Rp {{ number_format($booking->price_per_hour, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Total Harga</dt>
                        <dd class="font-bold text-indigo-600 mt-0.5">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Sisa Tagihan</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">
                            Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}
                        </dd>
                    </div>
                    @if ($booking->notes)
                        <div class="sm:col-span-2">
                            <dt class="text-gray-500">Catatan</dt>
                            <dd class="text-gray-800 mt-0.5">{{ $booking->notes }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($canCancel)
                    <div class="border-t border-gray-100 pt-5">
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                              onsubmit="return confirm('Yakin ingin membatalkan booking ini?')"
                              class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                            @csrf
                            @method('PATCH')
                            <input
                                type="text"
                                name="note"
                                placeholder="Alasan pembatalan (opsional)"
                                maxlength="500"
                                class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 text-sm"
                            >
                            <button type="submit"
                                    class="px-4 py-2 bg-red-600 text-white rounded-md text-sm font-medium hover:bg-red-700 transition">
                                Batalkan Booking
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Riwayat Status --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Riwayat Status</h3>

                @if ($booking->statusHistories->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada riwayat perubahan status.</p>
                @else
                    <ul class="divide-y divide-gray-100">
                        @foreach ($booking->statusHistories->sortBy('id') as $history)
                            @php
                                [$hText, $hClass] = $statusLabels[$history->status] ?? [$history->status, 'bg-gray-100 text-gray-700'];
                            @endphp
                            <li class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-sm">
                                <div class="flex items-center gap-3">
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $hClass }}">
                                        {{ $hText }}
                                    </span>
                                    <span class="text-gray-700">{{ $history->note ?? '-' }}</span>
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $history->changedBy?->name ?? 'Sistem' }} • {{ $history->created_at?->format('d M Y H:i') }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
