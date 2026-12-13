<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar — InvenSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <main class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="mb-6 text-center">
                <img src="{{ asset('images/logoauth.png') }}" alt="InvenSpace" class="mx-auto mb-4 h-14 w-auto">
                <h1 class="text-2xl font-bold text-slate-900">Buat akun siswa</h1>
                <p class="mt-2 text-sm text-slate-500">Daftar untuk mulai menggunakan InvenSpace.</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="nama" class="text-sm font-medium text-slate-700">Nama lengkap</label>
                    <input id="nama" name="nama" value="{{ old('nama') }}" required autofocus autocomplete="name"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                </div>
                <div>
                    <label for="username" class="text-sm font-medium text-slate-700">Username</label>
                    <input id="username" name="username" value="{{ old('username') }}" required autocomplete="username"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                </div>
                <div>
                    <label for="kelas" class="text-sm font-medium text-slate-700">Kelas</label>
                    <input id="kelas" name="kelas" value="{{ old('kelas') }}" required autocomplete="organization-title"
                           placeholder="Contoh: XI IPA 2"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                </div>
                <div>
                    <label for="password" class="text-sm font-medium text-slate-700">Kata sandi</label>
                    <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                </div>
                <div>
                    <label for="password_confirmation" class="text-sm font-medium text-slate-700">Konfirmasi kata sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                </div>
                <button type="submit" class="w-full rounded-xl bg-blue-600 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700">
                    Daftar sebagai siswa
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:underline">Masuk</a>
            </p>
        </div>
    </main>
</body>
</html>
