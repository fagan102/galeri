<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto - Dark Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #0b0f1a; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav { background: rgba(11, 15, 26, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .photo-card { background: #161b2c; border: 1px solid rgba(255,255,255,0.05); transition: all 0.3s ease; }
        .photo-card:hover { border-color: rgba(59, 130, 246, 0.3); transform: translateY(-4px); }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    </style>
</head>
<body class="min-h-screen text-slate-200">

    <nav class="glass-nav sticky top-0 z-50 px-6 h-20 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-900/40">
                <i class="fa-solid fa-images text-white"></i>
            </div>
            <h2 class="text-xl font-black tracking-tighter text-white uppercase">Feed<span class="text-blue-500">Galeri</span></h2>
        </div>
        <div class="flex items-center gap-4">
            <a href="/foto/tambah" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-xl text-xs font-black tracking-widest transition-all active:scale-95 shadow-lg shadow-blue-900/20">
                + UPLOAD
            </a>
            <a href="/logout" class="text-gray-500 hover:text-rose-500 transition text-sm font-bold">LOGOUT</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6 md:p-8">
        
        <div class="mb-10">
            <a href="/dashboard" class="inline-flex items-center text-xs font-black tracking-[0.2em] text-gray-500 hover:text-blue-400 transition-all uppercase group">
                <i class="fa-solid fa-arrow-left mr-3 p-3 bg-gray-800/50 rounded-full group-hover:-translate-x-1 transition-transform"></i>
                Dashboard
            </a>
        </div>
        
        @if($foto->count() == 0)
            <div class="flex flex-col items-center justify-center py-32 text-center">
                <div class="w-24 h-24 bg-gray-800/50 text-gray-700 rounded-full flex items-center justify-center mb-6 border border-gray-700/30">
                    <i class="fa-solid fa-camera-retro text-4xl"></i>
                </div>
                <p class="text-gray-500 text-lg font-medium italic">Belum ada karya yang dibagikan.</p>
                <a href="/foto/tambah" class="mt-4 text-blue-400 font-bold hover:text-blue-300">Mulai unggah foto pertama?</a>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($foto as $f)
            <div class="photo-card rounded-[2.5rem] overflow-hidden flex flex-col group/card">
                
                <div class="p-5 flex justify-between items-center bg-white/[0.02]">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-[10px] font-black text-white">
                            {{ substr($f->user->name, 0, 2) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-sm leading-tight tracking-tight">{{ $f->judul }}</h4>
                            <p class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">By {{ $f->user->name }}</p>
                        </div>
                    </div>
                    @if(auth()->user()->role == 'admin' || auth()->id() == $f->user_id)
                        <a href="/foto/hapus/{{ $f->id }}" onclick="return confirm('Hapus foto ini?')" class="text-gray-600 hover:text-rose-500 transition-colors p-2">
                            <i class="fa-solid fa-trash-can text-sm"></i>
                        </a>
                    @endif
                </div>

                <div class="aspect-[4/5] bg-[#0b0f1a] overflow-hidden relative">
                    <img src="/foto/{{ $f->file }}" alt="{{ $f->judul }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover/card:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#161b2c] via-transparent to-transparent opacity-60"></div>
                </div>

                <div class="p-6 flex-grow flex flex-col">
                    <div class="flex items-center gap-6 mb-4">
                        <button onclick="likeFoto({{ $f->id }})" id="btn-like-{{ $f->id }}" class="flex items-center gap-2 group/like outline-none">
                            <i id="icon-like-{{ $f->id }}" class="fa-solid fa-heart {{ $f->likes->where('user_id', auth()->id())->count() > 0 ? 'text-rose-500' : 'text-gray-700' }} text-xl transition-all group-active/like:scale-150"></i>
                            <span id="count-like-{{ $f->id }}" class="text-xs font-black text-gray-400 uppercase tracking-tighter">{{ $f->likes->count() }} Likes</span>
                        </button>
                    </div>
                    
                    <p class="text-gray-400 text-sm mb-6 leading-relaxed line-clamp-2 italic font-medium">"{{ $f->deskripsi }}"</p>

                    <div class="space-y-3 max-h-40 overflow-y-auto mb-6 pr-2 custom-scrollbar">
                        <h5 class="text-[10px] font-black text-blue-500/50 uppercase tracking-[0.2em] mb-3">Komentar Terbaru</h5>
                        @foreach($f->komentar as $k)
                            <div class="text-xs bg-white/[0.03] p-3 rounded-2xl relative group/comment border border-transparent hover:border-gray-700 transition-all">
                                <span class="font-black text-blue-400 mr-2 uppercase tracking-tighter">{{ $k->user->name }}</span> 
                                <span class="text-gray-300 leading-relaxed">{{ $k->komentar }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-auto pt-4 border-t border-white/[0.05]">
                        <form action="/komentar/store" method="POST" class="flex gap-2">
                            @csrf
                            <input type="hidden" name="foto_id" value="{{ $f->id }}">
                            <input type="text" name="komentar" placeholder="Tulis komentar..." 
                                class="flex-grow bg-[#0b0f1a] px-4 py-3 rounded-xl border border-gray-800 text-xs text-white placeholder:text-gray-700 focus:ring-1 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
                            <button type="submit" class="bg-gray-800 hover:bg-blue-600 text-white w-10 h-10 rounded-xl transition flex items-center justify-center">
                                <i class="fa-solid fa-paper-plane text-xs"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </main>

    <script>
        async function likeFoto(id) {
            try {
                const response = await fetch(`/foto/like/${id}`);
                if (response.ok) {
                    const icon = document.getElementById(`icon-like-${id}`);
                    const countSpan = document.getElementById(`count-like-${id}`);
                    
                    if (icon.classList.contains('text-rose-500')) {
                        icon.classList.replace('text-rose-500', 'text-gray-700');
                        countSpan.innerText = (parseInt(countSpan.innerText) - 1) + ' Likes';
                    } else {
                        icon.classList.replace('text-gray-700', 'text-rose-500');
                        countSpan.innerText = (parseInt(countSpan.innerText) + 1) + ' Likes';
                    }

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'bottom-end',
                        showConfirmButton: false,
                        timer: 1500,
                        background: '#161b2c',
                        color: '#fff'
                    });
                    Toast.fire({ icon: 'success', title: 'Update berhasil' });
                }
            } catch (error) { console.error('Error:', error); }
        }
    </script>
</body>
</html>