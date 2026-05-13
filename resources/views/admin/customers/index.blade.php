<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Customer Management</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bookings</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($customers as $c)
                            <tr><td class="px-4 py-3">{{ $c->name }}</td><td class="px-4 py-3">{{ $c->email }}</td><td class="px-4 py-3">{{ $c->phone ?? 'N/A' }}</td><td class="px-4 py-3">{{ $c->bookings()->count() }}</td><td class="px-4 py-3"><span class="px-2 py-1 text-xs rounded-full @if($c->status == 'active') bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">{{ ucfirst($c->status) }}</span></td><td class="px-4 py-3">
                                <a href="{{ route('admin.customers.show', $c) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                <form action="{{ route('admin.customers.toggle-status', $c) }}" method="POST" class="inline">@csrf<button type="submit" class="text-yellow-600 hover:text-yellow-900 mr-3">{{ $c->status == 'active' ? 'Deactivate' : 'Activate' }}</button></form>
                                <form action="{{ route('admin.customers.destroy', $c) }}" method="POST" class="inline" onsubmit="return confirm('Delete this customer? Their bookings will also be deleted.')">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:text-red-900">Delete</button></form></td></tr>
                            @empty
                            <tr><td colspan="6" class="px-4 py-3 text-gray-500 text-center">No customers found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $customers->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
