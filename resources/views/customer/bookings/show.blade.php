<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Booking #{{ $booking->booking_number }}</h2>
            <div><a href="{{ route('customer.bookings.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">Back</a></div>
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-lg">Status Tracker</h3>
                    <span class="px-3 py-1 text-sm rounded-full @if($booking->status=='pending') bg-yellow-100 text-yellow-800 @elseif($booking->status=='picked_up') bg-blue-100 text-blue-800 @elseif($booking->status=='cleaning') bg-indigo-100 text-indigo-800 @elseif(in_array($booking->status,['completed','delivered'])) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">{{ ucfirst($booking->status) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    @foreach(['pending', 'picked_up', 'cleaning', 'completed', 'delivered'] as $step)
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-bold @if(array_search($booking->status, ['pending','picked_up','cleaning','completed','delivered']) >= array_search($step, ['pending','picked_up','cleaning','completed','delivered'])) bg-green-500 @else bg-gray-300 @endif">
                            @if(array_search($booking->status, ['pending','picked_up','cleaning','completed','delivered']) >= array_search($step, ['pending','picked_up','cleaning','completed','delivered'])) ✓ @else {{ $loop->index + 1 }} @endif
                        </div>
                        <span class="text-xs mt-1 @if(array_search($booking->status, ['pending','picked_up','cleaning','completed','delivered']) >= array_search($step, ['pending','picked_up','cleaning','completed','delivered'])) text-green-600 font-medium @else text-gray-400 @endif">{{ ucfirst(str_replace('_', ' ', $step)) }}</span>
                    </div>
                    @if(!$loop->last)<div class="flex-1 h-1 @if(array_search($booking->status, ['pending','picked_up','cleaning','completed','delivered']) > array_search($step, ['pending','picked_up','cleaning','completed','delivered'])) bg-green-500 @else bg-gray-300 @endif mx-2"></div>@endif
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-4">Booking Details</h3>
                    <p><strong>Booking #:</strong> {{ $booking->booking_number }}</p>
                    <p><strong>Created:</strong> {{ $booking->created_at->format('M d, Y g:i A') }}</p>
                    <p><strong>Scheduled Pickup:</strong> {{ $booking->scheduled_pickup_at->format('M d, Y g:i A') }}</p>
                    @if($booking->actual_pickup_at)<p><strong>Actual Pickup:</strong> {{ $booking->actual_pickup_at->format('M d, Y g:i A') }}</p>@endif
                    @if($booking->scheduled_delivery_at)<p><strong>Scheduled Delivery:</strong> {{ $booking->scheduled_delivery_at->format('M d, Y g:i A') }}</p>@endif
                    @if($booking->actual_delivery_at)<p><strong>Actual Delivery:</strong> {{ $booking->actual_delivery_at->format('M d, Y g:i A') }}</p>@endif
                    <p><strong>Pickup Address:</strong> {{ $booking->pickup_address }}</p>
                    <p><strong>Delivery Address:</strong> {{ $booking->delivery_address }}</p>
                    @if($booking->notes)<p><strong>Notes:</strong> {{ $booking->notes }}</p>@endif
                    @if($booking->assignedStaff)<p><strong>Assigned Staff:</strong> {{ $booking->assignedStaff->name }}</p>@endif
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-4">Services & Pricing</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Service</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Qty</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Price</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($booking->items as $item)
                            <tr><td class="px-4 py-2">{{ $item->service->name }}</td><td class="px-4 py-2">{{ $item->quantity }}</td><td class="px-4 py-2">${{ number_format($item->price, 2) }}</td><td class="px-4 py-2">${{ number_format($item->subtotal, 2) }}</td></tr>
                            @endforeach
                        </tbody>
                        <tfoot><tr class="font-bold"><td colspan="3" class="px-4 py-2 text-right">Total:</td><td class="px-4 py-2">${{ number_format($booking->total_amount, 2) }}</td></tr></tfoot>
                    </table>
                    <p class="mt-2"><strong>Payment:</strong> <span class="px-2 py-1 text-xs rounded-full @if($booking->payment_status=='paid') bg-green-100 text-green-800 @else bg-yellow-100 text-yellow-800 @endif">{{ ucfirst($booking->payment_status) }}</span></p>
                </div>
            </div>

            @if(in_array($booking->status, ['pending', 'picked_up']))
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700">Cancel Booking</button>
                </form>
            </div>
            @endif

            @if($booking->status == 'delivered' && !$booking->review)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Rate Your Experience</h3>
                <a href="{{ route('customer.reviews.create', $booking) }}" class="bg-yellow-500 text-white px-6 py-2 rounded-md hover:bg-yellow-600">Write a Review</a>
            </div>
            @endif

            @if($booking->review)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Your Review</h3>
                <div class="flex items-center mb-2">
                    @for($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 @if($i <= $booking->review->rating) text-yellow-400 @else text-gray-300 @endif" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p>{{ $booking->review->comment ?? 'No comment.' }}</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
