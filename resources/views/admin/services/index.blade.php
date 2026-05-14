<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Service Management</h2>
            <a href="{{ route('admin.services.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">Add Service</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Est. Days</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Active</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($services as $s)
                            <tr><td class="px-4 py-3">{{ $s->name }}</td><td class="px-4 py-3">{{ $s->category ?? 'General' }}</td><td class="px-4 py-3">₱{{ number_format($s->price, 2) }}</td><td class="px-4 py-3">{{ $s->unit }}</td><td class="px-4 py-3">{{ $s->estimated_days }}</td><td class="px-4 py-3"><span class="px-2 py-1 text-xs rounded-full @if($s->is_active) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">{{ $s->is_active ? 'Yes' : 'No' }}</span></td><td class="px-4 py-3"><a href="{{ route('admin.services.edit', $s) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                <form action="{{ route('admin.services.destroy', $s) }}" method="POST" class="inline" onsubmit="return confirm('Delete this service?')">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:text-red-900">Delete</button></form></td></tr>
                            @empty
                            <tr><td colspan="7" class="px-4 py-3 text-gray-500 text-center">No services found. Create your first service!</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $services->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
