<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add New Service</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.services.store') }}">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Service Name</label><input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded-md shadow-sm" required></div>
                        <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Category</label><input type="text" name="category" value="{{ old('category') }}" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="e.g. Wash, Dry, Fold, Iron"></div>
                        <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Price</label><input type="number" step="0.01" name="price" value="{{ old('price') }}" class="w-full border-gray-300 rounded-md shadow-sm" required></div>
                        <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Unit</label><select name="unit" class="w-full border-gray-300 rounded-md shadow-sm"><option value="per_kg">Per Kg</option><option value="per_piece">Per Piece</option><option value="per_item">Per Item</option><option value="per_load">Per Load</option></select></div>
                        <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Estimated Days</label><input type="number" name="estimated_days" value="{{ old('estimated_days', 1) }}" class="w-full border-gray-300 rounded-md shadow-sm" required></div>
                        <div class="mb-4 flex items-center"><label class="inline-flex items-center"><input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-blue-600 shadow-sm"><span class="ml-2 text-sm text-gray-700">Active</span></label></div>
                    </div>
                    <div class="mb-6"><label class="block text-gray-700 text-sm font-bold mb-2">Description</label><textarea name="description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea></div>
                    <div class="flex justify-end"><button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Create Service</button></div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
