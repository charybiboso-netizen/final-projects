<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['customer', 'assignedStaff'])->latest()->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['customer', 'assignedStaff', 'items.service', 'pickupDeliveries.staff', 'transactions', 'review']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,picked_up,cleaning,completed,delivered,cancelled'],
        ]);

        $booking->update($validated);

        if ($validated['status'] === 'picked_up') {
            $booking->update(['actual_pickup_at' => now()]);
        }
        if ($validated['status'] === 'delivered') {
            $booking->update(['actual_delivery_at' => now()]);
        }

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking status updated.');
    }

    public function assignStaff(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'staff_id' => ['required', 'exists:users,id'],
        ]);

        $staff = User::findOrFail($validated['staff_id']);
        if ($staff->role !== 'staff') {
            return back()->with('error', 'Selected user is not a staff member.');
        }

        $booking->update(['assigned_staff_id' => $staff->id]);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Staff assigned successfully.');
    }

    public function cancel(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);
        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking cancelled.');
    }

    public function getStaffList()
    {
        return User::where('role', 'staff')->where('status', 'active')->whereNotNull('staff_approved_at')->get();
    }
}
