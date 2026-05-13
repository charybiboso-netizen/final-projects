<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Staff Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Assigned Bookings</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $assignedBookings }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Pending Pickups</div>
                    <div class="text-3xl font-bold text-yellow-600">{{ $pendingPickups }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">In Progress</div>
                    <div class="text-3xl font-bold text-indigo-600">{{ $inProgress }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Completed</div>
                    <div class="text-3xl font-bold text-green-600">{{ $completed }}</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 font-semibold">Recent Assigned Bookings</div>
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Customer</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pickup</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($recentBookings as $b)
                            <tr><td class="px-4 py-2">{{ $b->booking_number }}</td><td class="px-4 py-2">{{ $b->customer->name }}</td><td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full @if($b->status=='pending') bg-yellow-100 text-yellow-800 @elseif(in_array($b->status,['picked_up','cleaning'])) bg-blue-100 text-blue-800 @else bg-green-100 text-green-800 @endif">{{ ucfirst($b->status) }}</span></td><td class="px-4 py-2">{{ $b->scheduled_pickup_at->format('M d, g:i A') }}</td><td class="px-4 py-2"><a href="{{ route('staff.bookings.show', $b) }}" class="text-blue-600 hover:text-blue-900">View</a></td></tr>
                            @empty
                            <tr><td colspan="5" class="px-4 py-2 text-gray-500 text-center">No bookings assigned.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
