<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Booking #{{ $booking->booking_number }}</h2>
            <a href="{{ route('admin.bookings.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-4">Booking Details</h3>
                    <p><strong>Status:</strong> <span class="px-2 py-1 text-xs rounded-full @if($booking->status == 'pending') bg-yellow-100 text-yellow-800 @elseif(in_array($booking->status,['completed','delivered'])) bg-green-100 text-green-800 @elseif($booking->status=='cancelled') bg-red-100 text-red-800 @else bg-blue-100 text-blue-800 @endif">{{ ucfirst($booking->status) }}</span></p>
                    <p><strong>Pickup:</strong> {{ $booking->scheduled_pickup_at->format('M d, Y g:i A') }}</p>
                    <p><strong>Delivery:</strong> {{ $booking->scheduled_delivery_at ? $booking->scheduled_delivery_at->format('M d, Y g:i A') : 'TBD' }}</p>
                    <p><strong>Total:</strong> ₱{{ number_format($booking->total_amount, 2) }}</p>
                    <p><strong>Paid:</strong> ₱{{ number_format($booking->paid_amount, 2) }}</p>
                    <p><strong>Payment:</strong> <span class="px-2 py-1 text-xs rounded-full @if($booking->payment_status=='paid') bg-green-100 text-green-800 @else bg-yellow-100 text-yellow-800 @endif">{{ ucfirst($booking->payment_status) }}</span></p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-4">Customer</h3>
                    <p><strong>Name:</strong> {{ $booking->customer->name ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $booking->customer->email ?? 'N/A' }}</p>
                    <p><strong>Phone:</strong> {{ $booking->customer->phone ?? 'N/A' }}</p>
                    <p><strong>Pickup Address:</strong> {{ $booking->pickup_address }}</p>
                    <p><strong>Delivery Address:</strong> {{ $booking->delivery_address }}</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-4">Assigned Staff</h3>
                    @if($booking->assignedStaff)
                    <p><strong>Name:</strong> {{ $booking->assignedStaff->name }}</p>
                    <p><strong>Email:</strong> {{ $booking->assignedStaff->email }}</p>
                    @else
                    <p class="text-gray-500">No staff assigned.</p>
                    @endif
                    <form action="{{ route('admin.bookings.assign-staff', $booking) }}" method="POST" class="mt-4">
                        @csrf
                        <select name="staff_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm" required>
                            <option value="">Select Staff</option>
                            @foreach(\App\Models\User::where('role','staff')->where('status','active')->whereNotNull('staff_approved_at')->get() as $staff)
                            <option value="{{ $staff->id }}" @if($booking->assigned_staff_id == $staff->id) selected @endif>{{ $staff->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="mt-2 bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">Assign</button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-4">Services</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Service</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Qty</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Price</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($booking->items as $item)
                            <tr><td class="px-4 py-2">{{ $item->service->name }}</td><td class="px-4 py-2">{{ $item->quantity }}</td><td class="px-4 py-2">₱{{ number_format($item->price, 2) }}</td><td class="px-4 py-2">₱{{ number_format($item->subtotal, 2) }}</td></tr>
                            @endforeach
                        </tbody>
                        <tfoot><tr class="font-bold"><td colspan="3" class="px-4 py-2 text-right">Total:</td><td class="px-4 py-2">₱{{ number_format($booking->total_amount, 2) }}</td></tr></tfoot>
                    </table>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-4">Update Status</h3>
                    <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="flex gap-2">
                        @csrf
                        <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm flex-1">
                            <option value="pending" @if($booking->status=='pending') selected @endif>Pending</option>
                            <option value="picked_up" @if($booking->status=='picked_up') selected @endif>Picked Up</option>
                            <option value="cleaning" @if($booking->status=='cleaning') selected @endif>Cleaning</option>
                            <option value="completed" @if($booking->status=='completed') selected @endif>Completed</option>
                            <option value="delivered" @if($booking->status=='delivered') selected @endif>Delivered</option>
                            <option value="cancelled" @if($booking->status=='cancelled') selected @endif>Cancelled</option>
                        </select>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">Update</button>
                    </form>

                    @if($booking->notes)
                    <div class="mt-4">
                        <h4 class="font-semibold text-sm">Notes:</h4>
                        <p class="text-gray-600">{{ $booking->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            @if($booking->review)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Customer Review</h3>
                <div class="flex items-center mb-2">
                    @for($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 @if($i <= $booking->review->rating) text-yellow-400 @else text-gray-300 @endif" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p>{{ $booking->review->comment ?? 'No comment provided.' }}</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
