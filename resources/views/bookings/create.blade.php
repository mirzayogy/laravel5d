<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center gap-2 text-sm">
            <a href="{{ route('venues.index') }}" class="text-indigo-600 hover:underline">Daftar Venue</a>
            <span class="text-gray-400">/</span>
            <a href="{{ route('venues.show', $court->venue) }}" class="text-indigo-600 hover:underline">{{ $court->venue->name }}</a>
            <span class="text-gray-400">/</span>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Booking {{ $court->name }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Info Lapangan --}}
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $court->name }}</h3>
                            <span class="text-xs px-2 py-0.5 rounded bg-indigo-100 text-indigo-700 capitalize">
                                {{ $court->sport_type }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">{{ $court->venue->name }} — {{ $court->venue->address }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            Jam operasional: {{ substr($court->venue->opening_time, 0, 5) }} – {{ substr($court->venue->closing_time, 0, 5) }}
                        </p>
                    </div>
                    <div class="sm:text-right">
                        <p class="text-xs text-gray-500">Harga Sewa</p>
                        <p class="text-lg font-bold text-indigo-600">
                            Rp {{ number_format($court->price_per_hour, 0, ',', '.') }} / jam
                        </p>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Pemilih Tanggal & Slot Alpine.js --}}
            <div
                class="bg-white rounded-lg shadow p-6 space-y-6"
                x-data="{
                    date: @js(old('booking_date', $date)),
                    slots: @js($slots),
                    selectedStartIdx: null,
                    selectedEndIdx: null,
                    loading: false,
                    fetchError: '',
                    pricePerHour: {{ (float) $court->price_per_hour }},
                    paymentOption: @js(old('payment_option', $court->venue->allow_full_online ? 'full_online' : ($court->venue->allow_onsite ? 'onsite' : ''))),

                    async fetchSlots() {
                        this.loading = true;
                        this.fetchError = '';
                        this.selectedStartIdx = null;
                        this.selectedEndIdx = null;

                        try {
                            const url = @js(route('courts.availability', $court)) + '?date=' + encodeURIComponent(this.date);
                            const response = await fetch(url, {
                                headers: { 'Accept': 'application/json' }
                            });

                            if (!response.ok) {
                                throw new Error('Gagal memuat jadwal.');
                            }

                            const data = await response.json();
                            this.slots = data.slots ?? [];
                        } catch (e) {
                            this.fetchError = 'Tidak dapat memuat ketersediaan jadwal. Silakan coba lagi.';
                            this.slots = [];
                        } finally {
                            this.loading = false;
                        }
                    },

                    selectSlot(idx) {
                        const slot = this.slots[idx];
                        if (!slot || !slot.available) return;

                        if (this.selectedStartIdx === null) {
                            this.selectedStartIdx = idx;
                            this.selectedEndIdx = idx;
                            return;
                        }

                        if (idx >= this.selectedStartIdx && idx <= this.selectedEndIdx) {
                            if (this.selectedStartIdx === this.selectedEndIdx) {
                                this.selectedStartIdx = null;
                                this.selectedEndIdx = null;
                            } else {
                                this.selectedStartIdx = idx;
                                this.selectedEndIdx = idx;
                            }
                            return;
                        }

                        const minIdx = Math.min(this.selectedStartIdx, idx);
                        const maxIdx = Math.max(this.selectedEndIdx, idx);
                        const allContiguousAvailable = this.slots
                            .slice(minIdx, maxIdx + 1)
                            .every((s) => s.available);

                        if (allContiguousAvailable) {
                            this.selectedStartIdx = minIdx;
                            this.selectedEndIdx = maxIdx;
                        } else {
                            this.selectedStartIdx = idx;
                            this.selectedEndIdx = idx;
                        }
                    },

                    isSelected(idx) {
                        return this.selectedStartIdx !== null
                            && idx >= this.selectedStartIdx
                            && idx <= this.selectedEndIdx;
                    },

                    get startTime() {
                        return this.selectedStartIdx !== null && this.slots[this.selectedStartIdx]
                            ? this.slots[this.selectedStartIdx].start_time
                            : '';
                    },

                    get endTime() {
                        return this.selectedEndIdx !== null && this.slots[this.selectedEndIdx]
                            ? this.slots[this.selectedEndIdx].end_time
                            : '';
                    },

                    get duration() {
                        return this.selectedStartIdx !== null
                            ? (this.selectedEndIdx - this.selectedStartIdx + 1)
                            : 0;
                    },

                    get totalPrice() {
                        return this.duration * this.pricePerHour;
                    },

                    formatRupiah(amount) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
                    }
                }"
            >
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <label for="booking_date_picker" class="block text-sm font-medium text-gray-700 mb-1">
                            Pilih Tanggal Main
                        </label>
                        <input
                            id="booking_date_picker"
                            type="date"
                            min="{{ now()->toDateString() }}"
                            x-model="date"
                            @change="fetchSlots()"
                            class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                        >
                    </div>
                    <p class="text-xs text-gray-500">
                        Klik beberapa slot berurutan untuk booking lebih dari 1 jam.
                    </p>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Jadwal Tersedia</h4>

                    <template x-if="loading">
                        <p class="text-sm text-gray-500">Memuat slot...</p>
                    </template>

                    <template x-if="fetchError">
                        <p class="text-sm text-red-600" x-text="fetchError"></p>
                    </template>

                    <template x-if="!loading && !fetchError && slots.length === 0">
                        <p class="text-sm text-gray-500">Tidak ada slot operasional pada tanggal ini.</p>
                    </template>

                    <div x-show="!loading && slots.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                        <template x-for="(slot, idx) in slots" :key="slot.start_time">
                            <button
                                type="button"
                                :disabled="!slot.available"
                                @click="selectSlot(idx)"
                                :class="{
                                    'bg-indigo-600 text-white border-indigo-600 ring-2 ring-indigo-300': isSelected(idx),
                                    'bg-white text-gray-800 border-gray-300 hover:border-indigo-500 hover:bg-indigo-50': slot.available && !isSelected(idx),
                                    'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed': !slot.available
                                }"
                                class="border rounded-lg px-3 py-2.5 text-sm font-medium text-center transition"
                            >
                                <div x-text="slot.start_time + ' – ' + slot.end_time"></div>
                                <div class="text-xs mt-0.5 font-normal" x-show="!slot.available"
                                     x-text="slot.reason === 'booked' ? 'Terpesan' : 'Lewat'"></div>
                                <div class="text-xs mt-0.5 font-normal" x-show="slot.available"
                                     :class="isSelected(idx) ? 'text-indigo-100' : 'text-green-600'"
                                     x-text="isSelected(idx) ? 'Dipilih' : 'Tersedia'"></div>
                            </button>
                        </template>
                    </div>
                </div>

                <form method="POST" action="{{ route('bookings.store') }}" class="border-t border-gray-200 pt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="court_id" value="{{ $court->id }}">
                    <input type="hidden" name="booking_date" :value="date">
                    <input type="hidden" name="start_time" :value="startTime">
                    <input type="hidden" name="duration" :value="duration">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Opsi Pembayaran</label>

                        @if (! $court->venue->allow_full_online && ! $court->venue->allow_onsite)
                            <p class="text-sm text-red-600">Venue ini belum mengaktifkan metode pembayaran untuk booking baru.</p>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @if ($court->venue->allow_full_online)
                                    <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer hover:border-indigo-400"
                                           :class="paymentOption === 'full_online' ? 'border-indigo-600 bg-indigo-50' : 'border-gray-200'">
                                        <input type="radio" name="payment_option" value="full_online" x-model="paymentOption" class="mt-1 text-indigo-600">
                                        <span class="text-sm">
                                            <span class="font-medium text-gray-900 block">Bayar Online Penuh</span>
                                            <span class="text-xs text-gray-500">Slot ditahan 15 menit hingga pembayaran selesai.</span>
                                        </span>
                                    </label>
                                @endif

                                @if ($court->venue->allow_onsite)
                                    <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer hover:border-indigo-400"
                                           :class="paymentOption === 'onsite' ? 'border-indigo-600 bg-indigo-50' : 'border-gray-200'">
                                        <input type="radio" name="payment_option" value="onsite" x-model="paymentOption" class="mt-1 text-indigo-600">
                                        <span class="text-sm">
                                            <span class="font-medium text-gray-900 block">Bayar di Lokasi</span>
                                            <span class="text-xs text-gray-500">Booking langsung dikonfirmasi, bayar saat tiba.</span>
                                        </span>
                                    </label>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                            Catatan (Opsional)
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            maxlength="1000"
                            placeholder="Contoh: Bawa bola sendiri"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                        >{{ old('notes') }}</textarea>
                    </div>

                    {{-- Ringkasan --}}
                    <div class="bg-gray-50 rounded-lg p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="text-sm text-gray-700 space-y-1">
                            <p>
                                <span class="text-gray-500">Jadwal dipilih:</span>
                                <span class="font-medium" x-text="duration > 0 ? (date + ' | ' + startTime + ' – ' + endTime + ' (' + duration + ' jam)') : 'Belum memilih slot'"></span>
                            </p>
                            <p>
                                <span class="text-gray-500">Estimasi Total:</span>
                                <span class="font-bold text-indigo-600" x-text="formatRupiah(totalPrice)"></span>
                            </p>
                        </div>

                        <button
                            type="submit"
                            :disabled="duration < 1 || !paymentOption"
                            :class="(duration < 1 || !paymentOption) ? 'bg-gray-300 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700'"
                            class="px-5 py-2.5 text-white rounded-md text-sm font-medium transition"
                        >
                            Buat Booking
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
