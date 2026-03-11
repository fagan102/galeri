<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Authority - GalleryPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #0b0f1a; font-family: 'Plus Jakarta Sans', sans-serif; }
        .admin-card {
            background: linear-gradient(145deg, #161b2c 0%, #0f172a 100%);
            border: 1px solid rgba(245, 158, 11, 0.1);
            transition: all 0.4s ease;
        }
        .admin-card:hover {
            border-color: rgba(245, 158, 11, 0.4);
            box-shadow: 0 25px 50px -12px rgba(245, 158, 11, 0.15);
            transform: translateY(-10px);
        }
    </style>
</head>
<body class="min-h-screen text-slate-200">

    <nav class="border-b border-amber-500/20 bg-[#0b0f1a]/90 backdrop-blur-md sticky top-0 z-50 px-8 py-5">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-500 rounded-xl flex items-center justify-center shadow-lg shadow-amber-900/40">
                    <i class="fa-solid fa-user-shield text-black"></i>
                </div>
                <div>
                    <h1 class="text-xl font-black tracking-tighter text-white uppercase">Admin<span class="text-amber-500">Center</span></h1>
                    <p class="text-[10px] font-bold text-amber-500/60 tracking-[0.3em] -mt-1 uppercase font-mono">Higher Access Only</p>
                </div>
            </div>
            
            <a href="/logout" class="group flex items-center gap-2 bg-gray-800 hover:bg-rose-600 px-5 py-2.5 rounded-xl text-[11px] font-black text-white transition-all duration-300">
                <i class="fa-solid fa-power-off group-hover:rotate-90 transition-transform"></i>
                LOGOUT SYSTEM
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-8">
        <div class="mb-12">
            <h2 class="text-4xl font-black text-white tracking-tight">Panel Kendali</h2>
            <p class="text-gray-500 mt-2 font-medium">Selamat datang di otoritas pusat. Kelola seluruh aset digital GalleryPro.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <a href="/album" class="admin-card group p-10 rounded-[2.5rem] flex flex-col items-center text-center">
                <div class="w-24 h-24 bg-amber-500/10 text-amber-500 rounded-[2rem] flex items-center justify-center mb-8 border border-amber-500/20 group-hover:bg-amber-500 group-hover:text-black transition-all duration-500">
                    <i class="fa-solid fa-folder-tree text-4xl"></i>
                </div>
                <h3 class="text-2xl font-black text-white uppercase tracking-widest">Kelola Album</h3>
                <p class="text-gray-500 mt-3 font-medium text-sm max-w-[200px]">Atur struktur folder, edit deskripsi, dan hapus album massal.</p>
                <div class="mt-8 flex items-center gap-2 text-amber-500 font-bold text-xs uppercase tracking-[0.2em] opacity-0 group-hover:opacity-100 transition-all">
                    Akses Folder <i class="fa-solid fa-chevron-right"></i>
                </div>
            </a>

            <a href="/galeri" class="admin-card group p-10 rounded-[2.5rem] flex flex-col items-center text-center">
                <div class="w-24 h-24 bg-amber-500/10 text-amber-500 rounded-[2rem] flex items-center justify-center mb-8 border border-amber-500/20 group-hover:bg-amber-500 group-hover:text-black transition-all duration-500">
                    <i class="fa-solid fa-images text-4xl"></i>
                </div>
                <h3 class="text-2xl font-black text-white uppercase tracking-widest">Kelola Galeri</h3>
                <p class="text-gray-500 mt-3 font-medium text-sm max-w-[200px]">Moderasi seluruh unggahan foto dari semua pengguna.</p>
                <div class="mt-8 flex items-center gap-2 text-amber-500 font-bold text-xs uppercase tracking-[0.2em] opacity-0 group-hover:opacity-100 transition-all">
                    Akses Galeri <i class="fa-solid fa-chevron-right"></i>
                </div>
            </a>

        </div>

        <div class="mt-16 flex justify-center">
            <div class="bg-gray-800/30 border border-gray-800 px-6 py-3 rounded-2xl flex items-center gap-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Database Linked</span>
                </div>
                <div class="w-px h-4 bg-gray-800"></div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-microchip text-[10px] text-gray-500"></i>
                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">System Stable</span>
                </div>
            </div>
        </div>
    </main>

</body>
</html>