<x-layout :title="$title">
    <h2 class="text-2xl font-bold mb-6">All Apartments</h2>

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

    {{-- Apartments table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 rounded-lg shadow-sm">
            <thead class="bg-green-100 text-green-900">
                <tr>
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Owner ID</th>
                    <th class="px-4 py-2 border">Governorate</th>
                    <th class="px-4 py-2 border">City</th>
                    <th class="px-4 py-2 border">Area</th>
                    <th class="px-4 py-2 border">Image</th>
                    <th class="px-4 py-2 border">Monthly Rent</th>
                    <th class="px-4 py-2 border">Available From</th>
                    <th class="px-4 py-2 border">Available To</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $apartment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border">{{ $apartment->id }}</td>
                        <td class="px-4 py-2 border">{{ $apartment->owner_id }}</td>
                        <td class="px-4 py-2 border">{{ $apartment->governorate }}</td>
                        <td class="px-4 py-2 border">{{ $apartment->city }}</td>
                        <td class="px-4 py-2 border">{{ $apartment->area }}</td>
                        <td class="px-4 py-2 border">
                            @if($apartment->image)
                                <img src="{{ asset('storage/' . $apartment->image) }}" alt="Apartment Image"
                                    class="w-20 h-16 object-cover rounded">
                            @else
                                <span class="text-gray-400">No Image</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 border">{{ $apartment->monthly_rent }}</td>
                        <td class="px-4 py-2 border">{{ $apartment->available_from?->format('Y-m-d') }}</td>
                        <td class="px-4 py-2 border">{{ $apartment->available_to?->format('Y-m-d') }}</td>
                        <td class="px-4 py-2 border">{{ $apartment->status }}</td>
                        <td class="px-4 py-2 border">{{ $apartment->created_at->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>