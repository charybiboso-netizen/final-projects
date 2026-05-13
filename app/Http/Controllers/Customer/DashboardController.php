<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $totalBookings = Booking::where('customer_id', $user->id)->count();
        $activeBookings = Booking::where('customer_id', $user->id)->whereIn('status', ['pending', 'picked_up', 'cleaning'])->count();
        $completedBookings = Booking::where('customer_id', $user->id)->where('status', 'delivered')->count();
        $recentBookings = Booking::where('customer_id', $user->id)->latest()->take(5)->get();

        return view('customer.dashboard', compact(
            'totalBookings', 'activeBookings', 'completedBookings', 'recentBookings'
        ));
    }
}
