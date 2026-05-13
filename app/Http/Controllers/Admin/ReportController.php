<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'daily');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Transaction::where('type', 'payment')->where('status', 'completed');

        switch ($period) {
            case 'daily':
                $query->whereDate('transaction_date', today());
                break;
            case 'weekly':
                $query->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'monthly':
                $query->whereMonth('transaction_date', now()->month)->whereYear('transaction_date', now()->year);
                break;
            case 'custom':
                if ($startDate && $endDate) {
                    $query->whereBetween('transaction_date', [$startDate, $endDate]);
                }
                break;
        }

        $transactions = $query->latest()->paginate(20);
        $totalRevenue = $query->sum('amount');
        $totalBookings = Booking::count();
        $completedBookings = Booking::where('status', 'delivered')->count();
        $cancelledBookings = Booking::where('status', 'cancelled')->count();

        return view('admin.reports.index', compact(
            'transactions', 'totalRevenue', 'totalBookings',
            'completedBookings', 'cancelledBookings', 'period'
        ));
    }
}
