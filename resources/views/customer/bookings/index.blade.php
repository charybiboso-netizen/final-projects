<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Bookings</h2>
            <a href="{{ route('customer.bookings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">New Booking</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking #</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Services</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pickup</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($bookings as $b)
                            <tr><td class="px-4 py-3">{{ $b->booking_number }}</td><td class="px-4 py-3"><span class="px-2 py-1 text-xs rounded-full @if($b->status=='pending') bg-yellow-100 text-yellow-800 @elseif($b->status=='picked_up') bg-blue-100 text-blue-800 @elseif($b->status=='cleaning') bg-indigo-100 text-indigo-800 @elseif(in_array($b->status,['completed','delivered'])) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">{{ ucfirst($b->status) }}</span></td>
                            <td class="px-4 py-3">{{ $b->items->pluck('service.name')->implode(', ') }}</td>
                            <td class="px-4 py-3">₱{{ number_format($b->total_amount, 2) }}</td>
                            <td class="px-4 py-3">{{ $b->scheduled_pickup_at->format('M d, g:i A') }}</td>
                            <td class="px-4 py-3"><a href="{{ route('customer.bookings.show', $b) }}" class="text-blue-600 hover:text-blue-900">View</a></td></tr>
                            @empty
                            <tr><td colspan="6" class="px-4 py-3 text-gray-500 text-center">No bookings yet. <a href="{{ route('customer.bookings.create') }}" class="text-blue-600 hover:underline">Create your first booking!</a></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $bookings->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
