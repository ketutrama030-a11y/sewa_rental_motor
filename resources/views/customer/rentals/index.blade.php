<x-app-layout>
    <x-slot name="header">
        <h2 class="font-outfit text-2xl font-bold text-slate-900 leading-tight">
            Rental <span class="gradient-text">Aktif Saya</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-8 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-r-xl font-medium flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-6">
                @forelse($rentals as $rental)
                    <div class="bg-white rounded-[2rem] overflow-hidden shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col md:flex-row items-center p-6 gap-8 group hover:shadow-2xl hover:shadow-indigo-500/5 transition-all duration-500">
                        <!-- Img -->
                        <div class="w-full md:w-48 h-32 bg-slate-50 rounded-2xl overflow-hidden shrink-0 relative">
                            @if($rental->motor->foto_motor)
                                <img src="{{ asset('storage/' . $rental->motor->foto_motor) }}" alt="{{ $rental->motor->nama_motor }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            @endif
                        </div>

                        <!-- Info -->
                        <div class="flex-1 w-full text-center md:text-left">
                            <div class="flex flex-col md:flex-row md:items-center gap-2 mb-2">
                                <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-full self-center md:self-auto border border-indigo-100">Aktif</span>
                                <h4 class="text-2xl font-black text-slate-900 font-outfit">{{ $rental->motor->nama_motor }}</h4>
                            </div>
                            <p class="text-slate-400 text-sm font-mono font-bold">{{ $rental->motor->plat_nomor }}</p>
                            
                            <div class="mt-4 grid grid-cols-2 lg:grid-cols-3 gap-6">
                                <div>
                                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Tgl Sewa</p>
                                    <p class="text-sm font-bold text-slate-700">{{ \Carbon\Carbon::parse($rental->tanggal_sewa)->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Tgl Kembali</p>
                                    <p class="text-sm font-bold text-slate-700">{{ \Carbon\Carbon::parse($rental->tanggal_kembali)->format('d M Y') }}</p>
                                </div>
                                <div class="col-span-2 lg:col-span-1">
                                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Total Bayar</p>
                                    <p class="text-lg font-black text-indigo-600">Rp {{ number_format($rental->total_harga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action -->
                        <div class="shrink-0 w-full md:w-auto">
                            <a href="{{ route('customer.motors.show', $rental->motor->id) }}" class="flex items-center justify-center p-4 bg-slate-50 text-slate-400 rounded-2xl hover:bg-white hover:text-indigo-600 hover:shadow-lg transition-all duration-300 border border-transparent hover:border-indigo-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200">
                        <div class="mb-4 inline-flex p-6 bg-white rounded-full shadow-sm text-slate-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-900 mb-2">Tidak Ada Rental Aktif</h4>
                        <p class="text-slate-500 font-medium">Anda sedang tidak menyewa armada apa pun saat ini.</p>
                        <a href="{{ route('customer.motors.index') }}" class="mt-6 inline-block btn-premium px-8 py-3">Sewa Motor Sekarang</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
