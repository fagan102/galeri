<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Album Baru - Dark Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #0b0f1a; }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen p-4">

    <div class="bg-[#161b2c] p-8 md:p-10 rounded-[2.5rem] shadow-2xl w-full max-w-lg border border-gray-800 transition-all">
        
        <div class="mb-8">
            <div class="flex items-center gap-4 mb-2">
                <div class="w-12 h-12 bg-violet-500/10 rounded-2xl flex items-center justify-center border border-violet-500/20 text-violet-500">
                    <i class="fa-solid fa-folder-plus text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold text-white tracking-tight">Buat Album</h2>
                    <p class="text-gray-400 text-sm italic">Kelompokkan foto kenangan Anda.</p>
                </div>
            </div>
        </div>

        <form action="/album/store" method="POST" class="space-y-6">
            @csrf

            <div class="space-y-2">
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Nama Album</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500 group-focus-within:text-violet-500 transition-colors">
                        <i class="fa-solid fa-tag"></i>
                    </span>
                    <input type="text" name="nama_album" placeholder="Misal: Liburan Bali 2024" 
                        class="w-full pl-12 pr-4 py-3.5 bg-[#0b0f1a] border border-gray-700 rounded-2xl text-white placeholder:text-gray-600 focus:ring-2 focus:ring-violet-500 focus:border-transparent outline-none transition duration-300"
                        required>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Deskripsi Singkat</label>
                <div class="relative group">
                    <span class="absolute top-4 left-0 flex items-center pl-4 text-gray-500 group-focus-within:text-violet-500 transition-colors">
                        <i class="fa-solid fa-align-left"></i>
                    </span>
                    <textarea name="deskripsi" rows="4" placeholder="Ceritakan sedikit tentang album ini..." 
                        class="w-full pl-12 pr-4 py-3.5 bg-[#0b0f1a] border border-gray-700 rounded-2xl text-white placeholder:text-gray-600 focus:ring-2 focus:ring-violet-500 focus:border-transparent outline-none transition duration-300 resize-none"></textarea>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="/album" class="flex-1 text-center bg-gray-800 hover:bg-gray-700 text-gray-300 font-bold py-4 rounded-2xl transition duration-300">
                    Batal
                </a>
                <button type="submit" 
                    class="flex-[2] bg-violet-600 hover:bg-violet-500 text-white font-bold py-4 rounded-2xl shadow-lg shadow-violet-900/20 transition-all duration-300 transform active:scale-[0.98]">
                    Simpan Album
                </button>
            </div>
        </form>
    </div>

</body>
</html>