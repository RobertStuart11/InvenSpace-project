<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InvenSpace - Solusi Inventaris Sekolah Modern</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans overflow-x-hidden">

    {{-- ===== NAVBAR ===== --}}
    <nav class="fixed w-full top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                {{-- Logo Kiri --}}
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold text-xl shadow-lg shadow-indigo-500/30">
                        I
                    </div>
                    <span class="text-2xl font-bold text-slate-900 tracking-tight">InvenSpace</span>
                </div>

                {{-- Tombol Kanan Atas --}}
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/preview') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-500/30">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-500/30">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ===== HERO SECTION ===== --}}
    <section class="pt-32 pb-20 lg:pt-40 lg:pb-28 px-4 sm:px-6 lg:px-8 relative">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-16">

            {{-- Teks Kiri --}}
            <div class="flex-1 text-center lg:text-left">
                <div class="inline-block px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold tracking-wide uppercase mb-6 border border-indigo-100">
                    Sistem Manajemen Inventaris
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.15] mb-6">
                    Kelola Inventaris Sekolah <br class="hidden lg:block">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-blue-500">Lebih Cerdas & Terpadu</span>
                </h1>
                <p class="text-lg text-slate-600 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    InvenSpace adalah solusi digital untuk memantau stok barang, mengajukan peminjaman, dan melaporkan kerusakan barang di sekolah. Tidak perlu lagi catat manual di buku!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('login') }}" class="px-8 py-4 rounded-xl bg-indigo-600 text-white text-base font-semibold hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-500/30 transform hover:-translate-y-1">
                        Mulai Gunakan Sekarang
                    </a>
                    <a href="#fitur" class="px-8 py-4 rounded-xl bg-white text-slate-700 border border-slate-200 text-base font-semibold hover:bg-slate-50 transition-all">
                        Pelajari Fitur
                    </a>
                </div>

                {{-- Statistik Singkat --}}
                <div class="mt-12 flex items-center justify-center lg:justify-start gap-8 border-t border-slate-200 pt-8">
                    <div>
                        <div class="text-3xl font-bold text-slate-900">1.200+</div>
                        <div class="text-sm text-slate-500 font-medium mt-1">Barang Terdata</div>
                    </div>
                    <div class="w-px h-12 bg-slate-200"></div>
                    <div>
                        <div class="text-3xl font-bold text-slate-900">500+</div>
                        <div class="text-sm text-slate-500 font-medium mt-1">Siswa & Guru</div>
                    </div>
                </div>
            </div>

            {{-- Gambar Kanan (Ilustrasi Murid) --}}
            <div class="flex-1 relative w-full max-w-lg lg:max-w-none mx-auto">
                <div class="absolute inset-0 bg-gradient-to-tr from-indigo-200 to-blue-100 rounded-[2.5rem] transform rotate-3 scale-105 -z-10"></div>

                {{-- Gambar 3 Murid SMK --}}
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                     alt="Murid SMK Belajar Bersama"
                     class="rounded-[2.5rem] shadow-2xl object-cover w-full h-[400px] lg:h-[500px] border-4 border-white">

                {{-- Card Notifikasi Melayang --}}
                <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-2xl border border-slate-100 flex items-center gap-4 animate-bounce" style="animation-duration: 3s;">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">Peminjaman Disetujui</div>
                        <div class="text-xs text-slate-500 font-medium mt-0.5">Proyektor untuk Presentasi</div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ===== FITUR SECTION ===== --}}
    <section id="fitur" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-4">Kenapa Harus Pakai InvenSpace?</h2>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">Dirancang khusus untuk mempermudah pekerjaan Admin, Guru, dan Siswa di sekolah.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Fitur 1 --}}
                <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:border-indigo-100 hover:shadow-xl hover:-translate-y-1 transition-all group">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Data Barang Rapi</h3>
                    <p class="text-slate-600 leading-relaxed">Admin tidak perlu pusing lagi mencatat stok. Semua barang masuk dan keluar tercatat otomatis di sistem.</p>
                </div>

                {{-- Fitur 2 --}}
                <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:border-indigo-100 hover:shadow-xl hover:-translate-y-1 transition-all group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Pinjam Tanpa Ribet</h3>
                    <p class="text-slate-600 leading-relaxed">Siswa bisa langsung ajukan pinjaman barang dari HP. Guru tinggal klik "Setujui" atau "Tolak".</p>
                </div>

                {{-- Fitur 3 --}}
                <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:border-indigo-100 hover:shadow-xl hover:-translate-y-1 transition-all group">
                    <div class="w-14 h-14 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Lapor Kerusakan</h3>
                    <p class="text-slate-600 leading-relaxed">Kalau ada barang rusak atau hilang, siswa bisa langsung komplain lewat sistem tanpa harus nyari guru.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== MOCKUP DASHBOARD ===== --}}
    <section class="pb-24 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto rounded-3xl border border-slate-200 bg-white/50 p-2 shadow-2xl backdrop-blur-sm">
                <div class="rounded-2xl border border-slate-100 bg-slate-50 overflow-hidden aspect-video flex items-center justify-center relative p-2">

                    {{-- Gambar Dashboard (Akan muncul jika file public/images/dashboard-mockup.png ada) --}}
                    <img src="{{ asset('images/dashboard-mockup.png') }}" class="w-full h-full object-contain rounded-xl shadow-sm" alt="Dashboard Preview" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                    {{-- Tampilan cadangan jika gambar belum ada --}}
                    <div class="hidden flex-col items-center text-slate-400">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 mb-4 opacity-50"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25A2.25 2.25 0 018.25 10.5H6A2.25 2.25 0 013.75 8.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>
                        <span class="text-sm font-medium">Screenshot Dashboard InvenSpace</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-slate-900 py-10 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold text-sm">
                    I
                </div>
                <span class="text-xl font-bold text-white tracking-tight">InvenSpace</span>
            </div>
            <p class="text-sm text-slate-400">© {{ date('Y') }} InvenSpace - Sistem Manajemen Inventaris Sekolah. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
