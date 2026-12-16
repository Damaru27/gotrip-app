@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Pesanan & E-Tiket Saya</h1>
            <p class="text-sm text-slate-600">Pantau status pembayaran dan cetak e-tiket perjalanan Anda.</p>
        </div>
        <a href="{{ route('trips.index') }}"
           class="px-4 py-2 rounded-full bg-white border border-emerald-900/15 text-sm font-semibold text-emerald-900 hover:bg-emerald-50 transition">
            + Pesan Paket Baru
        </a>
    </div>

    @forelse ($bookings as $booking)
        @php
            $isVerified = in_array($booking->status, ['confirmed', 'completed']);
            $departureDate = $booking->departure_date
                ? \Carbon\Carbon::parse($booking->departure_date)->format('d M Y')
                : '-';
        @endphp

        <div class="rounded-[1.75rem] bg-white p-6 border border-emerald-200/80 shadow-sm flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-extrabold px-3 py-1 rounded-full bg-emerald-950 text-amber-300">
                        {{ $booking->booking_code }}
                    </span>
                    <span class="text-xs font-bold px-3 py-1 rounded-full {{ $isVerified ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">
                        {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                    </span>
                </div>

                <h2 class="text-lg font-bold text-slate-900">
                    {{ $booking->package?->title ?? 'Paket Wisata' }}
                </h2>

                <p class="text-xs text-slate-600">
                    Keberangkatan: <strong>{{ $departureDate }}</strong>
                    &bull; <strong>{{ $booking->participants_count }}</strong> Peserta
                    &bull; Total: <strong class="text-emerald-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                </p>
            </div>

            <a href="{{ route('bookings.show', $booking) }}"
               class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-sm font-semibold hover:from-emerald-700 hover:to-teal-700 shadow-sm transition">
                Lihat Detail & E-Tiket
            </a>
        </div>
    @empty
        <div class="rounded-[1.75rem] bg-white p-8 border border-slate-200 text-center space-y-3">
            <p class="text-slate-600 text-sm">Belum ada pesanan perjalanan pada akun ini.</p>
            <a href="{{ route('trips.index') }}"
               class="inline-block px-5 py-2.5 rounded-2xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                Jelajahi Paket Wisata
            </a>
        </div>
    @endforelse
</div>
@endsection