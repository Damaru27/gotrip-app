@extends('layouts.app')

@section('content')
@php
    $isPrivate = $package->trip_type === 'Private Trip';
@endphp

<div class="mb-5">
    <a href="{{ route('trips.index') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/90 border border-emerald-900/15 text-sm text-emerald-900 font-semibold shadow-sm hover:bg-emerald-50 transition">
        &larr; Kembali ke Paket Wisata Gotrip
    </a>
</div>

<div class="grid lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        <div class="relative rounded-[2rem] overflow-hidden border {{ $isPrivate ? 'border-amber-300/70' : 'border-emerald-900/15' }} shadow-lg shadow-emerald-950/10">
            <img src="{{ $package->image_url ?: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80' }}"
                 alt="{{ $package->title }}"
                 onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80';"
                 class="w-full h-80 object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>

            <div class="absolute bottom-5 left-6 right-6 text-white">
                <div class="flex flex-wrap items-center gap-2 mb-2.5">
                    <span class="px-3 py-1 rounded-full text-xs font-bold shadow-sm {{ $isPrivate ? 'bg-amber-400 text-slate-950' : 'bg-emerald-500 text-white' }}">
                        {{ $package->trip_type }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-xs font-semibold">
                        {{ $package->duration }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-cyan-500/25 backdrop-blur-sm border border-cyan-200/30 text-cyan-100 text-xs font-semibold">
                        Kuota {{ $package->quota }} Pax
                    </span>
                </div>

                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">{{ $package->title }}</h1>
                <p class="text-xs md:text-sm text-emerald-100 mt-1">{{ $package->location }}</p>
            </div>
        </div>

        <div class="rounded-[1.75rem] bg-gradient-to-br from-white via-emerald-50/45 to-teal-50/45 p-6 border border-emerald-200/80 shadow-sm">
            <p class="text-slate-700 leading-relaxed mb-6">{{ $package->description }}</p>

            <h2 class="font-bold text-lg text-emerald-950 mb-3">Itinerary Perjalanan</h2>
            <div class="p-4 rounded-2xl bg-white/95 border border-emerald-200/70 text-sm text-slate-700 whitespace-pre-line leading-relaxed">
                {{ $package->itinerary }}
            </div>
        </div>

        <div class="rounded-[1.75rem] bg-gradient-to-br from-white via-amber-50/25 to-orange-50/20 p-6 border border-amber-200/70 shadow-sm">
            <h2 class="font-bold text-lg text-slate-900 mb-4">Ulasan Peserta ({{ $package->reviews->count() }})</h2>
            @forelse($package->reviews as $rev)
                <div class="border-b border-amber-200/50 pb-3 mb-3 last:border-0 last:pb-0 last:mb-0">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-semibold text-slate-800">{{ $rev->user->name }}</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">
                            {{ str_repeat('★', $rev->rating) }} ({{ $rev->rating }}/5)
                        </span>
                    </div>
                    <p class="text-sm text-slate-600 mt-1.5">{{ $rev->comment }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-400">Belum ada ulasan untuk paket ini.</p>
            @endforelse
        </div>
    </div>

    <div class="rounded-[1.75rem] {{ $isPrivate ? 'bg-gradient-to-b from-amber-50/80 via-white to-orange-50/50 border-amber-200/90' : 'bg-gradient-to-b from-emerald-50/80 via-white to-teal-50/50 border-emerald-200/90' }} p-6 border shadow-md h-fit sticky top-24">
        <h2 class="font-bold text-xl text-slate-900 mb-1">Form Pemesanan Gotrip</h2>
        <p class="text-xs text-slate-500 mb-5">
            Harga dasar: <strong class="{{ $isPrivate ? 'text-amber-900' : 'text-emerald-800' }}">Rp {{ number_format($package->price, 0, ',', '.') }}</strong> / peserta
        </p>

        @auth
            <form method="POST" action="{{ route('bookings.store', $package) }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Tanggal Berangkat</label>
                    <input type="date" name="departure_date" min="{{ date('Y-m-d') }}" value="{{ old('departure_date') }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Jumlah Peserta (Maks {{ $package->quota }})</label>
                    <input type="number" name="participants_count" id="paxInput" min="1" max="{{ $package->quota }}"
                           value="{{ old('participants_count', 1) }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Nama Ketua Rombongan</label>
                    <input type="text" name="leader_name" value="{{ old('leader_name', auth()->user()->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">No. Identitas (KTP / SIM / Paspor)</label>
                    <input type="text" name="identity_number" value="{{ old('identity_number') }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Fasilitas Tambahan (Opsional)</label>
                    <div class="space-y-2 text-sm">
                        <label class="flex items-center justify-between p-2.5 rounded-2xl bg-white/95 border border-emerald-200/80 hover:border-emerald-400 cursor-pointer transition">
                            <span class="flex items-center gap-2">
                                <input type="checkbox" name="addons[]" value="Sewa Perlengkapan Camping" data-price="75000" class="addon-check rounded text-emerald-600">
                                Sewa Perlengkapan Camping
                            </span>
                            <span class="text-xs text-emerald-800 font-semibold">+75rb/pax</span>
                        </label>

                        <label class="flex items-center justify-between p-2.5 rounded-2xl bg-white/95 border border-emerald-200/80 hover:border-emerald-400 cursor-pointer transition">
                            <span class="flex items-center gap-2">
                                <input type="checkbox" name="addons[]" value="Asuransi Perjalanan" data-price="25000" class="addon-check rounded text-emerald-600">
                                Asuransi Perjalanan
                            </span>
                            <span class="text-xs text-emerald-800 font-semibold">+25rb/pax</span>
                        </label>

                        <label class="flex items-center justify-between p-2.5 rounded-2xl bg-white/95 border border-emerald-200/80 hover:border-emerald-400 cursor-pointer transition">
                            <span class="flex items-center gap-2">
                                <input type="checkbox" name="addons[]" value="Antar Jemput Bandara/Kota" data-price="100000" class="addon-check rounded text-emerald-600">
                                Antar Jemput Bandara/Kota
                            </span>
                            <span class="text-xs text-emerald-800 font-semibold">+100rb/pax</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Metode Pembayaran</label>
                    <select name="payment_method" id="paymentMethodSelect"
                            class="w-full px-3.5 py-2.5 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="Transfer Bank (BCA / BRI / Mandiri)">Transfer Bank (BCA / BRI / Mandiri)</option>
                        <option value="E-Wallet (DANA / OVO / GoPay)">E-Wallet (DANA / OVO / GoPay)</option>
                    </select>

                    <div id="paymentInfoBox" class="mt-2.5 p-3 rounded-2xl bg-emerald-50/90 border border-emerald-200/80 text-xs text-slate-700 leading-relaxed">
                        Silakan transfer sesuai total estimasi ke rekening resmi Gotrip setelah pesanan dibuat.
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Catatan</label>
                    <textarea name="notes" rows="2" placeholder="Catatan tambahan..."
                              class="w-full px-3.5 py-2.5 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">{{ old('notes') }}</textarea>
                </div>

                <div class="p-4 rounded-2xl {{ $isPrivate ? 'bg-gradient-to-r from-amber-100 to-orange-100 border-amber-300' : 'bg-gradient-to-r from-emerald-100 to-teal-100 border-emerald-300' }} border flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-900">Total Estimasi</span>
                    <span class="text-lg font-extrabold {{ $isPrivate ? 'text-amber-900' : 'text-emerald-800' }}" id="totalDisplay">
                        Rp {{ number_format($package->price, 0, ',', '.') }}
                    </span>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-2xl font-semibold shadow-sm transition {{ $isPrivate ? 'bg-gradient-to-r from-amber-500 to-orange-500 text-slate-950 hover:from-amber-400 hover:to-orange-400' : 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white hover:from-emerald-700 hover:to-teal-700' }}">
                    Buat Pesanan
                </button>
            </form>

            <script>
                const basePrice = {{ (int) $package->price }};
                const paxInput = document.getElementById('paxInput');
                const addonChecks = document.querySelectorAll('.addon-check');
                const totalDisplay = document.getElementById('totalDisplay');
                const paymentMethodSelect = document.getElementById('paymentMethodSelect');
                const paymentInfoBox = document.getElementById('paymentInfoBox');

                function recalculate() {
                    let addonsPerPax = 0;
                    addonChecks.forEach((checkbox) => {
                        if (checkbox.checked) {
                            addonsPerPax += parseInt(checkbox.dataset.price || 0, 10);
                        }
                    });
                    const pax = Math.max(1, parseInt(paxInput.value || 1, 10));
                    const total = (basePrice + addonsPerPax) * pax;
                    totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
                }

                function updatePaymentInfo() {
                    if (!paymentMethodSelect || !paymentInfoBox) return;

                    if (paymentMethodSelect.value === 'E-Wallet (DANA / OVO / GoPay)') {
                        paymentInfoBox.innerHTML = 'Nomor E-Wallet Gotrip (DANA / OVO / GoPay): <strong class="text-emerald-900 select-all">082188608079</strong>';
                    } else {
                        paymentInfoBox.innerHTML = 'Silakan transfer sesuai total estimasi ke rekening resmi Gotrip setelah pesanan dibuat.';
                    }
                }

                paxInput.addEventListener('input', recalculate);
                addonChecks.forEach((checkbox) => checkbox.addEventListener('change', recalculate));
                if (paymentMethodSelect) {
                    paymentMethodSelect.addEventListener('change', updatePaymentInfo);
                }

                recalculate();
                updatePaymentInfo();
            </script>
        @else
            <div class="p-4 rounded-2xl bg-white border border-emerald-200 text-sm text-slate-600 mb-4">
                Silakan masuk terlebih dahulu ke Gotrip untuk melakukan pemesanan.
            </div>
            <a href="{{ route('login') }}"
               class="block text-center w-full py-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold hover:from-emerald-700 hover:to-teal-700 transition">
                Masuk untuk Memesan
            </a>
        @endauth
    </div>
</div>
@endsection