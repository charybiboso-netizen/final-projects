<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Customer Reviews & Ratings</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <div class="text-sm text-gray-500">Average Rating</div>
                    <div class="text-4xl font-bold text-yellow-500">{{ number_format($averageRating, 1) }}</div>
                    <div class="mt-2">/ 5.0</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <div class="text-sm text-gray-500">Total Reviews</div>
                    <div class="text-4xl font-bold text-blue-600">{{ $totalReviews }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 mb-2">Rating Distribution</div>
                    @for($i = 5; $i >= 1; $i--)
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-sm w-8">{{ $i }} star</span>
                        <div class="flex-1 bg-gray-200 rounded-full h-2.5">
                            <div class="bg-yellow-400 h-2.5 rounded-full" style="width: {{ $totalReviews > 0 ? ($ratingCounts[$i] / $totalReviews) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-sm text-gray-500">{{ $ratingCounts[$i] }}</span>
                    </div>
                    @endfor
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead><tr><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rating</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Comment</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($reviews as $r)
                            <tr><td class="px-4 py-3">{{ $r->customer->name ?? 'N/A' }}</td><td class="px-4 py-3">{{ $r->booking->booking_number ?? 'N/A' }}</td><td class="px-4 py-3">
                                <div class="flex">@for($i = 1; $i <= 5; $i++)<svg class="w-4 h-4 @if($i <= $r->rating) text-yellow-400 @else text-gray-300 @endif" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div></td>
                            <td class="px-4 py-3 max-w-xs truncate">{{ $r->comment ?? 'No comment' }}</td><td class="px-4 py-3">{{ $r->created_at->format('M d, Y') }}</td><td class="px-4 py-3">
                                <form action="{{ route('admin.reviews.destroy', $r) }}" method="POST" class="inline" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:text-red-900">Delete</button></form></td></tr>
                            @empty
                            <tr><td colspan="6" class="px-4 py-3 text-gray-500 text-center">No reviews yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $reviews->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
