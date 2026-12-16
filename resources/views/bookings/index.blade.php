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

<div class="mb-5 no-print">
    <a href="{{ route('bookings.index') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/90 border border-emerald-900/15 text-sm text-emerald-900 font-semibold shadow-sm hover:bg-emerald-50 transition">
        &larr; Kembali ke Pesanan Saya
    </a>
</div>

<div class="grid lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-[1.75rem] bg-gradient-to-br from-white via-emerald-50/45 to-teal-50/45 p-6 border border-emerald-200/80 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <span class="font-mono text-xs font-extrabold px-3 py-1 rounded-full bg-emerald-950 text-amber-300">
                    {{ $booking->booking_code }}
                </span>
                <span class="text-xs font-bold px-3 py-1 rounded-full {{ $isVerified ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">
                    {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                </span>
            </div>

            <h1 class="text-2xl font-extrabold text-slate-900 mb-1">{{ $booking->package->title }}</h1>
            <p class="text-sm text-slate-600 mb-5">
                {{ $booking->package->location }} &bull; {{ $booking->package->trip_type }} &bull; {{ $booking->package->duration }}
            </p>

            <div class="grid sm:grid-cols-2 gap-4 text-sm bg-white/90 p-4 rounded-2xl border border-emerald-200/70">
                <div>
                    <span class="text-xs text-slate-400 block">Tanggal Berangkat</span>
                    <strong class="text-slate-800">{{ $booking->departure_date->format('d M Y') }}</strong>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Jumlah Peserta</span>
                    <strong class="text-slate-800">{{ $booking->participants_count }} Orang</strong>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Ketua Rombongan</span>
                    <strong class="text-slate-800">{{ $booking->leader_name }}</strong>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">No. Identitas</span>
                    <strong class="text-slate-800">{{ $booking->identity_number }}</strong>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Metode Pembayaran</span>
                    <strong class="text-emerald-900">{{ $method ?: '-' }}</strong>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Total Pembayaran</span>
                    <strong class="text-emerald-800 text-base">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                </div>
            </div>

            @if(!empty($booking->addons))
                @php
                    $addons = is_array($booking->addons) ? $booking->addons : json_decode($booking->addons, true);
                @endphp
                @if(!empty($addons))
                    <div class="mt-4">
                        <span class="text-xs font-semibold uppercase text-slate-500 block mb-1.5">Fasilitas Tambahan</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($addons as $addon)
                                <span class="px-3 py-1 rounded-full bg-teal-50 border border-teal-200 text-teal-900 text-xs font-semibold">
                                    {{ $addon }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

            @if($booking->notes)
                <div class="mt-4 p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200/70 text-xs text-slate-700">
                    <strong class="text-amber-950">Catatan:</strong> {{ $booking->notes }}
                </div>
            @endif
        </div>

        <div class="rounded-[1.75rem] bg-gradient-to-br from-white via-amber-50/30 to-orange-50/25 p-6 border border-amber-200/80 shadow-sm no-print">
            <h2 class="font-bold text-lg text-slate-900 mb-2">Unggah Bukti Pembayaran</h2>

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

            <form method="POST" action="{{ route('bookings.payment', $booking) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Nama Pengirim</label>
                    <input type="text" name="sender_name" value="{{ old('sender_name', $booking->sender_name ?? $booking->leader_name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">File Bukti Pembayaran (JPG / PNG / PDF)</label>
                    <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required
                           class="w-full px-3.5 py-2 rounded-2xl bg-white border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                @if($booking->payment_proof)
                    <div class="text-xs text-emerald-800 bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 rounded-2xl">
                        Bukti pembayaran sudah terunggah:
                        <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="font-bold underline">
                            Lihat Bukti Bayar
                        </a>
                    </div>
                @endif

                <button type="submit"
                        class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-sm font-semibold hover:from-emerald-700 hover:to-teal-700 shadow-sm transition">
                    Kirim Bukti Pembayaran
                </button>
            </form>
        </div>
    </div>

    <div class="rounded-[1.75rem] bg-gradient-to-b from-emerald-50/80 via-white to-teal-50/50 p-6 border border-emerald-200/90 shadow-md h-fit">
        <h2 class="font-bold text-xl text-slate-900 mb-1">E-Tiket Gotrip</h2>
        <p class="text-xs text-slate-500 mb-4">Kode Booking: <strong class="font-mono text-slate-800">{{ $booking->booking_code }}</strong></p>

        @if($isVerified)
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-950 mb-4 space-y-1">
                <p class="font-bold text-emerald-800">Pembayaran Terverifikasi</p>
                <p class="text-xs text-emerald-900">E-tiket resmi Gotrip aktif untuk {{ $booking->participants_count }} peserta pada keberangkatan {{ $booking->departure_date->format('d M Y') }}.</p>
            </div>
            <button type="button" onclick="window.print()"
                    class="w-full py-3 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-400 text-slate-950 font-bold text-sm hover:from-amber-300 hover:to-orange-300 shadow-sm transition no-print">
                Cetak E-Tiket
            </button>
        @else
            <div class="p-4 rounded-2xl bg-amber-50/90 border border-amber-200 text-xs text-amber-950 leading-relaxed">
                E-tiket Gotrip akan tersedia untuk dicetak setelah pembayaran diverifikasi oleh admin.
            </div>
        @endif
    </div>
</div>
@endsection