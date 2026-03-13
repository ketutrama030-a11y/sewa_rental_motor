<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-outfit text-2xl font-bold text-slate-900 leading-tight">
                {{ __('Explore Motor') }}
            </h2>
            <div class="flex items-center space-x-2">
                <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-sm font-bold text-slate-600 uppercase tracking-widest">Sistem Online</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Hero Welcome Card -->
            <div class="card-premium mb-10 relative overflow-hidden">
                <div class="absolute inset-0 gradient-bg opacity-[0.03]"></div>
                <div class="p-8 md:p-12 relative z-10 flex flex-col md:flex-row items-center justify-between">
                    <div class="max-w-xl text-center md:text-left">
                        <h3 class="text-4xl font-extrabold text-slate-900 font-outfit mb-4">
                            Siap Menjelajahi <span class="gradient-text">Jalanan?</span>
                        </h3>
                        <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                            Kami menyediakan berbagai pilihan motor terbaik, terawat, dan siap pakai untuk menemani setiap perjalanan Anda.
                        </p>
                        <a href="{{ route('customer.motors.index') }}" class="btn-premium">
                            Cari Motor Sekarang
                        </a>
                    </div>
                    <div class="mt-8 md:mt-0 relative">
                        <div class="absolute inset-0 bg-indigo-500 rounded-full blur-3xl opacity-10 animate-pulse"></div>
                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/motorbike-delivery-4439023-3705333.png" alt="Motorbike Illustration" class="w-64 h-auto relative z-10 drop-shadow-2xl transition hover:rotate-3 duration-500">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Action Card 1: Find -->
                <a href="{{ route('customer.motors.index') }}" class="group">
                    <div class="card-premium h-full p-8 transition-all duration-500 group-hover:bg-indigo-600 group-hover:-translate-y-2">
                        <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 mb-6 group-hover:bg-indigo-500 group-hover:text-white transition-colors duration-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-900 mb-3 font-outfit group-hover:text-white transition-colors">Katalog Motor</h4>
                        <p class="text-slate-500 group-hover:text-indigo-100 transition-colors leading-relaxed">
                            Pilih armada favorit Anda dari koleksi motor terbaru kami yang selalu terawat.
                        </p>
                    </div>
                </a>

                <!-- Action Card 2: Active -->
                <a href="{{ route('customer.rentals.index') }}" class="group">
                    <div class="card-premium h-full p-8 transition-all duration-500 group-hover:bg-blue-600 group-hover:-translate-y-2">
                        <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 mb-6 group-hover:bg-blue-500 group-hover:text-white transition-colors duration-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-900 mb-3 font-outfit group-hover:text-white transition-colors">Rental Aktif</h4>
                        <p class="text-slate-500 group-hover:text-blue-100 transition-colors leading-relaxed">
                            Pantau status penyewaan Anda dan informasi penting mengenai pengembalian armada.
                        </p>
                    </div>
                </a>

                <!-- Action Card 3: History -->
                <a href="{{ route('customer.rentals.history') }}" class="group">
                    <div class="card-premium h-full p-8 transition-all duration-500 group-hover:bg-emerald-600 group-hover:-translate-y-2">
                        <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 mb-6 group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-900 mb-3 font-outfit group-hover:text-white transition-colors">Arsip Rental</h4>
                        <p class="text-slate-500 group-hover:text-emerald-100 transition-colors leading-relaxed">
                            Semua kenangan perjalanan Anda tersimpan di sini. Cek riwayat penggunaan Anda.
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
