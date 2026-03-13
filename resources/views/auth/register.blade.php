<x-guest-layout>
    <div class="mb-8">
        <h2 class="font-outfit text-3xl font-extrabold text-white text-center drop-shadow-md">Buat Akun Baru</h2>
        <p class="text-white/80 text-center mt-2 font-medium">Bergabunglah dengan layanan rental kami</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-white font-bold mb-1" />
            <x-text-input id="name" class="block mt-1 w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:ring-white/50 focus:border-white/50 rounded-2xl" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-100" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-white font-bold mb-1" />
            <x-text-input id="email" class="block mt-1 w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:ring-white/50 focus:border-white/50 rounded-2xl" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="john@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-100" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-white font-bold mb-1" />
            <x-text-input id="password" class="block mt-1 w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:ring-white/50 focus:border-white/50 rounded-2xl"
                            type="password"
                            name="password"
                            required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-100" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-white font-bold mb-1" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:ring-white/50 focus:border-white/50 rounded-2xl"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-100" />
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full flex justify-center py-4 px-6 border border-transparent rounded-2xl shadow-xl text-lg font-bold text-indigo-700 bg-white hover:bg-indigo-50 transition-all duration-300 transform hover:-translate-y-1 active:scale-95">
                {{ __('Daftar Sekarang') }}
            </button>
        </div>

        <div class="text-center text-white/80 text-sm font-medium">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-white font-bold hover:underline">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>
