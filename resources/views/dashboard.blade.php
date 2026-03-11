<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - GalleryPro Dark</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #0b0f1a; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(22, 27, 44, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="min-h-screen text-slate-200">

    <nav class="border-b border-gray-800 bg-[#0b0f1a]/80 backdrop-blur-md sticky top-0 z-50 px-8 py-4 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-camera text-white text-sm"></i>
            </div>
            <h1 class="text-xl font-black tracking-tighter text-white">GALLERY<span class="text-indigo-500">PRO</span></h1>
        </div>
        <div class="flex items-center gap-6">
            <div class="hidden md:block text-right">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest">Akun Aktif</p>
                <p class="text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
            </div>
            <a href="/logout" class="bg-rose-500/10 hover:bg-rose-500 text-rose-500 hover:text-white px-5 py-2 rounded-xl text-xs font-bold transition-all duration-300 border border-rose-500/20">
                LOGOUT
            </a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-8">
        <header class="mb-12">
            <h2 class="text-4xl font-extrabold text-white tracking-tight">Dashboard</h2>
            <p class="text-gray-400 mt-2 font-medium">Selamat datang kembali! Apa yang ingin Anda kerjakan hari ini?</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            
            <div class="glass-card card-hover p-8 rounded-[2rem] transition-all duration-300 group">
                <div class="w-14 h-14 bg-violet-500/10 text-violet-500 rounded-2xl flex items-center justify-center mb-6 border border-violet-500/20 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-folder-open text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Album</h3>
                <p class="text-gray-500 text-sm mb-6 leading-relaxed">Lihat dan atur koleksi album foto Anda.</p>
                <a href="/album" class="inline-flex items-center gap-2 text-violet-400 font-bold text-sm hover:gap-3 transition-all">
                    Buka Koleksi <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="glass-card card-hover p-8 rounded-[2rem] transition-all duration-300 group">
                <div class="w-14 h-14 bg-cyan-500/10 text-cyan-500 rounded-2xl flex items-center justify-center mb-6 border border-cyan-500/20 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-images text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Semua Foto</h3>
                <p class="text-gray-500 text-sm mb-6 leading-relaxed">Eksplorasi semua foto yang telah diunggah.</p>
                <a href="/galeri" class="inline-flex items-center gap-2 text-cyan-400 font-bold text-sm hover:gap-3 transition-all">
                    Lihat Galeri <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="bg-indigo-600 p-8 rounded-[2rem] shadow-xl shadow-indigo-900/20 hover:bg-indigo-500 transition-all duration-300 group">
                <div class="w-14 h-14 bg-white/20 text-white rounded-2xl flex items-center justify-center mb-6 backdrop-blur-md group-hover:rotate-12 transition-transform">
                    <i class="fa-solid fa-cloud-arrow-up text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Upload Baru</h3>
                <p class="text-indigo-100 text-sm mb-6 leading-relaxed">Tambahkan momen spesial ke dalam galeri.</p>
                <a href="/foto/tambah" class="inline-flex items-center justify-center w-full py-3 bg-white text-indigo-600 font-black text-xs uppercase tracking-widest rounded-xl hover:bg-indigo-50 transition-colors">
                    Mulai Upload
                </a>
            </div>

            @if(auth()->user()->role == 'admin')
            <div class="glass-card card-hover p-8 rounded-[2rem] transition-all duration-300 group border-l-4 border-l-amber-500">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-amber-500/10 text-amber-500 rounded-2xl flex items-center justify-center border border-amber-500/20 group-hover:bg-amber-500 group-hover:text-white transition-all">
                        <i class="fa-solid fa-user-shield text-2xl"></i>
                    </div>
                    <span class="bg-amber-500 text-[10px] font-black px-2 py-1 rounded text-black">ADMIN</span>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Manajemen</h3>
                <p class="text-gray-500 text-sm mb-6 leading-relaxed">Kelola pengguna dan pengaturan sistem.</p>
                <a href="/admin" class="inline-flex items-center gap-2 text-amber-500 font-bold text-sm hover:gap-3 transition-all">
                    Kontrol Panel <i class="fa-solid fa-gears"></i>
                </a>
            </div>
            @endif

        </div>
    </div>

</body>
</html>