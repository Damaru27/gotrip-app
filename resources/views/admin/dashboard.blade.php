@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Panel Admin</h1>

<div class="grid md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <span class="text-xs text-slate-400">Total Paket Wisata</span>
        <p class="text-2xl font-bold mt-1">{{ $packages->count() }} Paket</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <span class="text-xs text-slate-400">Total Pesanan</span>
        <p class="text-2xl font-bold mt-1">{{ $bookings->count() }} Transaksi</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <span class="text-xs text-slate-400">Pendapatan Terkonfirmasi</span>
        <p class="text-2xl font-bold text-emerald-700 mt-1">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white p-6 rounded-2xl border border-slate-200 mb-8 overflow-x-auto">
    <h2 class="font-bold text-lg mb-4">Verifikasi Pesanan & Pembayaran</h2>
    <table class="w-full text-sm text-left min-w-[720px]">
        <thead class="border-b border-slate-200 text-slate-500">
            <tr>
                <th class="py-2.5">Kode</th>
                <th>Peserta</th>
                <th>Paket</th>
                <th>Total</th>
                <th>Bukti</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($bookings as $b)
                <tr>
                    <td class="py-3 font-mono font-bold">{{ $b->booking_code }}</td>
                    <td>{{ $b->leader_name }} ({{ $b->participants_count }} pax)</td>
                    <td>{{ $b->package->title }}</td>
                    <td class="font-semibold">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                    <td>
                        @if($b->payment_proof)
                            <a href="{{ asset('storage/' . $b->payment_proof) }}" target="_blank" class="text-blue-600 underline">
                                Lihat ({{ $b->sender_name }})
                            </a>
                        @else
                            <span class="text-slate-400">Belum ada</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.booking.status', $b) }}" class="flex items-center gap-2">
                            @csrf
                            <select name="status" class="border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs">
                                @foreach(['pending_payment', 'waiting_verification', 'confirmed', 'completed', 'cancelled'] as $st)
                                    <option value="{{ $st }}" {{ $b->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                Simpan
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-6 text-center text-slate-400">Belum ada pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="bg-white p-6 rounded-2xl border border-slate-200">
    <h2 class="font-bold text-lg mb-4">Tambah Paket Wisata</h2>
    <form method="POST" action="{{ route('admin.package.store') }}" class="grid md:grid-cols-2 gap-4 text-sm">
        @csrf
        <input type="text" name="title" placeholder="Judul Paket Wisata" required class="px-4 py-2.5 rounded-xl border border-slate-300">
        <input type="text" name="location" placeholder="Lokasi" required class="px-4 py-2.5 rounded-xl border border-slate-300">

        <select name="trip_type" class="px-4 py-2.5 rounded-xl border border-slate-300">
            <option value="Open Trip">Open Trip</option>
            <option value="Private Trip">Private Trip</option>
        </select>

        <input type="text" name="duration" placeholder="Durasi (contoh: 2 Hari 1 Malam)" required class="px-4 py-2.5 rounded-xl border border-slate-300">
        <input type="number" name="price" placeholder="Harga per Pax (Rupiah)" min="0" required class="px-4 py-2.5 rounded-xl border border-slate-300">
        <input type="number" name="quota" placeholder="Kuota Peserta" min="1" required class="px-4 py-2.5 rounded-xl border border-slate-300">
        <input type="url" name="image_url" placeholder="URL Gambar Destinasi (opsional)" class="md:col-span-2 px-4 py-2.5 rounded-xl border border-slate-300">
        <textarea name="description" rows="2" placeholder="Deskripsi paket wisata" required class="md:col-span-2 px-4 py-2.5 rounded-xl border border-slate-300"></textarea>
        <textarea name="itinerary" rows="3" placeholder="Itinerary perjalanan" required class="md:col-span-2 px-4 py-2.5 rounded-xl border border-slate-300"></textarea>

        <button type="submit" class="md:col-span-2 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
            Simpan Paket Wisata
        </button>
    </form>
</div>
@endsection