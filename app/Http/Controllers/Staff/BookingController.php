<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('customer')
            ->where('assigned_staff_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('staff.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        if ($booking->assigned_staff_id !== auth()->id()) {
            abort(403);
        }
        $booking->load(['customer', 'items.service', 'pickupDeliveries', 'review']);
        return view('staff.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        if ($booking->assigned_staff_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,picked_up,cleaning,completed,delivered'],
        ]);

        $booking->update($validated);

        if ($validated['status'] === 'picked_up') {
            $booking->update(['actual_pickup_at' => now()]);
        }
        if ($validated['status'] === 'delivered') {
            $booking->update(['actual_delivery_at' => now()]);
        }

        return redirect()->route('staff.bookings.show', $booking)->with('success', 'Booking status updated.');
    }
}
