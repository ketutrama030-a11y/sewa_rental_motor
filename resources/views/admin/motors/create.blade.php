<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.motors.index') }}" class="p-2 bg-white rounded-xl shadow-sm hover:bg-slate-50 transition">
                <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h2 class="font-outfit text-2xl font-bold text-slate-900 leading-tight">
                {{ __('Tambah Armada Baru') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="card-premium p-8 md:p-10">
                <form action="{{ route('admin.motors.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        <!-- Nama Motor -->
                        <div class="col-span-full">
                            <label for="nama_motor" class="block text-sm font-bold text-slate-700 mb-2">Nama Motor</label>
                            <input type="text" name="nama_motor" id="nama_motor" value="{{ old('nama_motor') }}" required autofocus class="w-full px-4 py-3 bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl transition font-medium" placeholder="Contoh: Honda Vario 160">
                            <x-input-error :messages="$errors->get('nama_motor')" class="mt-2" />
                        </div>

                        <!-- Merk -->
                        <div>
                            <label for="merk" class="block text-sm font-bold text-slate-700 mb-2">Merk / Brand</label>
                            <input type="text" name="merk" id="merk" value="{{ old('merk') }}" required class="w-full px-4 py-3 bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl transition font-medium" placeholder="Contoh: Honda">
                            <x-input-error :messages="$errors->get('merk')" class="mt-2" />
                        </div>

                        <!-- Tahun -->
                        <div>
                            <label for="tahun" class="block text-sm font-bold text-slate-700 mb-2">Tahun Produksi</label>
                            <input type="number" name="tahun" id="tahun" value="{{ old('tahun') }}" required class="w-full px-4 py-3 bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl transition font-medium" placeholder="2023">
                            <x-input-error :messages="$errors->get('tahun')" class="mt-2" />
                        </div>

                        <!-- Plat Nomor -->
                        <div>
                            <label for="plat_nomor" class="block text-sm font-bold text-slate-700 mb-2">Nomor Polisi (Plat)</label>
                            <input type="text" name="plat_nomor" id="plat_nomor" value="{{ old('plat_nomor') }}" required class="w-full px-4 py-3 bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl transition font-medium font-mono uppercase" placeholder="B 1234 ABC">
                            <x-input-error :messages="$errors->get('plat_nomor')" class="mt-2" />
                        </div>

                        <!-- Harga Sewa -->
                        <div>
                            <label for="harga_sewa_per_hari" class="block text-sm font-bold text-slate-700 mb-2">Harga Sewa / Hari (Rp)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 font-bold">Rp</span>
                                <input type="number" name="harga_sewa_per_hari" id="harga_sewa_per_hari" value="{{ old('harga_sewa_per_hari') }}" required class="w-full pl-12 pr-4 py-3 bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl transition font-medium" placeholder="100000">
                            </div>
                            <x-input-error :messages="$errors->get('harga_sewa_per_hari')" class="mt-2" />
                        </div>

                        <!-- Foto -->
                        <div class="col-span-full">
                            <label for="foto_motor" class="block text-sm font-bold text-slate-700 mb-2">Foto Motor</label>
                            <input type="file" name="foto_motor" id="foto_motor" class="w-full px-4 py-3 bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl transition font-medium file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                            <p class="mt-2 text-xs text-slate-400 font-medium">Format: PNG, JPG, WEBP. Maksimal 2MB.</p>
                            <x-input-error :messages="$errors->get('foto_motor')" class="mt-2" />
                        </div>

                        <!-- Deskripsi -->
                        <div class="col-span-full">
                            <label for="deskripsi" class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Pelengkap</label>
                            <textarea id="deskripsi" name="deskripsi" rows="4" class="w-full px-4 py-3 bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl transition font-medium" placeholder="Informasi tambahan mengenai kondisi motor...">{{ old('deskripsi') }}</textarea>
                            <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-4">
                        <a href="{{ route('admin.motors.index') }}" class="px-6 py-3 text-slate-500 font-bold hover:text-slate-700 transition">Batal</a>
                        <button type="submit" class="btn-premium px-10">
                            Simpan Data Armada
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
