<x-guest-layout>

    <div class="w-full sm:max-w-md px-8 py-8 rounded-xl login-card">

        <h2 class="text-center text-white text-2xl font-bold mb-6">
            Login admin 
        </h2>

        <x-auth-session-status class="mb-4 text-white" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" class="text-white" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full"
                    type="email" name="email" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" class="text-white" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full"
                    type="password" name="password" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
            </div>

            <!-- Remember -->
            <label class="inline-flex items-center mt-4 text-white text-sm">
                <input id="remember_me" type="checkbox" name="remember" class="rounded bg-gray-700 border-gray-500">
                <span class="ml-2">Remember me</span>
            </label>

            <div class="mt-6 flex justify-between text-sm">
                @if (Route::has('password.request'))
                    <a class="text-blue-300 hover:text-blue-400"
                       href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            <button class="btn-login mt-6 w-full">
                Login
            </button>
        </form>
    </div>

</x-guest-layout>
