<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\PickupDelivery;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $pickups = PickupDelivery::with('booking.customer')
            ->where('staff_id', auth()->id())
            ->where('type', 'pickup')
            ->latest()
            ->paginate(10);

        $deliveries = PickupDelivery::with('booking.customer')
            ->where('staff_id', auth()->id())
            ->where('type', 'delivery')
            ->latest()
            ->paginate(10);

        return view('staff.schedules.index', compact('pickups', 'deliveries'));
    }

    public function updateStatus(Request $request, PickupDelivery $schedule)
    {
        if ($schedule->staff_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:scheduled,in_progress,completed,failed'],
        ]);

        $data = ['status' => $validated['status']];
        if ($validated['status'] === 'completed') {
            $data['completed_at'] = now();
        }

        $schedule->update($data);

        if ($validated['status'] === 'completed' && $schedule->type === 'pickup') {
            $schedule->booking->update(['status' => 'picked_up', 'actual_pickup_at' => now()]);
        }
        if ($validated['status'] === 'completed' && $schedule->type === 'delivery') {
            $schedule->booking->update(['status' => 'delivered', 'actual_delivery_at' => now()]);
        }

        return redirect()->route('staff.schedules.index')->with('success', 'Schedule updated.');
    }
}
