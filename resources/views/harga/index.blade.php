@extends('layouts.app')

@section('content')
<div class="container mx-auto my-12 px-4">
    <div class="max-w-7xl mx-auto"> {{-- Diperlebar ke max-w-7xl agar tabel pas di layar tanpa perlu digulir samping --}}

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Daftar Harga Produk & Jasa
                </h1>
                <p class="text-sm text-gray-500 mt-1">Kelola data harga, kriteria, brand, dan hasil akhir produk/jasa.</p>
            </div>
            <a href="{{ url('/daftar-harga/tambah') }}" class="bg-gray-800 text-white font-bold py-2.5 px-4 rounded-xl hover:bg-gray-700 transition ease-in-out duration-150 shadow-sm flex items-center gap-2 self-start sm:self-auto cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Baru</span>
            </a>
        </div>

        {{-- Flash Message --}}
        @if (session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 mb-6 rounded-r-xl shadow-xs flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span class="text-sm font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-xl shadow-xs flex items-center gap-2.5">
                <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                <span class="text-sm font-semibold">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Kartu Pencarian & Filter Dropdown --}}
        <div class="bg-white shadow-sm border border-gray-200 rounded-2xl p-5 mb-6">
            <form action="{{ route('harga.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    {{-- Kolom Pencarian --}}
                    <div>
                        <label for="search" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Pencarian</label>
                        <div class="relative">
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari produk / brand..." class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition-colors">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Dropdown Filter Kriteria --}}
                    <div>
                        <label for="kriteria" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Filter Kriteria</label>
                        <select name="kriteria" id="kriteria" onchange="this.form.submit()" class="w-full py-2 px-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition-colors bg-white">
                            <option value="">Semua Kriteria</option>
                            @foreach($kriteriaOptions as $opt)
                                <option value="{{ $opt }}" {{ request('kriteria') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Filter Nama Brand --}}
                    <div>
                        <label for="brand" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Filter Nama Brand</label>
                        <select name="brand" id="brand" onchange="this.form.submit()" class="w-full py-2 px-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition-colors bg-white">
                            <option value="">Semua Brand</option>
                            @foreach($brandOptions as $opt)
                                <option value="{{ $opt }}" {{ request('brand') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Filter Hasil Akhir --}}
                    <div>
                        <label for="hasil_akhir" class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Filter Hasil Akhir</label>
                        <select name="hasil_akhir" id="hasil_akhir" onchange="this.form.submit()" class="w-full py-2 px-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition-colors bg-white">
                            <option value="">Semua Hasil Akhir</option>
                            @foreach($hasilAkhirOptions as $opt)
                                <option value="{{ $opt }}" {{ request('hasil_akhir') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Action Buttons & Result Counter --}}
                <div class="flex flex-col sm:flex-row items-center justify-between pt-3 border-t border-gray-100 gap-3">
                    <div class="text-xs text-gray-500 font-medium">
                        Menampilkan <span class="font-bold text-gray-800">{{ $products->count() }}</span> data produk
                        @if(request('search') || request('kriteria') || request('brand') || request('hasil_akhir'))
                            <span class="italic text-blue-600">(dengan filter aktif)</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        @if(request('search') || request('kriteria') || request('brand') || request('hasil_akhir'))
                            <a href="{{ route('harga.index') }}" class="px-3 py-1.5 text-xs font-semibold text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors border border-red-200">
                                Reset Filter
                            </a>
                        @endif
                        <button type="submit" class="px-4 py-1.5 bg-gray-800 hover:bg-gray-700 text-white text-xs font-bold rounded-lg shadow-sm transition-colors flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            <span>Cari / Terapkan</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Tabel Data Harga (Kolom dibuat lebih berdekatan dan pas tanpa scroll samping) --}}
        <div class="bg-white shadow-md rounded-2xl overflow-visible border border-gray-200">
            <div class="overflow-x-auto min-h-[380px] pb-24">
                <table class="w-full text-xs sm:text-sm text-left text-gray-700 border-collapse">
                    <thead class="text-xs text-white uppercase bg-gray-800 border-b border-gray-700">
                        <tr>
                            <th scope="col" class="py-3 px-3.5 font-bold tracking-wider">
                                Nama Produk
                            </th>
                            <th scope="col" class="py-3 px-3 font-bold tracking-wider whitespace-nowrap">
                                Nama Brand
                            </th>
                            <th scope="col" class="py-3 px-3 font-bold tracking-wider text-center whitespace-nowrap">
                                Kriteria
                            </th>
                            <th scope="col" class="py-3 px-3 font-bold tracking-wider text-center whitespace-nowrap">
                                Hasil Akhir
                            </th>
                            <th scope="col" class="py-3 px-3 font-bold tracking-wider">
                                Pilihan Ukuran
                            </th>
                            <th scope="col" class="py-3 px-3 font-bold tracking-wider text-center whitespace-nowrap">
                                Total Stok
                            </th>
                            <th scope="col" class="py-3 px-3.5 font-bold tracking-wider text-right whitespace-nowrap">
                                Harga
                            </th>
                            <th scope="col" class="py-3 px-3 font-bold tracking-wider text-center whitespace-nowrap w-24">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($products as $product)
                        <tr class="bg-white hover:bg-slate-50/70 transition-colors">
                            {{-- 1. Nama Produk --}}
                            <td class="py-3 px-3.5 font-bold text-gray-900 leading-snug">
                                <div>{{ $product->nama_produk }}</div>
                                @if(!empty($product->edited_at))
                                    <span class="mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap" title="Terakhir diedit pada {{ \Carbon\Carbon::parse($product->edited_at)->format('d M Y H:i') }}">
                                        ✏️ Diedit {{ \Carbon\Carbon::parse($product->edited_at)->format('d M Y') }}
                                    </span>
                                @endif
                            </td>

                            {{-- 2. Nama Brand --}}
                            <td class="py-3 px-3 font-medium text-gray-700 whitespace-nowrap">
                                {{ $product->performa }}
                            </td>

                            {{-- 3. Kriteria --}}
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                @if(strtolower($product->kriteria) == 'exterior')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        Exterior
                                    </span>
                                @elseif(strtolower($product->kriteria) == 'interior')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        Interior
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-gray-100 text-gray-700 border border-gray-200">
                                        {{ $product->kriteria ?? '-' }}
                                    </span>
                                @endif
                            </td>

                            {{-- 4. Hasil Akhir --}}
                            <td class="py-3 px-3 text-center whitespace-nowrap text-xs text-gray-600 font-medium">
                                {{ $product->hasil_akhir ?? '-' }}
                            </td>

                            {{-- 5. Pilihan Ukuran --}}
                            <td class="py-3 px-3">
                                @php
                                    $sizeVariants = $product->variants->filter(fn($v) => !empty($v->ukuran));
                                @endphp
                                @if($sizeVariants->count() > 0)
                                    <div class="flex flex-wrap gap-1 max-w-[200px]">
                                        @foreach($sizeVariants as $v)
                                            <span class="inline-flex items-center gap-1 bg-slate-50 text-slate-700 border border-slate-200 text-[11px] font-semibold px-1.5 py-0.5 rounded shadow-2xs" title="Ukuran {{ $v->ukuran }} - Stok: {{ $v->stok }}">
                                                <span>{{ $v->ukuran }}</span>
                                                <span class="text-[9px] bg-slate-200/90 text-slate-800 px-1 rounded font-bold">{{ $v->stok }}</span>
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs italic">Umum (Stok: {{ $product->stok }})</span>
                                @endif
                            </td>

                            {{-- 6. Total Stok --}}
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                @if($product->stok > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shadow-2xs">
                                        {{ $product->stok }} Unit
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                        0 Unit
                                    </span>
                                @endif
                            </td>

                            {{-- 7. Harga --}}
                            <td class="py-3 px-3.5 font-bold text-right whitespace-nowrap text-gray-900">
                                @php
                                    $minHarga = $product->variants->min('harga') ?? $product->harga;
                                    $maxHarga = $product->variants->max('harga') ?? $product->harga;
                                @endphp
                                @if($minHarga != $maxHarga)
                                    <span class="font-mono text-xs sm:text-sm">Rp {{ number_format($minHarga, 0, ',', '.') }} - {{ number_format($maxHarga, 0, ',', '.') }}</span>
                                @else
                                    <span class="font-mono text-xs sm:text-sm">Rp {{ number_format($minHarga, 0, ',', '.') }}</span>
                                @endif
                                <span class="text-gray-400 font-normal text-[11px]">/m²</span>
                            </td>

                            {{-- 8. Action (Tombol Option Dropdown) --}}
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <div x-data="{ open: false }" class="relative inline-block text-left" @click.away="open = false">
                                    <button @click="open = !open" 
                                            type="button" 
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 text-xs font-bold text-gray-700 shadow-2xs hover:border-gray-400 transition-all cursor-pointer">
                                        <span>Option</span>
                                        <svg class="w-3.5 h-3.5 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    <div x-show="open"
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="origin-top-right absolute right-0 mt-1.5 w-36 rounded-xl shadow-xl bg-white border border-gray-200/90 py-1 z-50 text-left divide-y divide-gray-100"
                                         style="display: none;">
                                        
                                        <div class="py-1">
                                            <a href="{{ route('harga.edit', $product->id) }}" class="flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                                <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                <span>Edit Data</span>
                                            </a>
                                        </div>

                                        <div class="py-1">
                                            <form action="{{ route('harga.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data produk ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors text-left cursor-pointer">
                                                    <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    <p class="text-base font-semibold text-gray-700">Data tidak ditemukan</p>
                                    <p class="text-xs text-gray-500">Coba ubah kata kunci pencarian atau sesuaikan opsi filter dropdown Anda.</p>
                                    @if(request('search') || request('kriteria') || request('brand') || request('hasil_akhir'))
                                        <a href="{{ route('harga.index') }}" class="mt-2 text-xs text-blue-600 font-semibold hover:underline">
                                            Bersihkan Semua Filter
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection