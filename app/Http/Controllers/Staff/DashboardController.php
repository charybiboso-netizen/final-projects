<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $staff = auth()->user();
        $assignedBookings = Booking::where('assigned_staff_id', $staff->id)->count();
        $pendingPickups = Booking::where('assigned_staff_id', $staff->id)->where('status', 'pending')->count();
        $inProgress = Booking::where('assigned_staff_id', $staff->id)->whereIn('status', ['picked_up', 'cleaning'])->count();
        $completed = Booking::where('assigned_staff_id', $staff->id)->where('status', 'delivered')->count();
        $recentBookings = Booking::with('customer')->where('assigned_staff_id', $staff->id)->latest()->take(5)->get();

        return view('staff.dashboard', compact(
            'assignedBookings', 'pendingPickups', 'inProgress', 'completed', 'recentBookings'
        ));
    }
}
