<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Notifications</h2>
            <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST">@csrf<button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">Mark All Read</button></form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @forelse($notifications as $n)
                    <div class="flex items-start justify-between p-4 border-b border-gray-200 @if(!$n->read_at) bg-blue-50 @endif">
                        <div>
                            <p class="font-medium">{{ $n->data['title'] ?? 'Notification' }}</p>
                            <p class="text-sm text-gray-600">{{ $n->data['message'] ?? '' }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
                        </div>
                        @if(!$n->read_at)
                        <form action="{{ route('admin.notifications.mark-read', $n->id) }}" method="POST">@csrf<button type="submit" class="text-blue-600 text-sm hover:underline">Mark Read</button></form>
                        @endif
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-8">No notifications.</p>
                    @endforelse
                    <div class="mt-4">{{ $notifications->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
