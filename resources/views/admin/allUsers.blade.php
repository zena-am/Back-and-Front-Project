<x-layout :title="$title">
    <h2 class="text-2xl font-bold mb-6">All Users</h2>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 rounded-lg shadow-sm">
            <thead class="bg-blue-100 text-blue-900">
                <tr>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Phone</th>
                    <th class="px-4 py-2 border">Birth Date</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border">{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td class="px-4 py-2 border">{{ $user->phone }}</td>
                        <td class="px-4 py-2 border">{{ $user->birth_date ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $user->status }}</td>
                        <td class="px-4 py-2 border">{{ $user->created_at->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>