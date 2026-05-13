<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pickup & Delivery Schedules</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 font-semibold">Pickups</div>
                    <div class="p-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead><tr><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Booking</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Address</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Scheduled</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th></tr></thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($pickups as $p)
                                <tr><td class="px-4 py-2">{{ $p->booking->booking_number }}</td><td class="px-4 py-2 text-sm">{{ \Illuminate\Support\Str::limit($p->address, 30) }}</td><td class="px-4 py-2 text-sm">{{ $p->scheduled_at->format('M d, g:i A') }}</td><td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full @if($p->status=='completed') bg-green-100 text-green-800 @elseif($p->status=='in_progress') bg-blue-100 text-blue-800 @else bg-yellow-100 text-yellow-800 @endif">{{ str_replace('_', ' ', ucfirst($p->status)) }}</span></td><td class="px-4 py-2">
                                    <form action="{{ route('staff.schedules.update-status', $p) }}" method="POST">@csrf
                                    <select name="status" class="border-gray-300 rounded-md text-xs" onchange="this.form.submit()">
                                        <option value="scheduled" @if($p->status=='scheduled') selected @endif>Scheduled</option>
                                        <option value="in_progress" @if($p->status=='in_progress') selected @endif>In Progress</option>
                                        <option value="completed" @if($p->status=='completed') selected @endif>Completed</option>
                                        <option value="failed" @if($p->status=='failed') selected @endif>Failed</option>
                                    </select></form></td></tr>
                                @empty
                                <tr><td colspan="5" class="px-4 py-2 text-gray-500 text-center">No pickups scheduled.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-2">{{ $pickups->links() }}</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 font-semibold">Deliveries</div>
                    <div class="p-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead><tr><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Booking</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Address</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Scheduled</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th><th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th></tr></thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($deliveries as $d)
                                <tr><td class="px-4 py-2">{{ $d->booking->booking_number }}</td><td class="px-4 py-2 text-sm">{{ \Illuminate\Support\Str::limit($d->address, 30) }}</td><td class="px-4 py-2 text-sm">{{ $d->scheduled_at->format('M d, g:i A') }}</td><td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full @if($d->status=='completed') bg-green-100 text-green-800 @elseif($d->status=='in_progress') bg-blue-100 text-blue-800 @else bg-yellow-100 text-yellow-800 @endif">{{ str_replace('_', ' ', ucfirst($d->status)) }}</span></td><td class="px-4 py-2">
                                    <form action="{{ route('staff.schedules.update-status', $d) }}" method="POST">@csrf
                                    <select name="status" class="border-gray-300 rounded-md text-xs" onchange="this.form.submit()">
                                        <option value="scheduled" @if($d->status=='scheduled') selected @endif>Scheduled</option>
                                        <option value="in_progress" @if($d->status=='in_progress') selected @endif>In Progress</option>
                                        <option value="completed" @if($d->status=='completed') selected @endif>Completed</option>
                                        <option value="failed" @if($d->status=='failed') selected @endif>Failed</option>
                                    </select></form></td></tr>
                                @empty
                                <tr><td colspan="5" class="px-4 py-2 text-gray-500 text-center">No deliveries scheduled.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-2">{{ $deliveries->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
