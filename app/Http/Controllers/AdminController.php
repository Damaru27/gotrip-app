<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $bookings = Booking::with(['user', 'package'])->latest()->get();
        $packages = Package::latest()->get();
        $revenue = Booking::whereIn('status', ['confirmed', 'completed'])->sum('total_price');

        return view('admin.dashboard', compact('bookings', 'packages', 'revenue'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $data = $request->validate([
            'status' => ['required', 'in:pending_payment,waiting_verification,confirmed,completed,cancelled'],
        ]);

        $booking->update(['status' => $data['status']]);

        return back()->with('success', 'Status booking ' . $booking->booking_code . ' berhasil diperbarui.');
    }

    public function storePackage(Request $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:120'],
            'trip_type' => ['required', 'in:Open Trip,Private Trip'],
            'duration' => ['required', 'string', 'max:60'],
            'price' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'itinerary' => ['required', 'string'],
            'image_url' => ['nullable', 'url', 'max:255'],
        ]);

        Package::create($data);

        return back()->with('success', 'Paket wisata baru berhasil ditambahkan.');
    }
}