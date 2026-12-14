<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-lg overflow-hidden grid grid-cols-1 md:grid-cols-2">

        <!-- Panel Kiri: Informasi Pendaftaran Anggota -->
        <div class="bg-blue-700 text-white p-8 md:p-10 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 bg-blue-600/80 px-3 py-1.5 rounded-full text-xs font-medium mb-6">
                    <span>Perpustakaan Digital</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold leading-snug mb-3">
                    Daftar Akun Anggota
                </h1>
                <p class="text-blue-100 text-sm leading-relaxed">
                    Pendaftaran ini dikhususkan untuk akun anggota perpustakaan. Setelah formulir dikirim, akun Anda akan menunggu persetujuan dari admin atau petugas terlebih dahulu.
                </p>
            </div>

            <div class="mt-8 pt-6 border-t border-blue-500/50 text-xs text-blue-100 space-y-1">
                <p class="font-medium text-white">Status akun setelah daftar: Menunggu Persetujuan</p>
                <p>Anda baru bisa masuk setelah admin atau petugas mengaktifkan akun.</p>
            </div>
        </div>

        <!-- Panel Kanan: Form Register Anggota -->
        <div class="p-8 md:p-10 flex flex-col justify-center">
            <div class="mb-3">
                <h2 class="text-xl font-bold text-slate-900">Buat Akun Anggota</h2>
                <p class="text-sm text-slate-500 mt-1">Lengkapi biodata anggota di bawah ini.</p>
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

            <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('register.process') ? route('register.process') : route('register') }}" class="space-y-3.5">
                @csrf

                <div>
                    <label for="nama" class="block text-sm font-medium text-slate-700 mb-1">
                        Nama Lengkap
                    </label>
                    <input
                        id="nama"
                        name="nama"
                        type="text"
                        value="{{ old('nama') }}"
                        maxlength="100"
                        required
                        autofocus
                        placeholder="Masukkan nama lengkap"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                        Email
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        maxlength="155"
                        required
                        autocomplete="email"
                        placeholder="nama@perpustakaan.id"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700 mb-1">
                            Jenis Kelamin
                        </label>
                        <select
                            id="jenis_kelamin"
                            name="jenis_kelamin"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                        >
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                    </div>

                    <div>
                        <label for="no_telp" class="block text-sm font-medium text-slate-700 mb-1">
                            No. Telepon
                        </label>
                        <input
                            id="no_telp"
                            name="no_telp"
                            type="text"
                            value="{{ old('no_telp') }}"
                            maxlength="13"
                            placeholder="08xxxxxxxxxx"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                        >
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1">
                        Alamat (Opsional)
                    </label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="2"
                        placeholder="Masukkan alamat lengkap"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                    >{{ old('alamat') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                minlength="6"
                                required
                                autocomplete="new-password"
                                placeholder="Min. 6 karakter"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 pr-14 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                            >
                            <button
                                type="button"
                                id="togglePassword"
                                class="absolute inset-y-0 right-0 px-2.5 text-xs font-medium text-slate-500 hover:text-slate-800 cursor-pointer"
                            >
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">
                            Konfirmasi Sandi
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            minlength="6"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-700 hover:bg-blue-800 text-white font-medium py-2.5 px-4 text-sm transition duration-150 cursor-pointer mt-1"
                >
                    Daftar Akun Anggota
                </button>

                <p class="text-center text-xs text-slate-600 pt-2">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:text-blue-800 hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </form>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const toggleButton = document.getElementById('togglePassword');

        toggleButton?.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            const nextType = isHidden ? 'text' : 'password';
            passwordInput.type = nextType;
            if (confirmInput) confirmInput.type = nextType;
            toggleButton.textContent = isHidden ? 'Sembunyikan' : 'Lihat';
        });
    </script>
</body>
</html>