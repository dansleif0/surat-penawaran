<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penawaran.app - Solusi Manajemen Penawaran, Proyek & Operasional Bisnis</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN with configuration -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#0f172a',
                        }
                    },
                    boxShadow: {
                        'glow': '0 0 40px -10px rgba(59, 130, 246, 0.3)',
                        'glow-emerald': '0 0 40px -10px rgba(16, 185, 129, 0.3)',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .gradient-text {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 50%, #4f46e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-pattern {
            background-color: #ffffff;
            background-image: radial-gradient(#e2e8f0 1.2px, transparent 1.2px), radial-gradient(#f1f5f9 1.2px, #ffffff 1.2px);
            background-size: 48px 48px;
            background-position: 0 0, 24px 24px;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    <!-- ================= NAVBAR ================= -->
    <header class="fixed top-0 inset-x-0 z-50 glass-nav border-b border-slate-200/80 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            
            <!-- Brand Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="h-11 w-11 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 p-2 flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform duration-200">
                    <img src="{{ asset('images/logo-app.png') }}" alt="Logo" class="h-full w-full object-contain brightness-0 invert">
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">
                        PENAWARAN<span class="text-blue-600">.APP</span>
                    </span>
                    <span class="text-[10px] uppercase font-bold tracking-widest text-slate-600">
                        Management System
                    </span>
                </div>
            </a>

            <!-- Nav Links Desktop -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="#alur-kerja" class="hover:text-blue-600 transition-colors">Alur Sistem</a>
                <a href="#fitur-utama" class="hover:text-blue-600 transition-colors">Fitur Unggulan</a>
                <a href="#peran-kolaborasi" class="hover:text-blue-600 transition-colors">Multi-Peran</a>
                <a href="#analisis-margin" class="hover:text-blue-600 transition-colors">Kontrol Margin</a>
            </nav>

            <!-- CTA Auth -->
            <div class="flex items-center gap-3">
                @if(Auth::check())
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-600/25 hover:shadow-lg transition-all duration-200 hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Ke Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-blue-600 text-white font-bold text-sm shadow-md shadow-slate-900/10 hover:shadow-blue-600/25 transition-all duration-200 hover:-translate-y-0.5">
                        <svg class="w-4 h-4 text-blue-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>Masuk ke Sistem</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- ================= HERO SECTION ================= -->
    <section class="relative pt-36 pb-20 md:pt-44 md:pb-32 overflow-hidden hero-pattern border-b border-slate-200/80">
        <!-- Glow Orbs Background -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[350px] bg-gradient-to-tr from-blue-300/30 to-indigo-300/20 blur-3xl pointer-events-none rounded-full"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <!-- Badge Pengumuman -->
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-50 border border-blue-200/80 text-blue-700 text-xs font-bold uppercase tracking-wider mb-8 shadow-xs">
                <span class="flex h-2 w-2 rounded-full bg-blue-600 animate-pulse"></span>
                <span>Sistem Terintegrasi Penawaran & Operasional Proyek</span>
            </div>

            <!-- Judul Utama -->
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-slate-900 leading-[1.15] max-w-5xl mx-auto">
                Kelola Penawaran, Margin Proyek & Logistik <br class="hidden sm:inline">
                <span class="gradient-text">Dalam Satu Alur Terintegrasi.</span>
            </h1>

            <!-- Subjudul Penjelas -->
            <p class="mt-6 text-lg sm:text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed font-normal">
                Platform terpusat untuk mempermudah kalkulasi penawaran resmi, memonitor realisasi modal dan laba bersih proyek, memvalidasi stok gudang, serta menerbitkan <strong class="text-slate-800 font-semibold">Invoice, Surat Jalan, dan BAST</strong> tanpa kerja ganda.
            </p>

            <!-- Tombol Aksi Hero -->
            <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                @if(Auth::check())
                    <a href="{{ route('dashboard') }}" 
                       class="px-8 py-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-base shadow-xl shadow-blue-600/30 hover:shadow-blue-600/50 hover:-translate-y-0.5 transition-all duration-200 flex items-center gap-3">
                        <span>Buka Dashboard Aplikasi</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="px-8 py-4 rounded-2xl bg-slate-900 hover:bg-blue-600 text-white font-extrabold text-base shadow-xl shadow-slate-900/20 hover:shadow-blue-600/30 hover:-translate-y-0.5 transition-all duration-200 flex items-center gap-3">
                        <span>Masuk ke Akun Anda</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    </a>
                @endif
                <a href="#alur-kerja" 
                   class="px-8 py-4 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 font-bold text-base border border-slate-200 shadow-sm hover:border-slate-300 transition-all duration-200 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Lihat Cara Kerja Sistem</span>
                </a>
            </div>

            <!-- Quick Metrics / Highlights -->
            <div class="mt-14 pt-8 border-t border-slate-200/80 max-w-4xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-6 text-left">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/70 border border-slate-100 shadow-xs">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center font-black">
                        ⚡
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase">Estimasi Cepat</p>
                        <p class="text-sm font-extrabold text-slate-900">Hitung Per m² & Produk</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/70 border border-slate-100 shadow-xs">
                    <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center font-black">
                        📈
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase">Kontrol Keuangan</p>
                        <p class="text-sm font-extrabold text-slate-900">Analisis Margin Laba</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/70 border border-slate-100 shadow-xs">
                    <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center font-black">
                        📦
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase">Proteksi Inventori</p>
                        <p class="text-sm font-extrabold text-slate-900">Validasi Stok Gudang</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/70 border border-slate-100 shadow-xs">
                    <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center font-black">
                        📄
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase">Output Dokumen</p>
                        <p class="text-sm font-extrabold text-slate-900">Invoice, Jalan & BAST</p>
                    </div>
                </div>
            </div>

            <!-- ================= INTERACTIVE PREVIEW MOCKUP ================= -->
            <div class="mt-16 max-w-5xl mx-auto">
                <div class="rounded-3xl p-3 sm:p-5 bg-gradient-to-b from-slate-200/70 via-slate-100 to-slate-200/50 border border-slate-300 shadow-2xl shadow-blue-900/10 backdrop-blur-md">
                    <!-- Browser Chrome Header Mockup -->
                    <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-md text-left">
                        
                        <!-- Window Titlebar -->
                        <div class="bg-slate-900 px-4 py-3 flex items-center justify-between border-b border-slate-800">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                                <span class="ml-2 text-xs font-mono font-medium text-slate-400">penawaran.app/recap/show/15</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                    ● Live System Preview
                                </span>
                            </div>
                        </div>

                        <!-- System UI Content Simulation -->
                        <div class="p-6 sm:p-8 bg-slate-50">
                            
                            <!-- Top Bar Mockup -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-blue-100 text-blue-700">Proyek Pengecatan</span>
                                        <span class="text-xs font-mono text-slate-600 font-semibold">ID Rekap #15</span>
                                    </div>
                                    <h3 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">
                                        PT. Pertamina Trans Kontinental
                                    </h3>
                                    <p class="text-xs text-slate-600 mt-0.5">Surat Penawaran: SP-2026/0160 • Pengecatan Exterior & Interior</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        Stok Terkonfirmasi
                                    </span>
                                </div>
                            </div>

                            <!-- Financial Cards Row Mockup -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600">Total Penawaran Klien (Omzet)</p>
                                    <p class="text-xl font-extrabold text-slate-900 mt-1 font-mono">Rp 215.278.020</p>
                                    <span class="inline-block mt-2 text-[10px] font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded">Sesuai penawaran disetujui</span>
                                </div>

                                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Realisasi Modal (Pengeluaran)</p>
                                    <p class="text-xl font-extrabold text-rose-600 mt-1 font-mono">Rp 16.400.000</p>
                                    <span class="inline-block mt-2 text-[10px] font-semibold text-rose-700 bg-rose-50 px-2 py-0.5 rounded">3 item belanja material & upah</span>
                                </div>

                                <div class="bg-emerald-50/70 p-4 rounded-2xl border border-emerald-200 shadow-xs">
                                    <div class="flex items-center justify-between">
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Net Profit (Laba Bersih)</p>
                                        <span class="text-[10px] font-black bg-emerald-600 text-white px-2 py-0.5 rounded-full uppercase">SURPLUS</span>
                                    </div>
                                    <p class="text-xl font-extrabold text-emerald-700 mt-1 font-mono">+Rp 198.878.020</p>
                                    <span class="inline-block mt-2 text-[10px] font-black text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">
                                        +92.4% dari total omzet
                                    </span>
                                </div>
                            </div>

                            <!-- Item List Mini Mockup -->
                            <div class="mt-6 bg-white rounded-2xl border border-slate-200 p-4 overflow-x-auto">
                                <div class="flex items-center justify-between mb-3 text-xs font-bold text-slate-700">
                                    <span>📦 Daftar Material Cat & Pengeluaran Terdaftar</span>
                                    <span class="text-blue-600 font-semibold">Stok Master Otomatis Terpotong</span>
                                </div>
                                <div class="space-y-2 text-xs">
                                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                        <div class="flex items-center gap-3">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <div>
                                                <p class="font-bold text-slate-800">Jotun Jotashield Extreme (Varian: 20L)</p>
                                                <p class="text-[11px] text-slate-600">Material Cat • Terdaftar di Master Data Gudang</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <span class="font-bold text-slate-700">Qty: 8 Pail</span>
                                            <span class="font-mono font-bold text-slate-900">Rp 12.000.000</span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700">Stok Cukup (Sisa: 42)</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                        <div class="flex items-center gap-3">
                                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                            <div>
                                                <p class="font-bold text-slate-800">Biaya Upah & Peralatan Tukang Aplikasi</p>
                                                <p class="text-[11px] text-slate-600">Kategori: Upah Kerja • Dokumen Operasional</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <span class="font-bold text-slate-700">Qty: 1 Paket</span>
                                            <span class="font-mono font-bold text-slate-900">Rp 4.400.000</span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700">Otomatis Terverifikasi</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ================= SECTION: ALUR KERJA SISTEM ================= -->
    <section id="alur-kerja" class="py-24 bg-white px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-blue-600 font-bold text-xs uppercase tracking-widest bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-200">
                    Alur Kerja Terpadu
                </span>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mt-4">
                    Bagaimana Sistem Bekerja Dari Awal Hingga Selesai
                </h2>
                <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                    Sistem ini menyederhanakan siklus pekerjaan proyek dan penjualan produk dalam 4 tahapan praktis yang saling terhubung otomatis tanpa input berulang.
                </p>
            </div>

            <!-- Steps Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                
                <!-- Step 1 -->
                <div class="relative flex flex-col p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-12 h-12 rounded-2xl bg-blue-600 text-white font-black text-lg flex items-center justify-center shadow-md shadow-blue-600/30">
                            01
                        </span>
                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full uppercase">
                            Quotation
                        </span>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-2 group-hover:text-blue-600 transition-colors">
                        Buat Surat Penawaran
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Pilih jenis penawaran: <strong class="text-slate-800">Proyek Pengecatan</strong> (kalkulasi luas m² & upah jasa) atau <strong class="text-slate-800">Penjualan Produk</strong> ritel. Cetak penawaran resmi dengan kop surat profesional.
                    </p>
                    <div class="mt-6 pt-4 border-t border-slate-200/60 text-xs font-medium text-slate-600 flex items-center gap-1.5">
                        <span class="text-emerald-500 font-bold">✓</span> Output PDF Surat Resmi Klien
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative flex flex-col p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-indigo-300 hover:shadow-xl hover:shadow-indigo-500/5 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-12 h-12 rounded-2xl bg-indigo-600 text-white font-black text-lg flex items-center justify-center shadow-md shadow-indigo-600/30">
                            02
                        </span>
                        <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full uppercase">
                            Margin Analysis
                        </span>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">
                        Rekapan Modal & Laba
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Catat realisasi pengeluaran riil: belanja material cat, material pendukung, dan ongkos tukang. Sistem otomatis menghitung <strong class="text-slate-800">Net Profit, Persentase Laba, dan Status Surplus</strong>.
                    </p>
                    <div class="mt-6 pt-4 border-t border-slate-200/60 text-xs font-medium text-slate-600 flex items-center gap-1.5">
                        <span class="text-emerald-500 font-bold">✓</span> Ekspor Laporan Excel & Word
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative flex flex-col p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-amber-300 hover:shadow-xl hover:shadow-amber-500/5 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-12 h-12 rounded-2xl bg-amber-500 text-white font-black text-lg flex items-center justify-center shadow-md shadow-amber-500/30">
                            03
                        </span>
                        <span class="text-xs font-bold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full uppercase">
                            Warehouse Check
                        </span>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-2 group-hover:text-amber-600 transition-colors">
                        Validasi Stok Gudang
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Staff Gudang meninjau produk yang dibutuhkan. Ketika dikonfirmasi, stok master otomatis berkurang. Jika stok tidak mencukupi, sistem <strong class="text-slate-800">memblokir konfirmasi</strong> untuk mencegah minus stok.
                    </p>
                    <div class="mt-6 pt-4 border-t border-slate-200/60 text-xs font-medium text-slate-600 flex items-center gap-1.5">
                        <span class="text-emerald-500 font-bold">✓</span> Notifikasi Inventori & Proteksi
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative flex flex-col p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-12 h-12 rounded-2xl bg-emerald-600 text-white font-black text-lg flex items-center justify-center shadow-md shadow-emerald-600/30">
                            04
                        </span>
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full uppercase">
                            Delivery & Billing
                        </span>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-2 group-hover:text-emerald-600 transition-colors">
                        Invoice, Surat Jalan & BAST
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Terbitkan tagihan resmi (Invoice), siapkan Surat Jalan pengiriman untuk Driver/Logistik, serta cetak Berita Acara Serah Terima (<strong class="text-slate-800">BAST</strong>) setelah pekerjaan proyek selesai.
                    </p>
                    <div class="mt-6 pt-4 border-t border-slate-200/60 text-xs font-medium text-slate-600 flex items-center gap-1.5">
                        <span class="text-emerald-500 font-bold">✓</span> Cetak Surat Jalan & BAST Lengkap
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ================= SECTION: FITUR UTAMA ================= -->
    <section id="fitur-utama" class="py-24 bg-slate-50 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-blue-600 font-bold text-xs uppercase tracking-widest bg-blue-100/70 px-3.5 py-1.5 rounded-full border border-blue-200">
                    Fitur & Kapabilitas
                </span>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mt-4">
                    Fitur Lengkap Untuk Kebutuhan Bisnis Anda
                </h2>
                <p class="mt-4 text-base sm:text-lg text-slate-600">
                    Dirancang spesifik untuk bisnis distributor cat, kontraktor pengecatan, dan pengadaan proyek yang membutuhkan kecepatan, kerapian data, dan akurasi keuangan.
                </p>
            </div>

            <!-- Grid 6 Fitur -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Card 1: Penawaran Fleksibel -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200 hover:border-blue-400 hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center mb-6 shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-3">Penawaran Proyek & Produk</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Mendukung pembuatan penawaran proyek pengecatan terperinci dengan hitungan per m², serta penawaran ritel produk satuan secara instan.
                    </p>
                    <ul class="mt-5 space-y-2 text-xs font-medium text-slate-600">
                        <li class="flex items-center gap-2">
                            <span class="text-blue-500 font-bold">•</span> Format PDF resmi dengan logo perusahaan
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-blue-500 font-bold">•</span> Kalkulasi otomatis luas dan volume cat
                        </li>
                    </ul>
                </div>

                <!-- Card 2: Analisis Margin Proyek -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200 hover:border-emerald-400 hover:shadow-xl hover:shadow-emerald-500/10 transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-6 shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-3">Analisis Margin & Realisasi Biaya</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Ketahui keuntungan bersih tiap proyek secara transparan. Bandingkan nilai penawaran klien dengan realisasi modal material dan upah tukang.
                    </p>
                    <ul class="mt-5 space-y-2 text-xs font-medium text-slate-600">
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-500 font-bold">•</span> Indikator Surplus / Defisit otomatis
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-500 font-bold">•</span> Ekspor rekapan proyek ke Excel & Word
                        </li>
                    </ul>
                </div>

                <!-- Card 3: Kontrol Stok Gudang -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200 hover:border-amber-400 hover:shadow-xl hover:shadow-amber-500/10 transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mb-6 shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-3">Sinkronisasi & Proteksi Stok</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Produk terdaftar otomatis tersinkron dengan stok inventori. Pemotongan stok hanya terjadi saat dikonfirmasi, dan sistem mencegah konfirmasi bila stok kurang.
                    </p>
                    <ul class="mt-5 space-y-2 text-xs font-medium text-slate-600">
                        <li class="flex items-center gap-2">
                            <span class="text-amber-500 font-bold">•</span> Auto-verifikasi untuk item upah / jasa
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-amber-500 font-bold">•</span> Peringatan dini kekurangan stok gudang
                        </li>
                    </ul>
                </div>

                <!-- Card 4: Invoice & Combine Invoice -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200 hover:border-indigo-400 hover:shadow-xl hover:shadow-indigo-500/10 transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-6 shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-3">Penerbitan Invoice Resmi</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Buat invoice tagihan langsung dari penawaran yang telah disetujui. Mendukung penggabungan (combine invoice) proyek dan produk dalam satu tagihan rapi.
                    </p>
                    <ul class="mt-5 space-y-2 text-xs font-medium text-slate-600">
                        <li class="flex items-center gap-2">
                            <span class="text-indigo-500 font-bold">•</span> Format faktur standar perpajakan / bisnis
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-indigo-500 font-bold">•</span> Pelacakan status pembayaran klien
                        </li>
                    </ul>
                </div>

                <!-- Card 5: Surat Jalan Pengiriman -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200 hover:border-sky-400 hover:shadow-xl hover:shadow-sky-500/10 transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center mb-6 shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-3">Surat Jalan & Logistik</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Cetak Surat Jalan resmi untuk pengiriman barang ke lokasi proyek atau alamat pelanggan dengan rincian kuantitas fisik dan kolom tanda tangan penerima.
                    </p>
                    <ul class="mt-5 space-y-2 text-xs font-medium text-slate-600">
                        <li class="flex items-center gap-2">
                            <span class="text-sky-500 font-bold">•</span> Alur persiapan invoice oleh driver & gudang
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-sky-500 font-bold">•</span> Legalitas pengiriman barang terjamin
                        </li>
                    </ul>
                </div>

                <!-- Card 6: BAST (Berita Acara Serah Terima) -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200 hover:border-teal-400 hover:shadow-xl hover:shadow-teal-500/10 transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-teal-100 text-teal-600 flex items-center justify-center mb-6 shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-3">Berita Acara Serah Terima (BAST)</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Tuntaskan proyek dengan dokumen formal Berita Acara Serah Terima pekerjaan (BAST). Lengkap dengan klausul garansi, nomor penawaran, dan pengesahan kedua pihak.
                    </p>
                    <ul class="mt-5 space-y-2 text-xs font-medium text-slate-600">
                        <li class="flex items-center gap-2">
                            <span class="text-teal-500 font-bold">•</span> Format standar pekerjaan konstruksi/proyek
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-teal-500 font-bold">•</span> Arsip digital histori BAST terpusat
                        </li>
                    </ul>
                </div>

            </div>

        </div>
    </section>

    <!-- ================= SECTION: MULTI-PERAN KOLABORASI ================= -->
    <section id="peran-kolaborasi" class="py-24 bg-white px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-blue-600 font-bold text-xs uppercase tracking-widest bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-200">
                    Kolaborasi Tim
                </span>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mt-4">
                    Satu Sistem, Akses Terarah Sesuai Peran
                </h2>
                <p class="mt-4 text-base sm:text-lg text-slate-600">
                    Setiap staf bekerja dengan wewenang yang jelas. Tidak ada tumpang tindih data, dan informasi sensitif tetap aman terlindungi.
                </p>
            </div>

            <!-- Role Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Role: Administrator -->
                <div class="relative rounded-3xl p-8 bg-slate-900 text-white shadow-xl flex flex-col justify-between overflow-hidden">
                    <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-blue-600/20 rounded-full blur-2xl pointer-events-none"></div>
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-xl mb-6 shadow-md shadow-blue-500/30">
                            👔
                        </div>
                        <span class="text-xs font-black uppercase tracking-wider text-blue-400">Pimpinan & Admin</span>
                        <h3 class="text-2xl font-black mt-1 mb-4">Administrator</h3>
                        <p class="text-slate-300 text-sm leading-relaxed mb-6">
                            Memiliki akses menyeluruh untuk mengontrol jalannya operasional bisnis dan analisis performa margin perusahaan.
                        </p>
                        
                        <div class="space-y-3 pt-6 border-t border-slate-800 text-xs font-medium text-slate-300">
                            <div class="flex items-center gap-2">
                                <span class="text-blue-400 font-bold">✓</span> Manajemen master harga & produk
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-blue-400 font-bold">✓</span> Buat & setujui penawaran proyek/produk
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-blue-400 font-bold">✓</span> Analisis margin laba & modal belanja
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-blue-400 font-bold">✓</span> Cetak Invoice, Surat Jalan, dan BAST
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 pt-4">
                        <span class="inline-block text-[11px] font-bold text-blue-300 bg-blue-900/50 px-3 py-1 rounded-full border border-blue-800">
                            Akses Kendali Penuh
                        </span>
                    </div>
                </div>

                <!-- Role: Staff Gudang -->
                <div class="relative rounded-3xl p-8 bg-slate-50 border border-slate-200 hover:border-amber-400 shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-xl mb-6 shadow-md shadow-amber-500/30">
                            🏬
                        </div>
                        <span class="text-xs font-black uppercase tracking-wider text-amber-600">Inventori & Logistik Fisik</span>
                        <h3 class="text-2xl font-black mt-1 mb-4 text-slate-900">Staff Gudang</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-6">
                            Bertanggung jawab atas ketersediaan fisik barang, memverifikasi kebutuhan material, dan mengonfirmasi pengeluaran stok.
                        </p>
                        
                        <div class="space-y-3 pt-6 border-t border-slate-200 text-xs font-medium text-slate-600">
                            <div class="flex items-center gap-2">
                                <span class="text-amber-500 font-bold">✓</span> Notifikasi barang rekapan yang perlu keluar
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-amber-500 font-bold">✓</span> Tombol konfirmasi potong stok terdaftar
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-amber-500 font-bold">✓</span> Pengecekan kecukupan stok inventori
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-amber-500 font-bold">✓</span> Konfirmasi persiapan barang invoice
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 pt-4">
                        <span class="inline-block text-[11px] font-bold text-amber-700 bg-amber-100 px-3 py-1 rounded-full border border-amber-200">
                            Fokus Validasi & Stok Barang
                        </span>
                    </div>
                </div>

                <!-- Role: Driver -->
                <div class="relative rounded-3xl p-8 bg-slate-50 border border-slate-200 hover:border-sky-400 shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-sky-500 text-white flex items-center justify-center font-bold text-xl mb-6 shadow-md shadow-sky-500/30">
                            🚚
                        </div>
                        <span class="text-xs font-black uppercase tracking-wider text-sky-600">Pengantaran Lapangan</span>
                        <h3 class="text-2xl font-black mt-1 mb-4 text-slate-900">Driver & Ekspedisi</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-6">
                            Memantau antrean pesanan yang siap dikirim, melihat rincian barang muatan, dan membawa Surat Jalan ke pelanggan.
                        </p>
                        
                        <div class="space-y-3 pt-6 border-t border-slate-200 text-xs font-medium text-slate-600">
                            <div class="flex items-center gap-2">
                                <span class="text-sky-500 font-bold">✓</span> Lihat invoice yang ditandai siap kirim
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-sky-500 font-bold">✓</span> Cetak Surat Jalan pengiriman barang
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-sky-500 font-bold">✓</span> Verifikasi alamat dan kontak penerima
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-sky-500 font-bold">✓</span> Konfirmasi serah terima pengiriman fisik
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 pt-4">
                        <span class="inline-block text-[11px] font-bold text-sky-700 bg-sky-100 px-3 py-1 rounded-full border border-sky-200">
                            Fokus Distribusi & Surat Jalan
                        </span>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ================= SECTION: DETAIL KONTROL MARGIN ================= -->
    <section id="analisis-margin" class="py-24 bg-slate-900 text-white px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <!-- Glow Backdrop -->
        <div class="absolute -right-40 -top-40 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-40 -bottom-40 w-96 h-96 bg-emerald-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-400 bg-emerald-950/60 px-3.5 py-1.5 rounded-full border border-emerald-800">
                        Keunggulan Finansial Proyek
                    </span>
                    <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight mt-4 text-white leading-tight">
                        Transparansi Biaya Nyata & <br class="hidden sm:inline">
                        <span class="text-emerald-400">Analisis Margin Tanpa Rumus Rumit.</span>
                    </h2>
                    <p class="mt-6 text-slate-300 text-base sm:text-lg leading-relaxed">
                        Seringkali proyek selesai namun pemilik bisnis bingung berapa keuntungan bersih yang sebenarnya didapat. Fitur Rekapan Proyek di Penawaran.app menjawab masalah ini secara tuntas:
                    </p>

                    <div class="mt-8 space-y-4">
                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-800/80 border border-slate-700/80">
                            <span class="text-emerald-400 text-lg font-black mt-0.5">01</span>
                            <div>
                                <h4 class="font-bold text-white text-base">Pencatatan Realisasi Modal Bertahap</h4>
                                <p class="text-slate-300 text-xs mt-1 leading-relaxed">Catat setiap pengeluaran material cat, pembelian bahan bangunan, hingga upah tukang per tanggal secara kronologis.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-800/80 border border-slate-700/80">
                            <span class="text-emerald-400 text-lg font-black mt-0.5">02</span>
                            <div>
                                <h4 class="font-bold text-white text-base">Kalkulasi Otomatis Net Profit & Persentase</h4>
                                <p class="text-slate-300 text-xs mt-1 leading-relaxed">Nilai penawaran awal klien langsung diselisihkan dengan modal riil. Ketahui status SURPLUS atau DEFISIT seketika.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-800/80 border border-slate-700/80">
                            <span class="text-emerald-400 text-lg font-black mt-0.5">03</span>
                            <div>
                                <h4 class="font-bold text-white text-base">Ekspor Fleksibel Sekali Klik</h4>
                                <p class="text-slate-300 text-xs mt-1 leading-relaxed">Download rekapan biaya ke format Microsoft Excel (.xls) dan Microsoft Word (.doc) untuk laporan rapat manajemen.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Graphic Showcase -->
                <div class="rounded-3xl p-6 sm:p-8 bg-slate-800 border border-slate-700 shadow-2xl">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-700 text-xs">
                        <span class="font-mono text-slate-400">Ringkasan Finansial Proyek</span>
                        <span class="px-2.5 py-0.5 rounded-full font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/40">
                            PROYEK SEHAT (SURPLUS)
                        </span>
                    </div>

                    <div class="py-6 space-y-5">
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-400 mb-1.5">
                                <span>Nilai Penawaran Disetujui</span>
                                <span class="font-mono text-white font-bold">Rp 215.278.020 (100%)</span>
                            </div>
                            <div class="w-full h-3 rounded-full bg-slate-700 overflow-hidden">
                                <div class="h-full bg-blue-500 rounded-full" style="width: 100%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-400 mb-1.5">
                                <span>Total Modal Pengeluaran (Cat & Upah)</span>
                                <span class="font-mono text-rose-400 font-bold">Rp 16.400.000 (7.6%)</span>
                            </div>
                            <div class="w-full h-3 rounded-full bg-slate-700 overflow-hidden">
                                <div class="h-full bg-rose-500 rounded-full" style="width: 7.6%"></div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-700">
                            <div class="flex justify-between text-xs font-semibold text-slate-400 mb-1.5">
                                <span class="text-emerald-400 font-bold">Estimasi Laba Bersih (Net Profit)</span>
                                <span class="font-mono text-emerald-400 font-black">+Rp 198.878.020 (92.4%)</span>
                            </div>
                            <div class="w-full h-4 rounded-full bg-slate-700 overflow-hidden p-0.5">
                                <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full" style="width: 92.4%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-4 rounded-2xl bg-slate-900/80 border border-slate-700/50 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-400">Status Validasi Fisik Gudang</p>
                            <p class="text-sm font-extrabold text-white mt-0.5">Semua Material Terpotong Sesuai Stok</p>
                        </div>
                        <span class="w-8 h-8 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold">
                            ✓
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= SECTION: CTA BANNER ================= -->
    <section class="py-20 bg-white px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto rounded-3xl bg-gradient-to-tr from-blue-700 via-blue-600 to-indigo-700 text-white p-8 sm:p-14 shadow-2xl shadow-blue-600/30 text-center relative overflow-hidden">
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="relative z-10 max-w-3xl mx-auto">
                <span class="px-4 py-1.5 rounded-full bg-white/15 text-white font-bold text-xs uppercase tracking-wider backdrop-blur-sm border border-white/20">
                    Mulai Sekarang
                </span>
                <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight mt-6">
                    Siap Mengoptimalkan Administrasi Bisnis Anda?
                </h2>
                <p class="mt-4 text-base sm:text-lg text-blue-100 leading-relaxed font-normal">
                    Tinggalkan cara manual yang lambat dan rawan selisih. Gunakan sistem terintegrasi untuk kalkulasi penawaran, kontrol margin, hingga serah terima pekerjaan.
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    @if(Auth::check())
                        <a href="{{ route('dashboard') }}" 
                           class="px-8 py-4 rounded-2xl bg-white hover:bg-slate-100 text-blue-700 font-extrabold text-base shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                            Masuk ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="px-8 py-4 rounded-2xl bg-white hover:bg-slate-100 text-blue-700 font-extrabold text-base shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                            Masuk ke Sistem Sekarang
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-slate-900 text-slate-400 py-16 px-4 sm:px-6 lg:px-8 border-t border-slate-800">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
            
            <!-- Col 1: Brand Info -->
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 text-white mb-4">
                    <div class="h-10 w-10 rounded-xl bg-blue-600 p-2 flex items-center justify-center">
                        <img src="{{ asset('images/logo-app.png') }}" alt="Logo" class="h-full w-full object-contain brightness-0 invert">
                    </div>
                    <span class="text-xl font-extrabold tracking-tight">PENAWARAN<span class="text-blue-500">.APP</span></span>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed max-w-md">
                    Sistem Manajemen Penawaran, Pengawasan Modal Proyek, Kontrol Stok Gudang, Penerbitan Invoice, Surat Jalan, dan Berita Acara Serah Terima (BAST) untuk efisiensi bisnis modern.
                </p>
                <p class="text-xs text-slate-400 mt-4">
                    Dikembangkan untuk akurasi data finansial dan kelancaran rantai operasional.
                </p>
            </div>

            <!-- Col 2: Navigasi Modul -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Modul Sistem</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#alur-kerja" class="hover:text-white transition-colors">Alur Penawaran</a></li>
                    <li><a href="#fitur-utama" class="hover:text-white transition-colors">Master Harga Produk</a></li>
                    <li><a href="#analisis-margin" class="hover:text-white transition-colors">Rekapan Margin Proyek</a></li>
                    <li><a href="#fitur-utama" class="hover:text-white transition-colors">Invoice & Surat Jalan</a></li>
                    <li><a href="#fitur-utama" class="hover:text-white transition-colors">Berita Acara (BAST)</a></li>
                </ul>
            </div>

            <!-- Col 3: Akses Pengguna -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Akses & Masuk</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Login Administrator</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Login Staff Gudang</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Login Driver / Logistik</a></li>
                    <li><a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Buka Dashboard Utama</a></li>
                </ul>
            </div>

        </div>

        <div class="max-w-7xl mx-auto pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p>&copy; 2026 Penawaran.app. Hak Cipta Dilindungi Undang-Undang.</p>
            <p class="text-slate-400 font-medium">Batam, Kepulauan Riau, Indonesia</p>
        </div>
    </footer>

</body>
</html>
