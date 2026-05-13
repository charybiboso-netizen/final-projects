<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pending Staff Approvals</h2>
            <a href="{{ route('admin.staff.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">Back to Staff</a>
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
                        <thead><tr><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($staff as $s)
                            <tr><td class="px-4 py-3">{{ $s->name }}</td><td class="px-4 py-3">{{ $s->email }}</td><td class="px-4 py-3">{{ $s->phone ?? 'N/A' }}</td><td class="px-4 py-3">{{ $s->created_at->format('M d, Y') }}</td><td class="px-4 py-3">
                                <form action="{{ route('admin.staff.approve', $s) }}" method="POST" class="inline">@csrf<button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Approve</button></form>
                                <form action="{{ route('admin.staff.reject', $s) }}" method="POST" class="inline ml-2" onsubmit="return confirm('Reject this registration?')">@csrf<button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">Reject</button></form></td></tr>
                            @empty
                            <tr><td colspan="5" class="px-4 py-3 text-gray-500 text-center">No pending approvals.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $staff->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
