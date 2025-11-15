<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'BookStore') }}</title>
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/feather-icons"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-[#f4f6fb] text-gray-800">
    <div class="flex flex-col items-center justify-center w-full max-w-md p-8 bg-white rounded-2xl shadow-lg relative">
        {{-- Optional Logo --}}
        <div class="flex items-center space-x-2 mb-6">
            <i data-feather="book-open" class="w-8 h-8 text-indigo-600"></i>
            <h1 class="font-semibold text-2xl text-gray-800">BookStore</h1>
        </div>

        {{ $slot }}
    </div>

    <script>feather.replace();</script>
</body>
</html>
