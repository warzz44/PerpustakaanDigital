<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Perpustakaan Digital</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        @keyframes galaxySwirl {
            0% {
                transform: translate3d(-6%, -4%, 0) rotate(0deg) scale(1.08);
            }
            33% {
                transform: translate3d(5%, -7%, 0) rotate(8deg) scale(1.14);
            }
            66% {
                transform: translate3d(-3%, 6%, 0) rotate(-6deg) scale(1.10);
            }
            100% {
                transform: translate3d(-6%, -4%, 0) rotate(0deg) scale(1.08);
            }
        }

        @keyframes auroraWave {
            0% {
                transform: translate3d(-14%, -6%, 0) skewX(-16deg) rotate(-5deg) scaleY(0.95);
                opacity: 0.55;
            }
            50% {
                transform: translate3d(12%, 5%, 0) skewX(14deg) rotate(4deg) scaleY(1.16);
                opacity: 0.92;
            }
            100% {
                transform: translate3d(-14%, -6%, 0) skewX(-16deg) rotate(-5deg) scaleY(0.95);
                opacity: 0.55;
            }
        }

        @keyframes auroraShimmer {
            0%, 100% {
                transform: translate3d(8%, 10%, 0) scale(1) rotate(2deg);
                opacity: 0.42;
            }
            50% {
                transform: translate3d(-10%, -8%, 0) scale(1.12) rotate(-4deg);
                opacity: 0.78;
            }
        }

        @keyframes starTwinkle {
            0%, 100% {
                transform: translate3d(0, 0, 0);
                opacity: 0.65;
            }
            50% {
                transform: translate3d(-24px, 18px, 0);
                opacity: 1;
            }
        }

        @keyframes ambientMove {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(22px, -16px, 0) scale(1.08);
            }
        }

        .galaxy-canvas {
            background-color: #05091b;
            background-image:
                radial-gradient(ellipse 85% 55% at 14% 0%, rgba(37, 99, 235, 0.34), transparent 62%),
                radial-gradient(ellipse 75% 60% at 88% 18%, rgba(99, 102, 241, 0.28), transparent 60%),
                linear-gradient(160deg, #05091b 0%, #0a1438 52%, #111642 100%);
        }

        /* Lapisan warna galaxy yang bergerak */
        .galaxy-nebula-layer {
            position: fixed;
            inset: -24%;
            pointer-events: none;
            background:
                radial-gradient(circle at 22% 28%, rgba(14, 165, 233, 0.34), transparent 44%),
                radial-gradient(circle at 76% 32%, rgba(99, 102, 241, 0.38), transparent 46%),
                radial-gradient(circle at 52% 78%, rgba(37, 99, 235, 0.36), transparent 50%),
                radial-gradient(circle at 85% 82%, rgba(56, 189, 248, 0.22), transparent 38%);
            filter: blur(42px) saturate(135%);
            animation: galaxySwirl 14s ease-in-out infinite;
            will-change: transform;
        }

        /* Pita aurora utama (cyan, emerald-mint & indigo) */
        .aurora-ribbon-layer {
            position: fixed;
            inset: -28%;
            pointer-events: none;
            background:
                linear-gradient(108deg,
                    transparent 18%,
                    rgba(45, 212, 191, 0.22) 34%,
                    rgba(56, 189, 248, 0.30) 48%,
                    rgba(129, 140, 248, 0.24) 62%,
                    transparent 78%);
            filter: blur(48px) saturate(150%);
            mix-blend-mode: screen;
            animation: auroraWave 12s ease-in-out infinite;
            will-change: transform, opacity;
        }

        /* Tirai cahaya aurora sekunder */
        .aurora-veil-layer {
            position: fixed;
            inset: -22%;
            pointer-events: none;
            background:
                radial-gradient(ellipse 65% 26% at 30% 24%, rgba(52, 211, 153, 0.20), transparent 70%),
                radial-gradient(ellipse 70% 28% at 72% 40%, rgba(56, 189, 248, 0.24), transparent 72%),
                radial-gradient(ellipse 60% 24% at 50% 72%, rgba(167, 139, 250, 0.18), transparent 72%);
            filter: blur(52px) saturate(145%);
            mix-blend-mode: screen;
            animation: auroraShimmer 16s ease-in-out infinite;
            will-change: transform, opacity;
        }

        .galaxy-stars-layer {
            position: fixed;
            inset: -12%;
            pointer-events: none;
            background-image:
                radial-gradient(rgba(224, 242, 254, 0.42) 1px, transparent 0),
                radial-gradient(rgba(125, 211, 252, 0.28) 1.2px, transparent 0);
            background-size: 68px 68px, 116px 116px;
            background-position: 0 0, 34px 48px;
            animation: starTwinkle 10s ease-in-out infinite;
            will-change: transform, opacity;
        }

        .ambient-move {
            animation: ambientMove 9s ease-in-out infinite;
            will-change: transform;
        }

        .login-stage {
            perspective: 1300px;
        }

        .galaxy-card-3d {
            --rx: 0deg;
            --ry: 0deg;
            --tz: 18px;
            background: linear-gradient(155deg, rgba(15, 23, 42, 0.88), rgba(23, 37, 84, 0.76));
            backdrop-filter: blur(16px) saturate(140%);
            -webkit-backdrop-filter: blur(16px) saturate(140%);
            transform-style: preserve-3d;
            transform: rotateX(var(--rx)) rotateY(var(--ry)) translateZ(var(--tz));
            transition: box-shadow 0.28s ease;
            box-shadow:
                0 1px 0 0 rgba(186, 230, 253, 0.42) inset,
                0 -2px 0 0 rgba(2, 6, 23, 0.85) inset,
                2px 0 0 0 rgba(125, 211, 252, 0.14) inset,
                -2px 0 0 0 rgba(15, 23, 42, 0.75) inset,
                0 24px 55px -16px rgba(2, 6, 23, 0.9),
                0 0 0 1px rgba(147, 197, 253, 0.24);
        }

        .galaxy-panel-left {
            background: linear-gradient(155deg, rgba(10, 22, 56, 0.94), rgba(15, 34, 87, 0.88) 55%, rgba(17, 21, 63, 0.96));
            transform: translateZ(10px);
            box-shadow: inset -1px 0 0 rgba(186, 230, 253, 0.16);
        }

        .galaxy-panel-right {
            transform: translateZ(14px);
            box-shadow: inset 1px 0 0 rgba(186, 230, 253, 0.14);
        }

        .galaxy-3d-pill {
            transform: translateZ(10px);
            box-shadow:
                inset 0 1px 0 rgba(224, 242, 254, 0.22),
                0 8px 20px -12px rgba(2, 6, 23, 0.8);
        }

        @media (prefers-reduced-motion: reduce) {
            .galaxy-nebula-layer,
            .aurora-ribbon-layer,
            .aurora-veil-layer,
            .galaxy-stars-layer,
            .ambient-move {
                animation: none;
            }
            .galaxy-card-3d {
                transform: none;
            }
        }
    </style>
</head>
<body class="min-h-screen galaxy-canvas text-slate-100 relative overflow-x-hidden flex items-center justify-center p-4 selection:bg-sky-500 selection:text-white">

    <!-- Lapisan Nebula, Aurora & Bintang Galaxy Bergerak -->
    <div class="galaxy-nebula-layer" aria-hidden="true"></div>
    <div class="aurora-ribbon-layer" aria-hidden="true"></div>
    <div class="aurora-veil-layer" aria-hidden="true"></div>
    <div class="galaxy-stars-layer" aria-hidden="true"></div>

    <!-- Ambient Background Glow Galaxy -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="ambient-move absolute -top-32 -left-24 w-[26rem] h-[26rem] rounded-full bg-blue-600/25 blur-3xl"></div>
        <div class="ambient-move absolute top-1/3 right-0 w-[22rem] h-[22rem] rounded-full bg-indigo-500/20 blur-3xl" style="animation-delay: -3.5s;"></div>
        <div class="ambient-move absolute -bottom-32 -right-24 w-[28rem] h-[28rem] rounded-full bg-sky-400/20 blur-3xl" style="animation-delay: -7s;"></div>
    </div>

    <div class="login-stage relative w-full max-w-4xl">
        <div id="loginCard3D" class="relative w-full rounded-2xl galaxy-card-3d overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- Panel Kiri: Brand & Highlight Galaxy -->
            <div class="lg:col-span-6 relative galaxy-panel-left text-white p-6 sm:p-8 flex flex-col justify-between overflow-hidden border-b lg:border-b-0 lg:border-r border-sky-300/15">
                <div class="absolute -right-14 -top-14 w-48 h-48 rounded-full bg-sky-400/15 blur-2xl pointer-events-none"></div>

                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 bg-sky-400/15 border border-sky-300/25 px-3 py-1 rounded-full text-[11px] font-semibold tracking-wide mb-5 text-sky-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>PerpusDigital &bull; Portal Resmi</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight mb-3">
                        Jelajahi Ilmu,<br>
                        <span class="text-sky-300">Tanpa Batas Ruang.</span>
                    </h1>

                    <p class="text-sky-100/85 text-xs sm:text-sm leading-relaxed max-w-sm">
                        Kelola dan akses koleksi buku cetak, penempatan rak, riwayat sirkulasi, serta baca e-book langsung dari satu dashboard.
                    </p>

                    <div class="mt-5 grid grid-cols-2 gap-2.5 max-w-sm">
                        <div class="galaxy-3d-pill rounded-xl bg-slate-950/50 border border-sky-300/20 p-3">
                            <p class="text-xs font-bold text-white">Katalog &amp; Rak</p>
                            <p class="text-[11px] text-sky-200/80 mt-0.5">Pencarian &amp; stok real-time</p>
                        </div>
                        <div class="galaxy-3d-pill rounded-xl bg-slate-950/50 border border-sky-300/20 p-3">
                            <p class="text-xs font-bold text-white">E-Book &amp; Sirkulasi</p>
                            <p class="text-[11px] text-sky-200/80 mt-0.5">Anggota, petugas &amp; admin</p>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 mt-7 pt-4 border-t border-sky-300/15 flex items-center justify-between gap-2 text-[11px] text-sky-100/85">
                    <span>Butuh aktivasi? Hubungi layanan sirkulasi.</span>
                    <span class="font-semibold text-sky-300 shrink-0">Terverifikasi</span>
                </div>
            </div>

            <!-- Panel Kanan: Form Login Galaxy -->
            <div class="lg:col-span-6 relative galaxy-panel-right p-6 sm:p-8 flex flex-col justify-center bg-slate-950/35">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-500 via-blue-700 to-indigo-950 text-white ring-1 ring-sky-300/35 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-extrabold tracking-tight text-white">Masuk ke Akun</h2>
                        <p class="text-xs text-sky-200/80">Masukkan email dan kata sandi kamu.</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-rose-500/15 border border-rose-400/35 px-3.5 py-2.5 text-xs text-rose-200">
                        <p class="font-semibold mb-0.5 text-rose-100">Gagal masuk:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="mb-4 rounded-xl bg-emerald-500/15 border border-emerald-400/35 px-3.5 py-2.5 text-xs text-emerald-200 font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <form id="loginForm" method="POST" action="{{ route('login.process') }}" class="space-y-3.5">
                    @csrf

                    <div>
                        <label for="email" class="block text-[11px] font-semibold uppercase tracking-wider text-sky-200/90 mb-1">
                            Email
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-sky-300/70">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            </span>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="nama@perpustakaan.id"
                                class="w-full rounded-xl border border-sky-300/25 bg-slate-950/70 focus:bg-slate-950/90 pl-10 pr-4 py-2 text-sm text-white placeholder:text-sky-200/45 transition focus:border-sky-400 focus:outline-none focus:ring-4 focus:ring-sky-400/20"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-[11px] font-semibold uppercase tracking-wider text-sky-200/90 mb-1">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-sky-300/70">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </span>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="w-full rounded-xl border border-sky-300/25 bg-slate-950/70 focus:bg-slate-950/90 pl-10 pr-24 py-2 text-sm text-white placeholder:text-sky-200/45 transition focus:border-sky-400 focus:outline-none focus:ring-4 focus:ring-sky-400/20"
                            >
                            <button
                                type="button"
                                id="togglePassword"
                                class="absolute inset-y-1 right-1 px-2.5 rounded-lg text-xs font-semibold text-sky-200 hover:text-white hover:bg-sky-400/15 transition cursor-pointer"
                            >
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-0.5">
                        <label class="inline-flex items-center gap-2 text-xs text-sky-100/85 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-sky-300/40 bg-slate-950/70 text-sky-500 focus:ring-sky-400"
                            >
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        id="loginSubmitBtn"
                        class="w-full rounded-xl bg-gradient-to-r from-sky-500 via-blue-700 to-indigo-900 hover:from-sky-400 hover:via-blue-600 hover:to-indigo-800 active:scale-[0.99] text-white font-semibold py-2.5 px-4 text-sm shadow-lg shadow-blue-950/60 ring-1 ring-sky-300/30 transition duration-150 cursor-pointer flex items-center justify-center gap-2"
                    >
                        <span id="loginBtnText">Masuk</span>
                        <svg id="loginBtnIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </button>

                    @if (\Illuminate\Support\Facades\Route::has('register'))
                        <div class="pt-2.5 border-t border-sky-300/15 text-center">
                            <p class="text-xs text-sky-200/80">
                                Belum punya akun anggota?
                                <a href="{{ route('register') }}" class="font-bold text-sky-300 hover:text-white hover:underline">
                                    Daftar di sini
                                </a>
                            </p>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        const loginForm = document.getElementById('loginForm');
        const loginSubmitBtn = document.getElementById('loginSubmitBtn');
        const loginBtnText = document.getElementById('loginBtnText');
        const loginCard3D = document.getElementById('loginCard3D');

        toggleButton?.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleButton.textContent = isHidden ? 'Sembunyikan' : 'Lihat';
        });

        loginForm?.addEventListener('submit', () => {
            if (loginSubmitBtn) {
                loginSubmitBtn.disabled = true;
                loginSubmitBtn.classList.add('opacity-80', 'cursor-not-allowed');
            }
            if (loginBtnText) {
                loginBtnText.textContent = 'Memproses...';
            }
        });

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const canTilt = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        if (loginCard3D && !prefersReducedMotion && canTilt) {
            let targetX = 0;
            let targetY = 0;
            let currentX = 0;
            let currentY = 0;
            let isHovering = false;
            let rafId = null;

            const maxTilt = 5.5;
            const speed = 0.12;

            function animateTilt() {
                const baseZ = isHovering ? 26 : 18;
                currentX += (targetX - currentX) * speed;
                currentY += (targetY - currentY) * speed;

                loginCard3D.style.setProperty('--rx', `${currentX.toFixed(3)}deg`);
                loginCard3D.style.setProperty('--ry', `${currentY.toFixed(3)}deg`);
                loginCard3D.style.setProperty('--tz', `${baseZ}px`);

                rafId = requestAnimationFrame(animateTilt);
            }

            window.addEventListener('mousemove', (e) => {
                const rect = loginCard3D.getBoundingClientRect();
                const centerX = rect.left + rect.width / 2;
                const centerY = rect.top + rect.height / 2;

                const normX = Math.max(-1, Math.min(1, (e.clientX - centerX) / (window.innerWidth / 2)));
                const normY = Math.max(-1, Math.min(1, (e.clientY - centerY) / (window.innerHeight / 2)));

                isHovering =
                    e.clientX >= rect.left &&
                    e.clientX <= rect.right &&
                    e.clientY >= rect.top &&
                    e.clientY <= rect.bottom;

                targetY = normX * maxTilt;
                targetX = -normY * maxTilt;
            }, { passive: true });

            window.addEventListener('mouseleave', () => {
                isHovering = false;
                targetX = 0;
                targetY = 0;
            });

            rafId = requestAnimationFrame(animateTilt);
            window.addEventListener('beforeunload', () => rafId && cancelAnimationFrame(rafId));
        }
    </script>
</body>
</html>