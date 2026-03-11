<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Album - GalleryPro Dark</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #0b0f1a; font-family: 'Plus Jakarta Sans', sans-serif; }
        .album-card {
            background: rgba(22, 27, 44, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .album-card:hover {
            transform: translateY(-8px);
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(139, 92, 246, 0.5);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.7);
        }
        .folder-gradient {
            background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);
        }
    </style>
</head>
<body class="min-h-screen text-slate-200">

    <nav class="border-b border-gray-800 bg-[#0b0f1a]/80 backdrop-blur-md sticky top-0 z-50 px-8 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ url('/dashboard') }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 text-gray-400 hover:bg-gray-700 hover:text-white transition">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-bold text-white tracking-tight">Koleksi Album</h2>
            </div>
            
            <a href="{{ url('/album/tambah') }}" class="group relative inline-flex items-center gap-2 bg-violet-600 px-6 py-2.5 rounded-xl text-sm font-bold text-white shadow-lg shadow-violet-900/20 hover:bg-violet-500 transition-all overflow-hidden">
                <span class="relative z-10 font-black tracking-widest uppercase text-[10px]">+ Tambah Album</span>
                <div class="absolute inset-0 bg-white/10 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
            </a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-8">

        @if($albums->count() == 0)
            <div class="flex flex-col items-center justify-center py-32 text-center">
                <div class="w-32 h-32 bg-violet-500/5 text-violet-500/20 rounded-full flex items-center justify-center mb-6 border border-violet-500/10">
                    <i class="fa-solid fa-folder-open text-6xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Album Masih Kosong</h3>
                <p class="text-gray-500 max-w-xs mx-auto mb-8">Mulailah dengan membuat album untuk mengelompokkan kenangan indah Anda.</p>
                <a href="{{ url('/album/tambah') }}" class="bg-gray-800 hover:bg-violet-600 text-white px-8 py-3 rounded-2xl font-bold transition-all duration-300">
                    Buat Album Pertama
                </a>
            </div>
        @else

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($albums as $album)
                <a href="{{ url('/album/'.$album->id.'/foto') }}" class="album-card group rounded-[2.5rem] overflow-hidden p-4">
                    
                    <div class="relative h-48 rounded-[2rem] folder-gradient flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 opacity-20 group-hover:scale-125 transition-transform duration-700" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 20px 20px;"></div>
                        
                        <i class="fa-solid fa-folder text-white/40 text-7xl group-hover:scale-110 group-hover:text-white/60 transition-all duration-500"></i>
                        
                        <div class="absolute bottom-4 right-4 bg-black/30 backdrop-blur-md px-3 py-1 rounded-full border border-white/10 text-[10px] font-bold">
                            FOLDER
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="font-extrabold text-white text-lg mb-2 group-hover:text-violet-400 transition-colors truncate">{{ $album->nama_album }}</h3>
                        <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed font-medium mb-4">{{ $album->deskripsi ?? 'Tidak ada deskripsi album.' }}</p>
                        
                        <div class="flex items-center justify-between mt-auto">
                            <span class="text-[10px] font-black text-gray-600 uppercase tracking-widest">Klik untuk buka</span>
                            <div class="w-8 h-8 rounded-full bg-violet-500/10 flex items-center justify-center text-violet-500 group-hover:bg-violet-500 group-hover:text-white transition-all">
                                <i class="fa-solid fa-chevron-right text-xs"></i>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

        @endif

    </main>

    <footer class="max-w-7xl mx-auto p-8 border-t border-gray-800/50 mt-12 text-center">
        <p class="text-xs font-bold text-gray-600 tracking-widest uppercase">© 2026 GalleryPro Management System</p>
    </footer>

</body>
</html>