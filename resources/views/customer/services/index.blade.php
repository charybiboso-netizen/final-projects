<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Our Services</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @forelse($services as $category => $serviceList)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ $category ? ucfirst($category) : 'General' }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($serviceList as $service)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h4 class="font-bold text-lg mb-2">{{ $service->name }}</h4>
                        <p class="text-gray-600 text-sm mb-4">{{ $service->description ?? 'No description available.' }}</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-2xl font-bold text-blue-600">₱{{ number_format($service->price, 2) }}</span>
                                <span class="text-sm text-gray-500">/{{ str_replace('_', ' ', $service->unit) }}</span>
                            </div>
                            <span class="text-xs text-gray-500">Est. {{ $service->estimated_days }} day(s)</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <p class="text-gray-500">No services available at the moment.</p>
            </div>
            @endforelse

            <div class="text-center mt-8">
                <a href="{{ route('customer.bookings.create') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg text-lg hover:bg-blue-700">Book Now</a>
            </div>
        </div>
    </div>
</x-app-layout>
