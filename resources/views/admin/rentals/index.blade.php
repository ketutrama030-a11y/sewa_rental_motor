<x-app-layout>
    <x-slot name="header">
        <h2 class="font-outfit text-2xl font-bold text-slate-900 leading-tight">
            {{ __('Data Penyewaan Armada') }}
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

            <div class="card-premium overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Penyewa</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Armada</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Periode Sewa</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Total Bayar</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase tracking-widest">Operasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($rentals as $rental)
                            <tr class="hover:bg-slate-50/50 transition duration-300">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold">
                                            {{ substr($rental->user->name, 0, 1) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-slate-900">{{ $rental->user->name }}</div>
                                            <div class="text-xs text-slate-500">{{ $rental->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-sm font-bold text-slate-800">{{ $rental->motor->nama_motor }}</div>
                                    <div class="text-xs text-slate-500">{{ $rental->motor->plat_nomor }}</div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex flex-col text-xs space-y-1">
                                        <span class="px-2 py-0.5 bg-slate-100 rounded text-slate-600 font-bold border border-slate-200">Mulai: {{ \Carbon\Carbon::parse($rental->tanggal_sewa)->format('d M Y') }}</span>
                                        <span class="px-2 py-0.5 bg-indigo-50 rounded text-indigo-600 font-bold border border-indigo-100">Selesai: {{ \Carbon\Carbon::parse($rental->tanggal_kembali)->format('d M Y') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap font-black text-indigo-600">
                                    Rp {{ number_format($rental->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    @if($rental->status == 'ongoing')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-2"></span> Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> Kembali
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-center">
                                    @if($rental->status == 'ongoing')
                                        <form action="{{ route('admin.rentals.return', $rental->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian motor?')">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl hover:bg-emerald-700 transition shadow-lg shadow-emerald-100">
                                                Sudah Kembali
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs font-bold text-slate-400">Arsip Selesai</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500 italic font-medium">Belum ada data penyewaan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($rentals->hasPages())
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                    {{ $rentals->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
