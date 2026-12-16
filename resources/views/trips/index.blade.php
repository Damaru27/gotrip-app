@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-900 via-teal-800 to-sky-900 text-white p-8 md:p-12 mb-10 shadow-lg shadow-emerald-950/15">
    <div class="pointer-events-none absolute -right-16 -top-16 w-64 h-64 rounded-full bg-amber-300/20 blur-2xl"></div>
    <div class="pointer-events-none absolute -left-16 -bottom-20 w-72 h-72 rounded-full bg-emerald-300/20 blur-2xl"></div>

    <div class="relative z-10">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-300/20 border border-amber-200/35 text-amber-100 text-xs font-semibold mb-3">
            Gotrip &bull; Open Trip & Private Trip
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold mb-3 tracking-tight">
            Eksplorasi Destinasi & Paket Pariwisata
        </h1>
        <p class="text-emerald-100/90 max-w-2xl mb-6 text-sm md:text-base leading-relaxed">
            Pilih paket perjalanan bersama Gotrip, atur jadwal & fasilitas tambahan, hitung estimasi biaya otomatis, dan cetak e-tiket setelah terverifikasi.
        </p>

        <form method="GET" action="{{ route('trips.index') }}" class="flex flex-col md:flex-row gap-3 max-w-2xl">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama paket atau lokasi..."
                   class="flex-1 px-4 py-3 rounded-2xl bg-white/95 text-slate-800 text-sm outline-none focus:ring-2 focus:ring-amber-300 shadow-sm">
            <select name="type" class="px-4 py-3 rounded-2xl bg-white/95 text-slate-800 text-sm outline-none focus:ring-2 focus:ring-amber-300 shadow-sm">
                <option value="">Semua Tipe Trip</option>
                <option value="Open Trip" {{ request('type') === 'Open Trip' ? 'selected' : '' }}>Open Trip</option>
                <option value="Private Trip" {{ request('type') === 'Private Trip' ? 'selected' : '' }}>Private Trip</option>
            </select>
            <button type="submit" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-400 text-slate-950 font-bold text-sm hover:from-amber-300 hover:to-orange-300 shadow-sm transition">
                Cari Paket
            </button>
        </form>
    </div>
</div>

<div class="grid md:grid-cols-3 gap-6">
    @forelse($packages as $pkg)
        @php
            $isPrivate = $pkg->trip_type === 'Private Trip';
        @endphp
        <div class="group rounded-[1.75rem] border {{ $isPrivate ? 'bg-gradient-to-b from-amber-50/75 via-white to-orange-50/45 border-amber-200/80' : 'bg-gradient-to-b from-emerald-50/65 via-white to-teal-50/45 border-emerald-200/80' }} overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col">
            <div class="relative overflow-hidden">
                <img src="{{ $pkg->image_url ?: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80' }}"
                     alt="{{ $pkg->title }}"
                     onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80';"
                     class="h-52 w-full object-cover group-hover:scale-105 transition duration-500">
                <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold shadow-sm {{ $isPrivate ? 'bg-amber-400 text-slate-950' : 'bg-emerald-600 text-white' }}">
                    {{ $pkg->trip_type }}
                </span>
                <span class="absolute bottom-3 right-3 px-3 py-1 rounded-full text-xs font-semibold bg-slate-900/75 text-white backdrop-blur-sm">
                    {{ $pkg->duration }}
                </span>
            </div>

            <div class="p-5 flex-1 flex flex-col">
                <p class="text-xs font-semibold {{ $isPrivate ? 'text-amber-800' : 'text-teal-800' }} mb-1">
                    {{ $pkg->location }} &bull; Kuota {{ $pkg->quota }} orang
                </p>
                <h2 class="font-bold text-lg text-slate-900 mb-2 leading-snug">{{ $pkg->title }}</h2>
                <p class="text-sm text-slate-600 line-clamp-2 mb-4 flex-1">{{ $pkg->description }}</p>

                <div class="pt-4 border-t {{ $isPrivate ? 'border-amber-200/70' : 'border-emerald-200/70' }} flex items-center justify-between gap-2">
                    <div>
                        <span class="text-[11px] uppercase tracking-wide text-slate-500 block">Harga / orang</span>
                        <span class="font-extrabold {{ $isPrivate ? 'text-amber-900' : 'text-emerald-800' }} text-lg">
                            Rp {{ number_format($pkg->price, 0, ',', '.') }}
                        </span>
                    </div>
                    <a href="{{ route('trips.show', $pkg) }}"
                       class="px-4 py-2.5 rounded-2xl text-sm font-semibold shadow-sm transition {{ $isPrivate ? 'bg-gradient-to-r from-amber-500 to-orange-500 text-slate-950 hover:from-amber-400 hover:to-orange-400' : 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white hover:from-emerald-700 hover:to-teal-700' }}">
                        Detail & Pesan
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="md:col-span-3 bg-white/90 p-10 rounded-[1.75rem] border border-emerald-200 text-center text-slate-500">
            Paket wisata tidak ditemukan di Gotrip.
        </div>
    @endforelse
</div>
@endsection