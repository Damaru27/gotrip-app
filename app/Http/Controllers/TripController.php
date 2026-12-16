<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $query = Package::with('reviews');

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('location', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('type')) {
            $query->where('trip_type', $request->string('type'));
        }

        $packages = $query->latest()->get();

        return view('trips.index', compact('packages'));
    }

    public function show(Package $package)
    {
        $package->load('reviews.user');

        return view('trips.show', compact('package'));
    }

    public function storeBooking(Request $request, Package $package)
    {
        $data = $request->validate([
            'departure_date' => ['required', 'date', 'after_or_equal:today'],
            'participants_count' => ['required', 'integer', 'min:1', 'max:' . $package->quota],
            'leader_name' => ['required', 'string', 'max:100'],
            'identity_number' => ['required', 'string', 'max:40'],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['string'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'string', 'max:60'],
        ]);

        $addonPrices = [
            'Sewa Perlengkapan Camping' => 75000,
            'Asuransi Perjalanan' => 25000,
            'Antar Jemput Bandara/Kota' => 100000,
        ];

        $selectedAddons = $data['addons'] ?? [];
        $addonPerPax = 0;
        foreach ($selectedAddons as $addon) {
            $addonPerPax += $addonPrices[$addon] ?? 0;
        }

        $totalPrice = ($package->price + $addonPerPax) * $data['participants_count'];

        $booking = Booking::create([
            'booking_code' => 'TRP-' . strtoupper(Str::random(6)),
            'user_id' => Auth::id(),
            'package_id' => $package->id,
            'departure_date' => $data['departure_date'],
            'participants_count' => $data['participants_count'],
            'leader_name' => $data['leader_name'],
            'identity_number' => $data['identity_number'],
            'addons' => $selectedAddons,
            'notes' => $data['notes'] ?? null,
            'total_price' => $totalPrice,
            'payment_method' => $data['payment_method'],
            'status' => 'pending_payment',
        ]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pesanan berhasil dibuat. Silakan unggah bukti pembayaran.');
    }

    public function myBookings()
    {
        $bookings = Booking::with(['package', 'review'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function showBooking(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id() && Auth::user()->role !== 'admin', 403);
        $booking->load(['package', 'review', 'user']);

        return view('bookings.show', compact('booking'));
    }

    public function uploadPayment(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'sender_name' => ['required', 'string', 'max:100'],
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $request->file('payment_proof')->store('payments', 'public');

        $booking->update([
            'sender_name' => $data['sender_name'],
            'payment_proof' => $path,
            'status' => 'waiting_verification',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.');
    }

    public function storeReview(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        abort_unless(in_array($booking->status, ['confirmed', 'completed']), 403);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:500'],
        ]);

        Review::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'user_id' => Auth::id(),
                'package_id' => $booking->package_id,
                'rating' => $data['rating'],
                'comment' => $data['comment'],
            ]
        );

        return back()->with('success', 'Ulasan perjalanan berhasil disimpan.');
    }
}