<x-layout :title="'Admin Dashboard'">
    <h2 class="text-2xl font-bold mb-6 text-center">Admin Dashboard</h2>

    <div class="flex flex-col items-center space-y-6">
        <a href="{{ route('admin.users.index') }}"
            class="flex items-center justify-center bg-yellow-700 hover:bg-yellow-900 text-white p-6 rounded shadow w-1/2 space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5.121 17.804A9 9 0 1118.879 6.196M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>All Users</span>
        </a>
        <a href="{{ route('admin.users.pending') }}"
            class="flex items-center justify-center bg-yellow-700 hover:bg-yellow-800 text-white p-6 rounded shadow w-1/2 space-x-3">

            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Pending Users</span>
        </a>

        <a href="{{ route('admin.apartments.apartments') }}"
            class="flex items-center justify-center bg-yellow-700 hover:bg-yellow-800 text-white p-6 rounded shadow w-1/2 space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 9.75L12 3l9 6.75V21a1 1 0 01-1 1h-5v-6H10v6H5a1 1 0 01-1-1V9.75z" />
            </svg>
            <span>All Apartments</span>
        </a>
    </div>
</x-layout>