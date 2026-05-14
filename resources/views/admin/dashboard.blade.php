<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Bookings</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $totalBookings }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Revenue</div>
                    <div class="text-3xl font-bold text-green-600">₱{{ number_format($totalRevenue, 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Customers</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $totalCustomers }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Staff Members</div>
                    <div class="text-3xl font-bold text-purple-600">{{ $totalStaff }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Pending Bookings</div>
                    <div class="text-3xl font-bold text-orange-600">{{ $pendingBookings }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 font-semibold">Recent Bookings</div>
                    <div class="p-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead><tr><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Customer</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Amount</th></tr></thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($recentBookings as $b)
                                <tr><td class="px-4 py-2">{{ $b->booking_number }}</td><td class="px-4 py-2">{{ $b->customer->name }}</td><td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full 
                                    @if($b->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($b->status == 'picked_up') bg-blue-100 text-blue-800
                                    @elseif($b->status == 'cleaning') bg-indigo-100 text-indigo-800
                                    @elseif($b->status == 'completed') bg-green-100 text-green-800
                                    @elseif($b->status == 'delivered') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">{{ ucfirst($b->status) }}</span></td><td class="px-4 py-2">₱{{ number_format($b->total_amount, 2) }}</td></tr>
                                @empty
                                <tr><td colspan="4" class="px-4 py-2 text-gray-500 text-center">No bookings yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 font-semibold">Recent Transactions</div>
                    <div class="p-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead><tr><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Booking</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Amount</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th></tr></thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($recentTransactions as $t)
                                <tr><td class="px-4 py-2">{{ $t->booking->booking_number ?? 'N/A' }}</td><td class="px-4 py-2">₱{{ number_format($t->amount, 2) }}</td><td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full @if($t->status == 'completed') bg-green-100 text-green-800 @else bg-yellow-100 text-yellow-800 @endif">{{ ucfirst($t->status) }}</span></td><td class="px-4 py-2">{{ $t->created_at->format('M d, Y') }}</td></tr>
                                @empty
                                <tr><td colspan="4" class="px-4 py-2 text-gray-500 text-center">No transactions yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
