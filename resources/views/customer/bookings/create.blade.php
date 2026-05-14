<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Book Laundry Service</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('customer.bookings.store') }}">
                    @csrf

                    <h3 class="font-semibold text-lg mb-4">Select Services</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        @foreach($services as $service)
                        <div class="border rounded-lg p-4">
                            <label class="flex items-start">
                                <input type="checkbox" name="services[{{ $loop->index }}][id]" value="{{ $service->id }}" class="mt-1 rounded border-gray-300 text-blue-600 shadow-sm service-checkbox" data-price="{{ $service->price }}">
                                <div class="ml-3">
                                    <span class="font-medium">{{ $service->name }}</span>
                                    <span class="text-sm text-gray-500 block">₱{{ number_format($service->price, 2) }}/{{ str_replace('_', ' ', $service->unit) }}</span>
                                    <span class="text-xs text-gray-400">{{ $service->description ?? '' }}</span>
                                </div>
                            </label>
                            <div class="mt-2 ml-7">
                                <label class="text-sm text-gray-600">Quantity:</label>
                                <input type="number" name="services[{{ $loop->index }}][quantity]" value="1" min="1" class="w-20 border-gray-300 rounded-md shadow-sm text-sm" disabled>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="font-semibold text-lg mb-4">Pickup Details</h3>
                            <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Pickup Address</label><textarea name="pickup_address" rows="2" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ old('pickup_address', auth()->user()->address) }}</textarea></div>
                            <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Scheduled Pickup Date & Time</label><input type="datetime-local" name="scheduled_pickup_at" value="{{ old('scheduled_pickup_at') }}" class="w-full border-gray-300 rounded-md shadow-sm" required></div>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg mb-4">Delivery Details</h3>
                            <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Delivery Address</label><textarea name="delivery_address" rows="2" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ old('delivery_address', auth()->user()->address) }}</textarea></div>
                            <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Scheduled Delivery Date & Time (Optional)</label><input type="datetime-local" name="scheduled_delivery_at" value="{{ old('scheduled_delivery_at') }}" class="w-full border-gray-300 rounded-md shadow-sm"></div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Additional Notes</label>
                        <textarea name="notes" rows="2" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700">Submit Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.service-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const qty = this.closest('.border.rounded-lg.p-4').querySelector('input[type="number"]');
                qty.disabled = !this.checked;
            });
        });
    </script>
</x-app-layout>
