<x-layout :title="$title">
    <div class="text-center py-20">
        <h1 class="text-4xl font-bold mb-6 text-yellow-900">Welcome to Admin Panel</h1>
        <p class="text-gray-600 mb-8">Manage users and approvals easily from here.</p>

        <a href="{{ route('login') }}"
            class="bg-yellow-800 hover:bg-yellow-900 text-yellow-50 px-6 py-3 rounded-md font-semibold">
            Go to Login
        </a>

    </div>
</x-layout>