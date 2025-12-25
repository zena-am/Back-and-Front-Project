<x-layout :title="$title">
    {{-- Page heading --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Pending Users</h2>

        {{-- زر تسجيل خروج --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded shadow">
                Logout
            </button>
        </form>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Users table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 rounded-lg shadow-sm">
            <thead class="bg-yellow-100 text-yellow-900">
                <tr>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Phone</th>
                    <th class="px-4 py-2 border">Birth Date</th>
                    <th class="px-4 py-2 border">Profile Image</th>
                    <th class="px-4 py-2 border">National ID Image</th>
                    <th class="px-4 py-2 border">Created At</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border">{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td class="px-4 py-2 border">{{ $user->phone }}</td>
                        <td class="px-4 py-2 border">{{ $user->birth_date ?? '-' }}</td>
                        <td class="px-4 py-2 border">
                            @if($user->profile_image)
                                <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Profile"
                                    class="w-16 h-16 object-cover rounded-full">
                            @else
                                <span class="text-gray-400">No Image</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 border">
                            @if($user->national_id_image)
                                <img src="{{ asset('storage/' . $user->national_id_image) }}" alt="National ID"
                                    class="w-20 h-16 object-cover rounded">
                            @else
                                <span class="text-gray-400">No Image</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 border">{{ $user->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-2 border space-x-2">
                            {{-- Approve button --}}
                            <form method="POST" action="{{ route('admin.users.approve', $user->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                                    Approve
                                </button>
                            </form>

                            {{-- Reject button --}}
                            <form method="POST" action="{{ route('admin.users.reject', $user->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                    Reject
                                </button>
                            </form>

                            {{-- Block button --}}
                            <form method="POST" action="{{ route('admin.users.block', $user->id) }}" class="inline">
                                @csrf
                                <button type="submit"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    Block
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>