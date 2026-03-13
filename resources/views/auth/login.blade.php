<x-guest-layout>
    <div class="mb-8">
        <h2 class="font-outfit text-3xl font-extrabold text-white text-center drop-shadow-md">Selamat Datang!</h2>
        <p class="text-white/80 text-center mt-2 font-medium">Silakan masuk ke akun Anda</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-white font-bold mb-1" />
            <x-text-input id="email" class="block mt-1 w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:ring-white/50 focus:border-white/50 rounded-2xl" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@gmail.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-200" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-white font-bold mb-1" />

            <x-text-input id="password" class="block mt-1 w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:ring-white/50 focus:border-white/50 rounded-2xl"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-200" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded-lg border-white/30 bg-white/10 text-indigo-500 shadow-sm focus:ring-white/50" name="remember">
                <span class="ms-2 text-sm text-white/90 font-medium">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-white/80 hover:text-white font-semibold transition" href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full flex justify-center py-4 px-6 border border-transparent rounded-2xl shadow-xl text-lg font-bold text-indigo-700 bg-white hover:bg-indigo-50 transition-all duration-300 transform hover:-translate-y-1 active:scale-95">
                {{ __('Masuk Sekarang') }}
            </button>
        </div>

        <div class="text-center text-white/80 text-sm font-medium">
            Belum punya akun? <a href="{{ route('register') }}" class="text-white font-bold hover:underline">Daftar di sini</a>
        </div>
    </form>
</x-guest-layout>
