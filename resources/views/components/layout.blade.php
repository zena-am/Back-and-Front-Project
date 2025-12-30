<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin-page {{ isset($title) ? "- " . $title : "" }}</title>
    <!-- Tailwind عبر CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-yellow-50 text-yellow-900">

    <!-- Navbar -->
    <div class="flex justify-between items-center bg-yellow-800 text-white px-6 py-4">
        <div class="flex items-center space-x-4">
            @auth
                <span class="font-semibold text-xl">
                    {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                </span>
            @else
                <span class="font-semibold text-xl">Guest</span>
            @endauth
        </div>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded shadow">
                    Logout
                </button>
            </form>
        @endauth
    </div>

    <!-- محتوى الصفحة -->
    <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </main>
</body>

</html>