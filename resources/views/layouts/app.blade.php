<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Peminjaman Alat TEFA</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- 🌐 FONTAWESOME CDN: Sumber Ikon Vektor Premium Kamu -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-zinc-50 flex h-screen overflow-hidden">

    <!-- ─── SIDEBAR KIRI (DARK SIGMA MODE) ─── -->
    <div class="w-64 bg-[#121214] text-white flex flex-col justify-between p-4 border-r border-zinc-800">
        <div>
            <!-- LOGO UTAMA -->
            <div class="px-4 py-5 mb-6">
                <h1 class="text-xl font-black tracking-wider text-rose-500 flex items-center gap-2">
                    <i class="fa-solid fa-laptop-code"></i> Lab TEFA
                </h1>
            </div>

            <!-- BARISAN MENU NAVIGASI DENGAN IKON PREMIUM -->
            <nav class="space-y-1.5">
                
                <!-- 1. Menu Dashboard -->
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition duration-200 
                   {{ request()->routeIs('dashboard') ? 'bg-rose-900/50 text-rose-200 font-bold border border-rose-700/50' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                    <span class="w-5 text-center"><i class="fa-solid fa-chart-pie text-base"></i></span>
                    Dashboard Statistik
                </a>

                <!-- 2. Menu Data Peminjaman -->
                <a href="{{ route('peminjaman.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition duration-200 
                   {{ request()->routeIs('peminjaman.*') ? 'bg-rose-900/50 text-rose-200 font-bold border border-rose-700/50' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                    <span class="w-5 text-center"><i class="fa-solid fa-clipboard-list text-base"></i></span>
                    Data Peminjaman
                </a>

                <!-- 3. Menu Data Pengguna -->
                <a href="{{ route('pengguna.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition duration-200 
                   {{ request()->routeIs('pengguna.*') ? 'bg-rose-900/50 text-rose-200 font-bold border border-rose-700/50' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                    <span class="w-5 text-center"><i class="fa-solid fa-users text-base"></i></span>
                    Data Pengguna
                </a>

                <!-- 4. Menu Stok Peralatan -->
                <a href="{{ route('peralatan.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition duration-200 
                   {{ request()->routeIs('peralatan.*') ? 'bg-rose-900/50 text-rose-200 font-bold border border-rose-700/50' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                    <span class="w-5 text-center"><i class="fa-solid fa-boxes-stacked text-base"></i></span>
                    Stok Peralatan
                </a>

            </nav>
        </div>

        <!-- FOOTER SIDEBAR JELID (KATA KUNCI SIGMA MEWING TETAP TERJAGA!) -->
        <div class="px-4 py-3 border-t border-zinc-900/50">
            <p class="text-[11px] text-zinc-600 font-mono tracking-tight">© 2026 Sigma Mewing</p>
        </div>
    </div>

    <!-- ─── KONTEN UTAMA KANAN ─── -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- TOPBAR ATAS -->
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between shadow-sm z-10">
            <h2 class="text-sm font-semibold text-gray-700 tracking-wide flex items-center gap-2">
                Sistem Peminjaman Alat TEFA PPLG
            </h2>
            <div class="flex items-center gap-2">
                <span class="bg-rose-50 text-rose-700 px-3 py-1 rounded-full text-xs font-bold border border-rose-100 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-pulse"></span> Admin Mode
                </span>
            </div>
        </header>

        <!-- KONTEN DINAMIS (YIELD) -->
        <main class="flex-1 overflow-y-auto p-8 bg-zinc-50/50">
            <!-- Tempat Munculnya Alert Sukses Sistem -->
            @if(session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-base"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>