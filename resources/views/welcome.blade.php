<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4f46e5">
    <title>InvenSpace — Inventaris Sekolah Terpadu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden bg-slate-50 font-sans text-slate-800 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur">
        <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8" aria-label="Navigasi utama">
            <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="InvenSpace beranda">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-xl font-bold text-white shadow-lg shadow-indigo-500/25">I</span>
                <span class="text-xl font-bold tracking-tight text-slate-900">InvenSpace</span>
            </a>
            <a href="{{ route('login') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Masuk
            </a>
        </nav>
    </header>

    <main>
        <section class="relative isolate overflow-hidden">
            <div class="absolute -left-40 -top-32 -z-10 h-96 w-96 rounded-full bg-indigo-200/50 blur-3xl" aria-hidden="true"></div>
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-24">
                <div class="text-center lg:text-left">
                    <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-indigo-50 px-4 py-2 text-xs font-bold uppercase tracking-wider text-indigo-700">
                        Sistem Manajemen Inventaris
                    </p>
                    <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                        Kelola Inventaris Sekolah
                        <span class="mt-1 block bg-gradient-to-r from-indigo-600 to-blue-500 bg-clip-text text-transparent">Lebih Cerdas &amp; Terpadu</span>
                    </h1>
                    <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg lg:mx-0">
                        Pantau stok barang, ajukan peminjaman, dan laporkan kerusakan dalam satu platform. Tidak perlu lagi mencatat inventaris secara manual.
                    </p>
                    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row lg:justify-start">
                        <a href="{{ route('login') }}" class="rounded-xl bg-indigo-600 px-7 py-3.5 text-center text-sm font-semibold text-white shadow-xl shadow-indigo-500/25 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                            Mulai Gunakan Sekarang
                        </a>
                        <a href="#fitur" class="rounded-xl border border-slate-200 bg-white px-7 py-3.5 text-center text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50">
                            Pelajari Fitur
                        </a>
                    </div>
                    <div class="mx-auto mt-10 flex max-w-sm items-center justify-center divide-x divide-slate-200 border-t border-slate-200 pt-6 lg:mx-0 lg:justify-start">
                        <div class="pr-8 text-left">
                            <p class="text-2xl font-bold text-slate-900">1.200+</p>
                            <p class="mt-1 text-xs font-medium text-slate-500">Barang Terdata</p>
                        </div>
                        <div class="pl-8 text-left">
                            <p class="text-2xl font-bold text-slate-900">500+</p>
                            <p class="mt-1 text-xs font-medium text-slate-500">Siswa &amp; Guru</p>
                        </div>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-xl">
                    <div class="absolute -inset-4 -z-10 rotate-2 rounded-[2rem] bg-gradient-to-br from-indigo-200 to-blue-100 sm:-inset-6" aria-hidden="true"></div>
                    <img
                        src="{{ asset('images/image.png') }}"
                        alt="Suasana kegiatan belajar di sekolah"
                        class="h-72 w-full rounded-3xl border-4 border-white object-cover shadow-2xl sm:h-96 lg:h-[30rem]"
                        fetchpriority="high"
                    >
                    <div class="absolute -bottom-5 left-3 right-3 rounded-2xl border border-slate-100 bg-white p-4 shadow-xl sm:-left-5 sm:right-auto sm:flex sm:items-center sm:gap-3">
                        <span class="mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-lg font-bold text-emerald-700 sm:mb-0" aria-hidden="true">✓</span>
                        <div>
                            <p class="text-sm font-bold text-slate-800">Peminjaman lebih mudah</p>
                            <p class="mt-0.5 text-xs text-slate-500">Ajukan dan pantau status secara online</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="fitur" class="bg-white py-16 sm:py-20 lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto mb-12 max-w-2xl text-center sm:mb-16">
                    <p class="text-sm font-bold uppercase tracking-wider text-indigo-600">Fitur InvenSpace</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Semua kebutuhan inventaris dalam satu tempat</h2>
                    <p class="mt-4 text-slate-600">Dirancang untuk membantu Admin, Guru, dan Siswa mengelola inventaris sekolah dengan lebih praktis.</p>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6 transition hover:-translate-y-1 hover:border-indigo-200 hover:shadow-xl sm:p-8">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-xl font-bold text-indigo-700" aria-hidden="true">▦</span>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Data Barang Rapi</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">Catat inventaris dan pantau perubahan stok dengan data yang tersusun rapi.</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6 transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl sm:p-8">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-xl font-bold text-blue-700" aria-hidden="true">↗</span>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Pinjam Tanpa Ribet</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">Ajukan peminjaman dari perangkat apa pun dan pantau proses persetujuannya.</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6 transition hover:-translate-y-1 hover:border-rose-200 hover:shadow-xl sm:p-8">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-100 text-xl font-bold text-rose-700" aria-hidden="true">!</span>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Lapor Kerusakan</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">Laporkan barang rusak atau bermasalah agar dapat segera ditindaklanjuti.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="bg-slate-50 py-16 sm:py-20">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white p-5 shadow-xl sm:p-8">
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-indigo-600">Ringkasan inventaris</p>
                            <h2 class="mt-1 text-xl font-bold text-slate-900 sm:text-2xl">Pantau semuanya dengan mudah</h2>
                        </div>
                        <span class="hidden rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 sm:inline-flex">Dashboard terpadu</span>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl bg-indigo-50 p-5">
                            <p class="text-sm text-indigo-700">Barang terdata</p>
                            <p class="mt-3 text-3xl font-bold text-slate-900">1.200+</p>
                            <div class="mt-5 h-2 rounded-full bg-indigo-100"><div class="h-2 w-3/4 rounded-full bg-indigo-500"></div></div>
                        </div>
                        <div class="rounded-2xl bg-blue-50 p-5">
                            <p class="text-sm text-blue-700">Peminjaman</p>
                            <p class="mt-3 text-3xl font-bold text-slate-900">Terkelola</p>
                            <div class="mt-5 h-2 rounded-full bg-blue-100"><div class="h-2 w-2/3 rounded-full bg-blue-500"></div></div>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 p-5">
                            <p class="text-sm text-emerald-700">Laporan</p>
                            <p class="mt-3 text-3xl font-bold text-slate-900">Terpantau</p>
                            <div class="mt-5 h-2 rounded-full bg-emerald-100"><div class="h-2 w-4/5 rounded-full bg-emerald-500"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-950 px-4 py-8 text-center text-sm text-slate-400">
        <p>&copy; {{ date('Y') }} InvenSpace — Sistem Manajemen Inventaris Sekolah.</p>
    </footer>
</body>
</html>
