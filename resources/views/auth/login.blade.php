<x-guest-layout>
    <h2 class="text-xl font-semibold text-gray-700 mb-6">Sign in to your account</h2>

    @if ($errors->any())
        <div class="w-full mb-4 text-sm text-red-600 bg-red-50 border border-red-200 rounded-md p-3">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="w-full space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center space-x-2">
                <input type="checkbox" name="remember" class="rounded text-indigo-600">
                <span class="text-sm text-gray-700">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:underline">Forgot password?</a>
            @endif
        </div>

        <button type="submit"
            class="w-full bg-indigo-600 text-white font-medium py-2 rounded-lg hover:bg-indigo-700 transition">
            Sign In
        </button>
    </form>

    <p class="text-sm text-gray-600 mt-6">
        Don’t have an account?
        <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Create one</a>
    </p>
</x-guest-layout>
