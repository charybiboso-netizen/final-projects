<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBookings = Booking::count();
        $totalRevenue = Transaction::where('type', 'payment')->where('status', 'completed')->sum('amount');
        $totalCustomers = User::where('role', 'customer')->count();
        $totalStaff = User::where('role', 'staff')->count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $recentBookings = Booking::with('customer')->latest()->take(5)->get();
        $recentTransactions = Transaction::with('booking')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBookings', 'totalRevenue', 'totalCustomers', 'totalStaff',
            'pendingBookings', 'recentBookings', 'recentTransactions'
        ));
    }
}
