<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Customer Details: {{ $customer->name }}</h2>
            <a href="{{ route('admin.customers.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="grid grid-cols-2 gap-4">
                    <div><span class="font-semibold">Name:</span> {{ $customer->name }}</div>
                    <div><span class="font-semibold">Email:</span> {{ $customer->email }}</div>
                    <div><span class="font-semibold">Phone:</span> {{ $customer->phone ?? 'N/A' }}</div>
                    <div><span class="font-semibold">Status:</span> <span class="px-2 py-1 text-xs rounded-full @if($customer->status == 'active') bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">{{ ucfirst($customer->status) }}</span></div>
                    <div><span class="font-semibold">Joined:</span> {{ $customer->created_at->format('M d, Y') }}</div>
                    <div><span class="font-semibold">Total Bookings:</span> {{ $customer->bookings()->count() }}</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 font-semibold">Booking History</div>
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Amount</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($bookings as $b)
                            <tr><td class="px-4 py-2">{{ $b->booking_number }}</td><td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full @if(in_array($b->status, ['completed','delivered'])) bg-green-100 text-green-800 @elseif($b->status=='cancelled') bg-red-100 text-red-800 @else bg-yellow-100 text-yellow-800 @endif">{{ ucfirst($b->status) }}</span></td><td class="px-4 py-2">${{ number_format($b->total_amount, 2) }}</td><td class="px-4 py-2">{{ $b->created_at->format('M d, Y') }}</td><td class="px-4 py-2"><a href="{{ route('admin.bookings.show', $b) }}" class="text-blue-600 hover:text-blue-900">View</a></td></tr>
                            @empty
                            <tr><td colspan="5" class="px-4 py-2 text-gray-500 text-center">No bookings found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $bookings->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
