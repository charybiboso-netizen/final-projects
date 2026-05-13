<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Staff: {{ $staff->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.staff.update', $staff) }}">
                    @csrf @method('PATCH')
                    <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Name</label><input type="text" name="name" value="{{ old('name', $staff->name) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required></div>
                    <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Email</label><input type="email" name="email" value="{{ old('email', $staff->email) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required></div>
                    <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Phone</label><input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"></div>
                    <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">New Password (leave blank to keep current)</label><input type="password" name="password" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"></div>
                    <div class="mb-6"><label class="block text-gray-700 text-sm font-bold mb-2">Confirm New Password</label><input type="password" name="password_confirmation" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"></div>
                    <div class="flex justify-end"><button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Update Staff</button></div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
