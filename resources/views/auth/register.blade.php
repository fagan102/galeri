<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Dark Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-[#0b0f1a] flex items-center justify-center min-h-screen p-4 py-12">

    <div class="bg-[#161b2c] p-10 rounded-[2.5rem] shadow-2xl w-full max-w-lg border border-gray-800 transition-all">
        
        <div class="flex justify-center mb-6">
            <div class="w-14 h-14 bg-cyan-500/10 rounded-2xl flex items-center justify-center border border-cyan-500/20">
                <i class="fa-solid fa-user-plus text-cyan-500 text-2xl"></i>
            </div>
        </div>

        <h2 class="text-3xl font-extrabold text-center text-white mb-2 tracking-tight">Buat Akun</h2>
        <p class="text-gray-400 text-center text-sm mb-10 font-medium">Bergabunglah untuk kelola inventaris lebih mudah</p>
        
        <form action="/register" method="POST" class="space-y-5">
            @csrf
            
            <div class="space-y-2">
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Nama Lengkap</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500 group-focus-within:text-cyan-500 transition-colors">
                        <i class="fa-solid fa-id-card"></i>
                    </span>
                    <input type="text" name="name" placeholder="Budi Santoso" 
                        class="w-full pl-12 pr-4 py-3.5 bg-[#0b0f1a] border border-gray-700 rounded-2xl text-white placeholder:text-gray-600 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition duration-300"
                        required>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Alamat Email</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500 group-focus-within:text-cyan-500 transition-colors">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" placeholder="nama@email.com" 
                        class="w-full pl-12 pr-4 py-3.5 bg-[#0b0f1a] border border-gray-700 rounded-2xl text-white placeholder:text-gray-600 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition duration-300"
                        required>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Kata Sandi</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500 group-focus-within:text-cyan-500 transition-colors">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" 
                        class="w-full pl-12 pr-4 py-3.5 bg-[#0b0f1a] border border-gray-700 rounded-2xl text-white placeholder:text-gray-600 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition duration-300"
                        required>
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-bold py-4 rounded-2xl shadow-lg shadow-cyan-900/20 transition-all duration-300 transform active:scale-[0.98] mt-4">
                Daftar Sekarang
            </button>
        </form>

        <div class="mt-10 text-center border-t border-gray-800 pt-8">
            <p class="text-gray-500 text-sm">Sudah punya akun? 
                <a href="/login" class="text-cyan-400 font-bold hover:text-cyan-300 transition-colors underline-offset-4 hover:underline">Masuk</a>
            </p>
        </div>
    </div>

</body>
</html>