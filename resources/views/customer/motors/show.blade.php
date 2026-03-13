<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('customer.motors.index') }}" class="p-2 bg-white rounded-xl shadow-sm hover:bg-slate-50 transition border border-slate-100">
                <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h2 class="font-outfit text-2xl font-bold text-slate-900 leading-tight">
                Detail <span class="gradient-text">Armada</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="mb-8 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-700 rounded-r-xl font-medium flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-2xl shadow-slate-200/60 border border-slate-100">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                    <!-- Visual Side -->
                    <div class="lg:col-span-7 bg-slate-50 p-8 lg:p-12 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-indigo-50/50 via-transparent to-transparent opacity-60"></div>
                        
                        @if($motor->foto_motor)
                            <div class="relative z-10 transform transition-transform duration-700 hover:scale-105">
                                <img src="{{ asset('storage/' . $motor->foto_motor) }}" alt="{{ $motor->nama_motor }}" class="max-w-full h-auto rounded-[2rem] shadow-2xl">
                                <div class="absolute -bottom-6 -right-6 h-24 w-24 bg-white rounded-3xl shadow-xl flex flex-col items-center justify-center p-2 hidden sm:flex">
                                    <span class="text-[10px] text-slate-400 font-black uppercase tracking-tighter">Rating</span>
                                    <div class="flex text-amber-400">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    </div>
                                    <span class="text-sm font-black text-slate-800 mt-1">4.9/5</span>
                                </div>
                            </div>
                        @else
                            <div class="text-slate-300 text-center relative z-10">
                                <svg class="h-48 w-48 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                <p class="text-xs font-black uppercase tracking-widest">Image Unavailable</p>
                            </div>
                        @endif
                    </div>

                    <!-- Content Side -->
                    <div class="lg:col-span-5 p-8 lg:p-12">
                        <div class="mb-10">
                            <div class="flex items-center space-x-2 mb-4">
                                <span class="px-4 py-1.5 bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-indigo-100">{{ $motor->merk }}</span>
                                @if($motor->status == 'available')
                                    <span class="px-4 py-1.5 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-emerald-100">Tersedia</span>
                                @else
                                    <span class="px-4 py-1.5 bg-rose-50 text-rose-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-rose-100">Disewa</span>
                                @endif
                            </div>
                            <h1 class="text-4xl lg:text-5xl font-black text-slate-900 font-outfit leading-tight mb-4">{{ $motor->nama_motor }}</h1>
                            <div class="flex items-center space-x-6">
                                <div class="flex flex-col">
                                    <span class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Tahun</span>
                                    <span class="text-lg font-bold text-slate-700">{{ $motor->tahun }}</span>
                                </div>
                                <div class="w-px h-8 bg-slate-100"></div>
                                <div class="flex flex-col">
                                    <span class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Unit</span>
                                    <span class="text-lg font-mono font-bold text-indigo-600 uppercase">{{ $motor->plat_nomor }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-8 bg-indigo-600 rounded-[2rem] shadow-xl shadow-indigo-100 mb-10 relative overflow-hidden group">
                            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                            <span class="text-[10px] text-indigo-200 font-black uppercase tracking-widest">Tarif Sewa Harian</span>
                            <div class="flex items-baseline mt-1 text-white">
                                <span class="text-4xl font-black">Rp {{ number_format($motor->harga_sewa_per_hari, 0, ',', '.') }}</span>
                                <span class="text-indigo-200 ml-2 font-bold uppercase text-xs tracking-widest">/ hari</span>
                            </div>
                        </div>

                        <div class="mb-10">
                            <h4 class="text-[10px] text-slate-400 font-black uppercase tracking-widest mb-3">Deskripsi Produk</h4>
                            <p class="text-slate-500 font-medium leading-relaxed italic text-sm">
                                "{{ $motor->deskripsi ?: 'Armada pilihan dengan kenyamanan ekstra dan performa mesin yang handal untuk menunjang aktivitas harian maupun liburan Anda.' }}"
                            </p>
                        </div>

                        <!-- Booking Block -->
                        <div class="pt-8 border-t border-slate-100">
                            @if($motor->status == 'available')
                                <form action="{{ route('customer.rentals.store') }}" method="POST" class="space-y-6">
                                    @csrf
                                    <input type="hidden" name="motor_id" value="{{ $motor->id }}">
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="space-y-2">
                                            <label for="tanggal_sewa" class="block text-[10px] text-slate-400 font-black uppercase tracking-widest">Tgl Mulai</label>
                                            <input type="date" id="tanggal_sewa" name="tanggal_sewa" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 rounded-2xl transition font-medium text-slate-700">
                                            <x-input-error :messages="$errors->get('tanggal_sewa')" />
                                        </div>
                                        <div class="space-y-2">
                                            <label for="tanggal_kembali" class="block text-[10px] text-slate-400 font-black uppercase tracking-widest">Tgl Kembali</label>
                                            <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ date('Y-m-d', strtotime('+1 day')) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full px-4 py-3 bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 rounded-2xl transition font-medium text-slate-700">
                                            <x-input-error :messages="$errors->get('tanggal_kembali')" />
                                        </div>
                                    </div>

                                    <button type="submit" class="w-full btn-premium py-5 flex items-center justify-center space-x-3 text-lg">
                                        <span>Konfirmasi Pesanan</span>
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                    </button>
                                </form>
                            @else
                                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 text-center">
                                    <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <h5 class="font-bold text-slate-900 mb-1">Armada Sedang Tidak Tersedia</h5>
                                    <p class="text-sm text-slate-500 font-medium">Motor ini sedang dalam masa penyewaan. Silakan cek kembali dalam beberapa hari atau cari armada lain.</p>
                                    <a href="{{ route('customer.motors.index') }}" class="mt-4 inline-block font-black text-xs uppercase tracking-widest text-indigo-600 hover:text-indigo-700 transition">Cari Motor Lainnya →</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
