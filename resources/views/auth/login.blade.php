<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-lg overflow-hidden grid grid-cols-1 md:grid-cols-2">

        <!-- Panel Kiri: Informasi Perpustakaan Digital -->
        <div class="bg-blue-700 text-white p-8 md:p-10 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 bg-blue-600/80 px-3 py-1.5 rounded-full text-xs font-medium mb-6">
                    <span>Perpustakaan Digital</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold leading-snug mb-3">
                    Selamat Datang Kembali
                </h1>
                <p class="text-blue-100 text-sm leading-relaxed">
                    Akses koleksi buku cetak, katalog rak, dan baca e-book kapan saja menggunakan akun anggota atau petugas perpustakaan.
                </p>
            </div>

            <div class="mt-8 pt-6 border-t border-blue-500/50 text-xs text-blue-100 space-y-1">
                <p>Butuh bantuan aktivasi kartu anggota?</p>
                <p class="font-medium text-white">Hubungi bagian layanan sirkulasi perpustakaan.</p>
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="p-8 md:p-10 flex flex-col justify-center">
            <div class="mb-3">
                <h2 class="text-xl font-bold text-slate-900">Masuk ke Akun</h2>
                <p class="text-sm text-slate-500 mt-1">Masukkan email dan kata sandi kamu.</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3.5 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('status'))
                <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 p-3.5 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                        Email
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="nama@perpustakaan.id"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                    >
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-sm font-medium text-slate-700">
                            Kata Sandi
                        </label>
                    </div>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-16 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                        >
                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-slate-500 hover:text-slate-800 cursor-pointer"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input
                            type="checkbox"
                            name="remember"
                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                        >
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-700 hover:bg-blue-800 text-white font-medium py-2.5 px-4 text-sm transition duration-150 cursor-pointer"
                >
                    Masuk
                </button>

                @if (\Illuminate\Support\Facades\Route::has('register'))
                    <p class="text-center text-xs text-slate-600 pt-2">
                        Belum punya akun anggota?
                        <a href="{{ route('register') }}" class="font-semibold text-blue-700 hover:text-blue-800 hover:underline">
                            Daftar di sini
                        </a>
                    </p>
                @endif
            </form>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');

        toggleButton.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleButton.textContent = isHidden ? 'Sembunyikan' : 'Lihat';
        });
    </script>
</body>
</html>