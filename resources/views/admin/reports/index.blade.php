<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Revenue</div>
                    <div class="text-2xl font-bold text-green-600">${{ number_format($totalRevenue, 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Bookings</div>
                    <div class="text-2xl font-bold text-blue-600">{{ $totalBookings }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Completed</div>
                    <div class="text-2xl font-bold text-green-600">{{ $completedBookings }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Cancelled</div>
                    <div class="text-2xl font-bold text-red-600">{{ $cancelledBookings }}</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" class="flex items-end gap-4">
                        <div><label class="block text-sm font-medium text-gray-700">Period</label>
                            <select name="period" class="border-gray-300 rounded-md shadow-sm mt-1" onchange="this.form.submit()">
                                <option value="daily" @if($period=='daily') selected @endif>Daily</option>
                                <option value="weekly" @if($period=='weekly') selected @endif>Weekly</option>
                                <option value="monthly" @if($period=='monthly') selected @endif>Monthly</option>
                                <option value="custom" @if($period=='custom') selected @endif>Custom</option>
                            </select>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700">From</label><input type="date" name="start_date" class="border-gray-300 rounded-md shadow-sm mt-1"></div>
                        <div><label class="block text-sm font-medium text-gray-700">To</label><input type="date" name="end_date" class="border-gray-300 rounded-md shadow-sm mt-1"></div>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">Filter</button>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 font-semibold">Transactions</div>
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($transactions as $t)
                            <tr><td class="px-4 py-3">{{ $t->booking->booking_number ?? 'N/A' }}</td><td class="px-4 py-3">${{ number_format($t->amount, 2) }}</td><td class="px-4 py-3">{{ $t->payment_method ?? 'N/A' }}</td><td class="px-4 py-3"><span class="px-2 py-1 text-xs rounded-full @if($t->status=='completed') bg-green-100 text-green-800 @else bg-yellow-100 text-yellow-800 @endif">{{ ucfirst($t->status) }}</span></td><td class="px-4 py-3">{{ $t->transaction_date->format('M d, Y') }}</td></tr>
                            @empty
                            <tr><td colspan="5" class="px-4 py-3 text-gray-500 text-center">No transactions for this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $transactions->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
