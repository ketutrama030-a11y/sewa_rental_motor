<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-outfit text-2xl font-bold text-slate-900 leading-tight">
                {{ __('Admin Overview') }}
            </h2>
            <div class="text-sm font-medium text-slate-500 bg-slate-100 px-4 py-2 rounded-full">
                {{ now()->format('d M Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Motor Card -->
                <div class="card-premium p-6 relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full transition-transform duration-500 group-hover:scale-150"></div>
                    <div class="relative flex items-center">
                        <div class="p-3 bg-indigo-100 rounded-2xl text-indigo-600 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider">Total Armada</p>
                            <h3 class="text-3xl font-black text-slate-900 font-outfit">{{ $totalMotor }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Total Customer Card -->
                <div class="card-premium p-6 relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full transition-transform duration-500 group-hover:scale-150"></div>
                    <div class="relative flex items-center">
                        <div class="p-3 bg-blue-100 rounded-2xl text-blue-600 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider">Pelanggan</p>
                            <h3 class="text-3xl font-black text-slate-900 font-outfit">{{ $totalCustomer }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Tersedia Card -->
                <div class="card-premium p-6 relative overflow-hidden group border-l-4 border-l-green-500">
                    <div class="relative flex items-center">
                        <div class="p-3 bg-green-100 rounded-2xl text-green-600 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider">Tersedia</p>
                            <h3 class="text-3xl font-black text-slate-900 font-outfit">{{ $motorTersedia }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Disewa Card -->
                <div class="card-premium p-6 relative overflow-hidden group border-l-4 border-l-red-500">
                    <div class="relative flex items-center">
                        <div class="p-3 bg-red-100 rounded-2xl text-red-600 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider">Disewa Toko</p>
                            <h3 class="text-3xl font-black text-slate-900 font-outfit">{{ $motorDisewa }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Welcome Section -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="card-premium p-8 relative overflow-hidden min-h-[300px] flex items-center">
                        <div class="absolute right-0 top-0 w-1/3 h-full gradient-bg opacity-10 rounded-l-[100%] translate-x-1/4"></div>
                        <div class="relative z-10 max-w-lg">
                            <h1 class="text-4xl font-extrabold text-slate-900 font-outfit leading-tight mb-4">
                                Halo, <span class="gradient-text">{{ Auth::user()->name }}!</span> 
                            </h1>
                            <p class="text-lg text-slate-600 mb-6 font-medium">
                                Selamat datang kembali di panel administrasi. Semua sistem berjalan normal. Anda memiliki <span class="text-indigo-600 font-bold">{{ $totalTransaksi }} total transaksi</span> tercatat hari ini.
                            </p>
                            <div class="flex space-x-4">
                                <a href="{{ route('admin.motors.index') }}" class="btn-premium">
                                    Kelola Motor
                                </a>
                                <a href="{{ route('admin.rentals.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-slate-200 text-slate-700 rounded-xl font-bold hover:bg-slate-50 transition drop-shadow-sm">
                                    Lihat Rental
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity / Side Stats -->
                <div class="space-y-6">
                    <div class="card-premium p-6">
                        <h4 class="text-lg font-bold text-slate-900 mb-4 font-outfit">Quick Actions</h4>
                        <div class="space-y-3">
                            <a href="{{ route('admin.motors.create') }}" class="flex items-center p-3 rounded-xl hover:bg-indigo-50 transition group">
                                <div class="p-2 bg-indigo-100 rounded-lg text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                </div>
                                <span class="ml-3 font-semibold text-slate-700">Tambah Motor Baru</span>
                            </a>
                            <a href="{{ route('admin.rentals.index') }}" class="flex items-center p-3 rounded-xl hover:bg-blue-50 transition group">
                                <div class="p-2 bg-blue-100 rounded-lg text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <span class="ml-3 font-semibold text-slate-700">Laporan Penyewaan</span>
                            </a>
                        </div>
                    </div>

                    <!-- Small Stat Card -->
                    <div class="bg-indigo-900 rounded-3xl p-6 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden">
                        <div class="absolute -right-2 -bottom-2 opacity-10">
                            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <p class="text-indigo-300 font-bold uppercase tracking-wider text-xs mb-1">Total Pendapatan</p>
                        <h4 class="text-2xl font-black font-outfit">Rp {{ number_format(App\Models\Rental::sum('total_harga'), 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
