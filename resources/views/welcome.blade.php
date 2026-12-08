<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InvenSpace - Kelola Inventaris Lebih Cerdas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans overflow-x-hidden">

    {{-- Navbar --}}
    <nav class="fixed w-full top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logoapp.png') }}" alt="Logo" class="h-8 w-auto object-contain">
                    <span class="text-xl font-bold text-slate-900">InvenSpace</span>
                </div>
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                    <a href="#fitur" class="hover:text-indigo-600 transition-colors">Fitur</a>
                    <a href="#harga" class="hover:text-indigo-600 transition-colors">Harga</a>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/preview') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition-colors">Ke Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:block px-4 py-2 text-sm font-medium text-slate-700 hover:text-indigo-600 transition-colors">Masuk</a>
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-500/30">Daftar Gratis</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="pt-32 pb-20 lg:pt-40 lg:pb-28 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        {{-- Background Blur --}}
        <div class="absolute top-0 right-0 -mr-40 -mt-40 w-96 h-96 rounded-full bg-indigo-100 blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 left-0 -ml-40 -mb-40 w-96 h-96 rounded-full bg-blue-100 blur-3xl opacity-50"></div>

        <div class="max-w-7xl mx-auto relative z-10 text-center">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight mb-6">
                Kelola Inventaris Sekolah <br class="hidden sm:block" />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-blue-500">Lebih Cerdas & Terpadu</span>
            </h1>
            <p class="mt-4 text-lg sm:text-xl text-slate-600 max-w-2xl mx-auto mb-10">
                Pantau stok barang, ajukan peminjaman, dan tangani komplain dalam satu platform. Tidak perlu lagi catat manual di buku!
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('login') }}" class="px-8 py-4 rounded-xl bg-indigo-600 text-white text-base font-semibold hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-500/30 transform hover:-translate-y-1">
                    Mulai Gunakan Sekarang
                </a>
                <a href="#fitur" class="px-8 py-4 rounded-xl bg-white text-slate-700 border border-slate-200 text-base font-semibold hover:bg-slate-50 transition-all">
                    Lihat Fitur
                </a>
            </div>

            {{-- Mockup Dashboard (Placeholder) --}}
            <div class="rounded-xl border border-slate-100 bg-slate-50 overflow-hidden aspect-video flex items-center justify-center relative p-2">
    {{-- Perhatikan perubahannya: object-cover menjadi object-contain --}}
    <img src="{{ asset('images/image.png') }}" class="w-full h-full object-contain rounded-lg shadow-sm" alt="Dashboard Preview" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="hidden flex-col items-center text-slate-400">
                        <x-icon name="dashboard" class="w-16 h-16 mb-4 opacity-50" />
                        <span class="text-sm font-medium">Screenshot Dashboard InvenSpace</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur Section --}}
    <section id="fitur" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Fitur Unggulan</h2>
                <p class="text-slate-600 max-w-2xl mx-auto">Semua yang kamu butuhkan untuk mengelola inventaris sekolah dengan efisien.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Fitur 1 --}}
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:border-indigo-100 hover:shadow-lg transition-all group">
                    <div class="w-14 h-14 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <x-icon name="box" class="w-7 h-7" />
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Manajemen Barang</h3>
                    <p class="text-slate-600 leading-relaxed">Catat dan pantau seluruh stok barang mulai dari elektronik, lab, hingga furnitur dengan mudah.</p>
                </div>

                {{-- Fitur 2 --}}
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:border-indigo-100 hover:shadow-lg transition-all group">
                    <div class="w-14 h-14 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <x-icon name="arrow-right" class="w-7 h-7" />
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Peminjaman Cepat</h3>
                    <p class="text-slate-600 leading-relaxed">Siswa dapat mengajukan pinjaman secara digital, dan Guru dapat menyetujuinya dalam satu klik.</p>
                </div>

                {{-- Fitur 3 --}}
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:border-indigo-100 hover:shadow-lg transition-all group">
                    <div class="w-14 h-14 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <x-icon name="exclamation" class="w-7 h-7" />
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Laporan Komplain</h3>
                    <p class="text-slate-600 leading-relaxed">Laporkan barang yang rusak atau hilang langsung melalui sistem agar cepat ditangani.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Pricing / Harga Section --}}
    <section id="harga" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Pilih Paket Langganan</h2>
                <p class="text-slate-600 max-w-2xl mx-auto">Investasi kecil untuk efisiensi pengelolaan inventaris sekolah yang lebih besar.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                {{-- Paket Bulanan --}}
                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm hover:shadow-xl transition-shadow flex flex-col">
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Paket Bulanan</h3>
                    <p class="text-slate-500 text-sm mb-6">Cocok untuk mencoba sistem tanpa komitmen jangka panjang.</p>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold text-slate-900">Rp150.000</span>
                        <span class="text-slate-500">/user/bln</span>
                    </div>
                    <ul class="space-y-4 mb-8 flex-1">
                        <li class="flex items-center gap-3 text-sm text-slate-700"><x-icon name="check" class="w-5 h-5 text-indigo-600" /> Akses semua fitur InvenSpace</li>
                        <li class="flex items-center gap-3 text-sm text-slate-700"><x-icon name="check" class="w-5 h-5 text-indigo-600" /> Biaya operasional: Rp5.000.000/bln</li>
                        <li class="flex items-center gap-3 text-sm text-slate-700"><x-icon name="check" class="w-5 h-5 text-indigo-600" /> Dukungan via Email</li>
                    </ul>
                    <a href="{{ route('login') }}" class="w-full py-3 rounded-xl bg-slate-100 text-slate-900 font-semibold text-center hover:bg-slate-200 transition-colors">Pilih Paket</a>
                </div>

                {{-- Paket Tahunan --}}
                <div class="bg-gradient-to-br from-indigo-600 to-blue-700 rounded-3xl p-8 border border-indigo-500 shadow-xl relative transform md:-translate-y-4 flex flex-col overflow-hidden">
                    <div class="absolute top-0 right-0 bg-yellow-400 text-yellow-900 text-xs font-bold px-4 py-1 rounded-bl-lg">PALING HEMAT</div>
                    <h3 class="text-xl font-bold text-white mb-2">Paket Tahunan</h3>
                    <p class="text-indigo-100 text-sm mb-6">Pilihan terbaik untuk sekolah dengan kebutuhan inventaris tinggi.</p>
                    <div class="mb-6">
                        <span class="text-4xl font-extrabold text-white">Rp1.650.000</span>
                        <span class="text-indigo-200">/user/thn</span>
                    </div>
                    <ul class="space-y-4 mb-8 flex-1">
                        <li class="flex items-center gap-3 text-sm text-white"><x-icon name="check" class="w-5 h-5 text-yellow-400" /> Akses semua fitur InvenSpace</li>
                        <li class="flex items-center gap-3 text-sm text-white"><x-icon name="check" class="w-5 h-5 text-yellow-400" /> Biaya operasional: Rp58.500.000/thn</li>
                        <li class="flex items-center gap-3 text-sm text-white"><x-icon name="check" class="w-5 h-5 text-yellow-400" /> Prioritas Dukungan 24/7</li>
                    </ul>
                    <a href="{{ route('login') }}" class="w-full py-3 rounded-xl bg-white text-indigo-700 font-semibold text-center hover:bg-slate-50 transition-colors shadow-lg">Pilih Paket</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-white border-t border-slate-200 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logoapp.png') }}" alt="Logo" class="h-6 w-auto object-contain">
                <span class="text-lg font-bold text-slate-900">InvenSpace</span>
            </div>
            <p class="text-sm text-slate-500">© {{ date('Y') }} InvenSpace - Sistem Manajemen Barang. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
