<x-app-layout>
    <x-slot name="header">
        <h2 class="font-outfit text-2xl font-bold text-slate-900 leading-tight">
            Riwayat <span class="gradient-text">Petualangan</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6">
                @forelse($rentals as $rental)
                    <div class="bg-white rounded-[2rem] overflow-hidden shadow-md shadow-slate-200/50 border border-slate-100 flex flex-col md:flex-row items-center p-6 gap-8 opacity-80 hover:opacity-100 transition-all duration-500 group">
                        <!-- Img -->
                        <div class="w-full md:w-48 h-32 bg-slate-50 rounded-2xl overflow-hidden shrink-0 relative grayscale group-hover:grayscale-0 transition-all duration-700">
                            @if($rental->motor->foto_motor)
                                <img src="{{ asset('storage/' . $rental->motor->foto_motor) }}" alt="{{ $rental->motor->nama_motor }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-slate-900/10 transition-opacity duration-700 group-hover:opacity-0"></div>
                        </div>

                        <!-- Info -->
                        <div class="flex-1 w-full text-center md:text-left">
                            <div class="flex flex-col md:flex-row md:items-center gap-2 mb-2">
                                <span class="inline-block px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-full self-center md:self-auto border border-slate-200">Selesai</span>
                                <h4 class="text-2xl font-black text-slate-900 font-outfit">{{ $rental->motor->nama_motor }}</h4>
                            </div>
                            <p class="text-slate-400 text-sm font-mono font-bold">{{ $rental->motor->plat_nomor }}</p>
                            
                            <div class="mt-4 grid grid-cols-2 lg:grid-cols-3 gap-6">
                                <div>
                                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Tgl Sewa</p>
                                    <p class="text-sm font-bold text-slate-500">{{ \Carbon\Carbon::parse($rental->tanggal_sewa)->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Tgl Kembali</p>
                                    <p class="text-sm font-bold text-slate-500 text-emerald-600/70">{{ \Carbon\Carbon::parse($rental->tanggal_kembali)->format('d M Y') }}</p>
                                </div>
                                <div class="col-span-2 lg:col-span-1">
                                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Total Bayar</p>
                                    <p class="text-lg font-black text-slate-400">Rp {{ number_format($rental->total_harga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Badge -->
                        <div class="shrink-0">
                            <div class="w-16 h-16 rounded-full border-4 border-slate-100 flex items-center justify-center rotate-12 group-hover:rotate-0 transition-transform duration-500">
                                <svg class="w-8 h-8 text-slate-200" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200">
                        <div class="mb-4 inline-flex p-6 bg-white rounded-full shadow-sm text-slate-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-900 mb-2">Belum Ada Riwayat</h4>
                        <p class="text-slate-500 font-medium">Anda belum pernah menyelesaikan penyewaan armada kami.</p>
                        <a href="{{ route('customer.motors.index') }}" class="mt-6 inline-block font-black text-xs uppercase tracking-widest text-indigo-600 hover:text-indigo-700 transition">Mulai Petualangan Anda →</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
