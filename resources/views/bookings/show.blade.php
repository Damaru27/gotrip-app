@extends('layouts.app')

@section('content')
@php
    $method = $booking->payment_method ?? '';
    $isEwallet = str_contains(strtolower($method), 'e-wallet')
        || str_contains(strtolower($method), 'dana')
        || str_contains(strtolower($method), 'ovo')
        || str_contains(strtolower($method), 'gopay');
    $isVerified = in_array($booking->status, ['confirmed', 'completed']);
@endphp

<div class="max-w-3xl mx-auto space-y-6">
    <div class="no-print">
        <a href="{{ route('bookings.index') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/90 border border-emerald-900/15 text-sm text-emerald-900 font-semibold shadow-sm hover:bg-emerald-50 transition">
            &larr; Kembali ke Pesanan Saya
        </a>
    </div>

    <div class="rounded-[2rem] bg-gradient-to-br from-white via-emerald-50/45 to-teal-50/45 p-8 border border-emerald-200/80 shadow-md">
        <div class="flex flex-col sm:flex-row justify-between items-start gap-4 border-b border-emerald-200/70 pb-5 mb-5">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-emerald-900 text-xs uppercase tracking-wider font-bold">
                    Gotrip &bull; Ringkasan & E-Tiket
                </span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-2">{{ $booking->package->title }}</h1>
                <p class="text-sm text-slate-600">{{ $booking->package->location }} &bull; {{ $booking->package->duration }}</p>
            </div>

            <div class="sm:text-right">
                <span class="block text-xs text-slate-400">Kode Booking</span>
                <span class="font-mono text-xl font-extrabold text-slate-900">{{ $booking->booking_code }}</span>
                <div>
                    <span class="inline-block mt-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $isVerified ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">
                        {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 text-sm mb-6 bg-white/85 p-5 rounded-2xl border border-emerald-200/70">
            <div>
                <span class="text-slate-400 text-xs block">Ketua Rombongan</span>
                <strong class="text-slate-800">{{ $booking->leader_name }}</strong>
                <span class="text-slate-500">({{ $booking->identity_number }})</span>
            </div>
            <div>
                <span class="text-slate-400 text-xs block">Tanggal Berangkat</span>
                <strong class="text-slate-800">{{ $booking->departure_date->format('d M Y') }}</strong>
            </div>
            <div>
                <span class="text-slate-400 text-xs block">Jumlah Peserta</span>
                <strong class="text-slate-800">{{ $booking->participants_count }} Orang</strong>
            </div>
            <div>
                <span class="text-slate-400 text-xs block">Metode Pembayaran</span>
                <strong class="text-emerald-900">{{ $method }}</strong>
            </div>
            <div class="sm:col-span-2">
                <span class="text-slate-400 text-xs block">Fasilitas Tambahan</span>
                <strong class="text-slate-800">{{ !empty($booking->addons) ? implode(', ', $booking->addons) : 'Tidak ada' }}</strong>
            </div>
            @if($booking->notes)
                <div class="sm:col-span-2">
                    <span class="text-slate-400 text-xs block">Catatan</span>
                    <p class="text-slate-700">{{ $booking->notes }}</p>
                </div>
            @endif
        </div>

        <div class="p-4 rounded-2xl bg-gradient-to-r from-emerald-100 to-teal-100 border border-emerald-300 flex items-center justify-between">
            <span class="font-bold text-emerald-950">Total Pembayaran</span>
            <span class="text-2xl font-extrabold text-emerald-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
        </div>

        @if($isVerified)
            <div class="mt-6 flex justify-end no-print">
                <button type="button" onclick="window.print()"
                        class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-400 text-slate-950 text-sm font-bold hover:from-amber-300 hover:to-orange-300 shadow-sm transition">
                    Cetak / Simpan E-Tiket
                </button>
            </div>
        @endif
    </div>

    @if(in_array($booking->status, ['pending_payment', 'waiting_verification']))
        <div class="rounded-[1.75rem] bg-gradient-to-br from-white via-amber-50/35 to-orange-50/25 p-6 border border-amber-200/80 shadow-sm no-print">
            <h2 class="font-bold text-lg text-slate-900 mb-1.5">Unggah Bukti Pembayaran</h2>

            @if($isEwallet)
                <p class="text-sm text-slate-600 mb-4 leading-relaxed">
                    Kirim pembayaran sebesar <strong class="text-emerald-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                    ke nomor E-Wallet (DANA / OVO / GoPay) <strong class="text-emerald-950 select-all">082188608079</strong>
                    a.n. <strong class="text-emerald-950">Gotrip</strong> lalu unggah bukti bayar.
                </p>
            @else
                <p class="text-sm text-slate-600 mb-4 leading-relaxed">
                    Transfer sebesar <strong class="text-emerald-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                    ke rekening <strong class="text-emerald-950">BCA 1234567890</strong>
                    a.n. <strong class="text-emerald-950">Gotrip</strong> lalu unggah bukti bayar.
                </p>
            @endif

            <form method="POST" action="{{ route('bookings.pay', $booking) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Nama Pengirim</label>
                    <input type="text" name="sender_name" value="{{ old('sender_name', $booking->sender_name) }}" required
                           class="w-full px-4 py-2.5 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">File Bukti Pembayaran (JPG/PNG/WEBP, maks 2MB)</label>
                    <input type="file" name="payment_proof" accept="image/*" required
                           class="w-full px-3.5 py-2 rounded-2xl bg-white border border-slate-300 text-sm">
                </div>

                @if($booking->payment_proof)
                    <div>
                        <span class="text-xs text-slate-500 block mb-1">Bukti Terunggah:</span>
                        <img src="{{ asset('storage/' . $booking->payment_proof) }}" alt="Bukti Bayar" class="h-40 rounded-2xl border border-emerald-200 object-cover">
                    </div>
                @endif

                <button type="submit" class="px-6 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-sm font-semibold hover:from-emerald-700 hover:to-teal-700 shadow-sm transition">
                    Kirim Bukti Pembayaran
                </button>
            </form>
        </div>
    @endif

    @if($isVerified)
        <div class="rounded-[1.75rem] bg-gradient-to-br from-white via-emerald-50/30 to-teal-50/25 p-6 border border-emerald-200/80 shadow-sm no-print">
            <h2 class="font-bold text-lg text-slate-900 mb-3">Ulasan Perjalanan</h2>
            <form method="POST" action="{{ route('bookings.review', $booking) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Rating</label>
                    <select name="rating" class="px-4 py-2 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ (int) old('rating', $booking->review->rating ?? 5) === $i ? 'selected' : '' }}>
                                {{ $i }} Bintang
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Komentar</label>
                    <textarea name="comment" rows="3" required
                              class="w-full px-4 py-2.5 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">{{ old('comment', $booking->review->comment ?? '') }}</textarea>
                </div>

                <button type="submit" class="px-6 py-2.5 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 text-slate-950 text-sm font-bold hover:from-amber-400 hover:to-orange-400 shadow-sm transition">
                    Simpan Ulasan
                </button>
            </form>
        </div>
    @endif
</div>
@endsection