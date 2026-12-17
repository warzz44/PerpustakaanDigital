<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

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

    <!-- Styling Global DataTables & Form -->
    <style>
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_length {
            margin-bottom: 0.875rem;
            font-size: 0.75rem;
            color: #475569;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            padding: 0.35rem 0.65rem;
            font-size: 0.8125rem;
            color: #1e293b;
            background-color: #ffffff;
            outline: none;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        .dataTables_wrapper .dataTables_info {
            padding-top: 0.875rem;
            font-size: 0.75rem;
            color: #64748b;
        }

        .dataTables_wrapper .dataTables_paginate {
            padding-top: 0.75rem;
            font-size: 0.75rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 0.5rem !important;
            border: 1px solid transparent !important;
            padding: 0.25rem 0.6rem !important;
            color: #475569 !important;
            background: transparent !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            color: #0f172a !important;
            background: #f1f5f9 !important;
            border: 1px solid #e2e8f0 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #1d4ed8 !important;
            color: #ffffff !important;
            border: 1px solid #1d4ed8 !important;
            font-weight: 600;
        }

        table.dataTable.no-footer {
            border-bottom: 1px solid #e2e8f0 !important;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-slate-100 text-slate-800 antialiased">
    @php
        $resolveRoute = function (array $names) {
            foreach ($names as $name) {
                if (\Illuminate\Support\Facades\Route::has($name)) {
                    return route($name);
                }
            }
            return '#';
        };

        $currentUser = auth()->user();
        $currentRole = strtolower((string) ($currentUser?->role?->role ?? ''));

        $dashboardUrl = match ($currentRole) {
            'anggota' => $resolveRoute(['anggota.dashboard', 'dashboard']),
            default   => $resolveRoute(['admin.dashboard', 'dashboard']),
        };

        $katalogAnggotaUrl = $resolveRoute(['anggota.katalog']);
        $booksUrl = $resolveRoute(['admin.books.index', 'books.index']);
        $ebooksUrl = $resolveRoute(['admin.ebooks.index', 'ebooks.index']);
        $eksemplarUrl = $resolveRoute(['admin.eksemplar-buku.index', 'eksemplar-buku.index']);
        $racksUrl = $resolveRoute(['admin.racks.index', 'racks.index']);
        $categoriesUrl = $resolveRoute(['admin.categories.index', 'categories.index']);
        $authorsUrl = $resolveRoute(['admin.authors.index', 'authors.index']);
        $publishersUrl = $resolveRoute(['admin.publishers.index', 'publishers.index']);
        $peminjamanUrl = $resolveRoute(['admin.peminjaman.index', 'peminjaman.index']);
        $pengembalianUrl = $resolveRoute(['admin.pengembalian.index', 'pengembalian.index']);
        $dendaUrl = $resolveRoute(['admin.denda.index', 'denda.index']);
        $usersUrl = $resolveRoute(['admin.users.index', 'users.index']);
        $membersUrl = $resolveRoute(['admin.members.index', 'members.index']);
        $petugasUrl = $resolveRoute(['admin.petugas.index', 'petugas.index']);
        $profileUrl = $resolveRoute(['profile.index', 'admin.profile.index']);
        $logoutUrl = $resolveRoute(['logout', 'admin.logout']);

        $userDisplayName = $currentUser?->nama ?? $currentUser?->nama_lengkap ?? $currentUser?->name ?? $currentUser?->email ?? 'Pengguna';
        $userEmail = $currentUser?->email ?? '';
        $userInitial = mb_strtoupper(mb_substr($userDisplayName, 0, 1));
    @endphp

    <div class="min-h-screen flex">

        <!-- Backdrop Overlay (Mobile) -->
        <div id="sidebarOverlay" class="fixed inset-0 z-20 bg-slate-900/50 hidden md:hidden transition-opacity"></div>

        <!-- Sidebar Biru -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-blue-700 text-blue-50 transform -translate-x-full md:translate-x-0 md:static transition-transform duration-200 flex flex-col shrink-0">

            <!-- Brand Header -->
            <div class="h-16 px-5 border-b border-blue-600 flex items-center justify-between shrink-0">
                <a href="{{ $dashboardUrl }}" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-800 border border-blue-500/40 flex items-center justify-center text-white shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-base font-bold text-white leading-none truncate">PerpusDigital</h1>
                        <p class="text-[11px] text-blue-200 mt-1 truncate capitalize">
                            {{ $currentRole !== '' ? 'Panel ' . $currentRole : 'Sistem Manajemen' }}
                        </p>
                    </div>
                </a>
                <button id="closeSidebar" type="button" class="md:hidden p-1.5 rounded-lg text-blue-200 hover:text-white hover:bg-blue-600 transition cursor-pointer" aria-label="Tutup Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
                <a href="{{ $dashboardUrl }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard', 'anggota.dashboard', 'dashboard') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard', 'anggota.dashboard', 'dashboard') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                @if ($currentRole === 'anggota')
                    <!-- Menu Khusus Anggota -->
                    <div class="pt-4 pb-1 px-3">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-200/80">Layanan Anggota</p>
                    </div>

                    <a href="{{ $katalogAnggotaUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('anggota.katalog') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('anggota.katalog') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                        <span>Katalog Buku</span>
                    </a>
                @else
                    <!-- Group: Katalog & Koleksi (Admin & Petugas) -->
                    <div class="pt-4 pb-1 px-3">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-200/80">Katalog &amp; Koleksi</p>
                    </div>

                    <a href="{{ $booksUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.books.*', 'books.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.books.*', 'books.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                        <span>Data Buku</span>
                    </a>

                    <a href="{{ $ebooksUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.ebooks.*', 'ebooks.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.ebooks.*', 'ebooks.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                        </svg>
                        <span>E-Book</span>
                    </a>

                    <a href="{{ $eksemplarUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.eksemplar-buku.*', 'eksemplar-buku.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.eksemplar-buku.*', 'eksemplar-buku.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 8.25V6a2.25 2.25 0 00-2.25-2.25H6A2.25 2.25 0 003.75 6v8.25A2.25 2.25 0 006 16.5h2.25m8.25-8.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-7.5A2.25 2.25 0 018.25 18v-1.5m8.25-8.25h-6a2.25 2.25 0 00-2.25 2.25v6" />
                        </svg>
                        <span>Eksemplar Buku</span>
                    </a>

                    <a href="{{ $racksUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.racks.*', 'racks.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.racks.*', 'racks.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                        <span>Data Rak</span>
                    </a>

                    <a href="{{ $categoriesUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.categories.*', 'categories.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.categories.*', 'categories.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                        </svg>
                        <span>Kategori</span>
                    </a>

                    <a href="{{ $authorsUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.authors.*', 'authors.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.authors.*', 'authors.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                        <span>Penulis</span>
                    </a>

                    <a href="{{ $publishersUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.publishers.*', 'publishers.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.publishers.*', 'publishers.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                        <span>Penerbit</span>
                    </a>

                    <!-- Group: Sirkulasi (Admin & Petugas) -->
                    <div class="pt-4 pb-1 px-3">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-200/80">Sirkulasi</p>
                    </div>

                    <a href="{{ $peminjamanUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.peminjaman.*', 'peminjaman.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.peminjaman.*', 'peminjaman.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                        </svg>
                        <span>Peminjaman</span>
                    </a>

                    <a href="{{ $pengembalianUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.pengembalian.*', 'pengembalian.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.pengembalian.*', 'pengembalian.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Pengembalian</span>
                    </a>

                    <a href="{{ $dendaUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.denda.*', 'denda.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.denda.*', 'denda.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                        </svg>
                        <span>Denda</span>
                    </a>

                    <!-- Group: Pengguna -->
                    <div class="pt-4 pb-1 px-3">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-200/80">Pengguna</p>
                    </div>

                    <a href="{{ $usersUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.users.*', 'users.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.users.*', 'users.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                        </svg>
                        <span>Daftar Akun</span>
                    </a>

                    <a href="{{ $membersUrl }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.members.*', 'members.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.members.*', 'members.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        <span>Data Anggota</span>
                    </a>

                    {{-- Menu Data Petugas HANYA muncul untuk role admin --}}
                    @if ($currentRole === 'admin')
                        <a href="{{ $petugasUrl }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.petugas.*', 'petugas.*') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:bg-blue-600/80 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.petugas.*', 'petugas.*') ? 'text-white' : 'text-blue-200' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>Data Petugas</span>
                        </a>
                    @endif
                @endif
            </nav>

            <!-- Logout Footer -->
            <div class="p-3 border-t border-blue-600 shrink-0">
                <form method="POST" action="{{ $logoutUrl }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-lg bg-blue-800/80 hover:bg-rose-600 text-white text-sm font-medium py-2 px-3 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Topbar -->
            <header class="sticky top-0 z-10 h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button id="openSidebar" type="button" class="md:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100 transition cursor-pointer" aria-label="Buka Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 truncate">@yield('header', 'Dashboard')</h2>
                </div>

                <!-- User Profile Dropdown -->
                <div class="relative shrink-0" id="topbarProfileDropdownWrap">
                    <button type="button"
                            id="topbarProfileDropdownBtn"
                            aria-expanded="false"
                            class="flex items-center gap-3 rounded-lg py-1 px-1.5 hover:bg-slate-100 transition cursor-pointer">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-slate-800 leading-tight truncate max-w-[180px]">
                                {{ $userDisplayName }}
                            </p>
                            <p class="text-xs text-slate-500 mt-0.5 truncate max-w-[180px]">
                                {{ $userEmail }} @if($currentRole !== '') &bull; <span class="capitalize">{{ $currentRole }}</span> @endif
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-blue-700 text-white flex items-center justify-center font-semibold text-sm uppercase shrink-0">
                            {{ $userInitial }}
                        </div>
                        <svg class="w-4 h-4 text-slate-500 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <div id="topbarProfileDropdownMenu"
                         class="hidden absolute right-0 mt-2 w-52 rounded-xl bg-white border border-slate-200 shadow-lg py-1.5 z-40 text-sm">
                        <div class="px-4 py-2 border-b border-slate-100 sm:hidden">
                            <p class="font-semibold text-slate-900 truncate">{{ $userDisplayName }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $userEmail }}</p>
                        </div>
                        <a href="{{ $profileUrl }}"
                           class="block px-4 py-2 text-slate-700 hover:bg-slate-50 font-medium">
                            Profil Saya
                        </a>
                        <div class="my-1 border-t border-slate-100"></div>
                        <form method="POST" action="{{ $logoutUrl }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left px-4 py-2 text-rose-600 hover:bg-rose-50 font-medium cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Body Konten Dinamis -->
            <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-6">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('modals')

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');
        const topbarProfileBtn = document.getElementById('topbarProfileDropdownBtn');
        const topbarProfileMenu = document.getElementById('topbarProfileDropdownMenu');
        const topbarProfileWrap = document.getElementById('topbarProfileDropdownWrap');

        function toggleSidebar(show) {
            if (!sidebar || !overlay) return;
            if (show) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        function closeTopbarDropdown() {
            topbarProfileMenu?.classList.add('hidden');
            topbarProfileBtn?.setAttribute('aria-expanded', 'false');
        }

        openBtn?.addEventListener('click', () => toggleSidebar(true));
        closeBtn?.addEventListener('click', () => toggleSidebar(false));
        overlay?.addEventListener('click', () => toggleSidebar(false));

        topbarProfileBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = topbarProfileMenu?.classList.contains('hidden');
            if (isHidden) {
                topbarProfileMenu?.classList.remove('hidden');
                topbarProfileBtn.setAttribute('aria-expanded', 'true');
            } else {
                closeTopbarDropdown();
            }
        });

        document.addEventListener('click', (e) => {
            if (topbarProfileWrap && !topbarProfileWrap.contains(e.target)) {
                closeTopbarDropdown();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                toggleSidebar(false);
                closeTopbarDropdown();
            }
        });
    </script>

    <!-- jQuery, DataTables JS & SweetAlert2 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('scripts')
</body>

</html>