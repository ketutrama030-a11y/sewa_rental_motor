<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="font-outfit text-3xl font-extrabold text-slate-900 leading-tight">
                    Katalog <span class="gradient-text">Armada</span>
                </h2>
                <p class="text-slate-500 font-medium mt-1">Pilih motor impian Anda untuk petualangan hari ini</p>
            </div>
            
            <!-- Modern Search Bar -->
            <div class="w-full md:w-96">
                <form action="{{ route('customer.motors.index') }}" method="GET" class="relative group">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Vario, Beat, atau Brand..." class="w-full pl-12 pr-4 py-3 bg-white border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 rounded-2xl transition-all shadow-sm font-medium text-slate-700">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    @if(request('search'))
                        <a href="{{ route('customer.motors.index') }}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Motor Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($motors as $motor)
                    <div class="group bg-white rounded-[2rem] overflow-hidden shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col transition-all duration-500 hover:-translate-y-3 hover:shadow-2xl hover:shadow-indigo-500/10">
                        <!-- Image Container -->
                        <div class="relative h-64 overflow-hidden">
                            @if($motor->foto_motor)
                                <img src="{{ asset('storage/' . $motor->foto_motor) }}" alt="{{ $motor->nama_motor }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div class="w-full h-full bg-slate-50 flex flex-col items-center justify-center text-slate-300">
                                    <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    <span class="text-xs font-bold tracking-widest uppercase">No Image</span>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span class="px-4 py-1.5 bg-white/90 backdrop-blur-md text-indigo-600 text-xs font-black uppercase tracking-widest rounded-full shadow-sm">
                                    {{ $motor->merk }}
                                </span>
                            </div>
                            <!-- Availability Overlay -->
                            <div class="absolute bottom-4 right-4">
                                @if($motor->status == 'available')
                                    <span class="px-4 py-1.5 bg-emerald-500 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-emerald-500/30">Tersedia</span>
                                @else
                                    <span class="px-4 py-1.5 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg">Sedang Disewa</span>
                                @endif
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-8 flex-1 flex flex-col">
                            <div class="mb-4">
                                <h3 class="text-2xl font-black text-slate-900 font-outfit mb-1 group-hover:text-indigo-600 transition-colors">{{ $motor->nama_motor }}</h3>
                                <div class="flex items-center text-slate-500 text-sm font-bold">
                                    <svg class="w-4 h-4 mr-1 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"/></svg>
                                    Tahun {{ $motor->tahun }}
                                </div>
                            </div>
                            
                            <p class="text-slate-500 text-sm leading-relaxed mb-6 line-clamp-2 font-medium italic">
                                {{ $motor->deskripsi ?: 'Nikmati kenyamanan dan performa terbaik dengan armada ' . $motor->nama_motor . ' kami.' }}
                            </p>

                            <div class="mt-auto pt-6 border-t border-slate-100 flex justify-between items-center">
                                <div>
                                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Harga Sewa</p>
                                    <p class="text-2xl font-black text-indigo-600">Rp {{ number_format($motor->harga_sewa_per_hari, 0, ',', '.') }}<span class="text-xs text-slate-400 font-bold ml-1">/hari</span></p>
                                </div>
                                <a href="{{ route('customer.motors.show', $motor->id) }}" class="inline-flex items-center justify-center p-3.5 bg-slate-900 text-white rounded-2xl hover:bg-indigo-600 transition-all duration-300 transform group-hover:scale-110 shadow-lg shadow-slate-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200">
                        <div class="mb-4 inline-flex p-6 bg-white rounded-full shadow-sm text-slate-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-900 mb-2">Motor Tidak Ditemukan</h4>
                        <p class="text-slate-500 font-medium">Maaf, armada yang Anda cari belum tersedia saat ini.</p>
                        <a href="{{ route('customer.motors.index') }}" class="mt-6 inline-block font-bold text-indigo-600 hover:underline">Lihat Semua Armada</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($motors->hasPages())
                <div class="mt-12">
                    {{ $motors->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
