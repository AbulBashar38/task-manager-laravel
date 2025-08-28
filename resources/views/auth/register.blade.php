<x-app-layout>
    <div class="max-w-md mx-auto p-6 bg-white shadow rounded">
        <h2 class="text-2xl font-semibold mb-4">Register</h2>

        <div class="flex items-center justify-center">
            <form method="POST" action="{{ route('register') }}" class="max-w-1/2">
                @csrf

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium mb-1">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="w-full border rounded px-3 py-2" autocomplete="name">
                    @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2" autocomplete="email">
                    @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium mb-1">Password</label>
                    <input id="password" name="password" type="password" required class="w-full border rounded px-3 py-2" autocomplete="new-password">
                    @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium mb-1">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full border rounded px-3 py-2" autocomplete="new-password">
                </div>
                <div class="mb-4">
                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 !bg-[#155dfc] text-white text-sm font-medium rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                        Submit
                    </button>
                </div>
                <div class="flex items-center justify-between">
                    <p>Already registered?</p><a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">Login</a>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>
