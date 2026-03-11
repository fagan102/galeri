<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto - GalleryPro Dark</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #0b0f1a; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(22, 27, 44, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-6 text-slate-200">

    <div class="max-w-xl w-full">
        <div class="mb-6">
            <a href="/dashboard" class="inline-flex items-center text-xs font-bold text-gray-500 hover:text-indigo-400 transition-all uppercase tracking-widest group">
                <i class="fa-solid fa-arrow-left mr-3 p-3 bg-gray-800/50 rounded-full group-hover:-translate-x-1 transition-transform"></i>
                Kembali
            </a>
        </div>

        <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-2xl">
            <div class="bg-indigo-600 p-8 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <h2 class="text-2xl font-black flex items-center gap-3 tracking-tight">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        UPLOAD FOTO
                    </h2>
                    <p class="text-indigo-100 text-xs mt-1 font-medium uppercase tracking-wider opacity-80">Abadikan momen ke dalam sistem</p>
                </div>
                <div class="absolute -right-10 -top-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            </div>

            <form action="/foto/store" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                @csrf

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-1">Judul Karya</label>
                    <input type="text" name="judul" placeholder="Berikan nama yang menarik..." 
                        class="w-full px-5 py-4 bg-[#0b0f1a] border border-gray-800 rounded-2xl text-white placeholder:text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition" required>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-1">Cerita di Baliknya</label>
                    <textarea name="deskripsi" rows="3" placeholder="Tuliskan deskripsi singkat..." 
                        class="w-full px-5 py-4 bg-[#0b0f1a] border border-gray-800 rounded-2xl text-white placeholder:text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition resize-none"></textarea>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] ml-1">Pilih Album</label>
                    <div class="relative">
                        <select name="album_id" 
                            class="w-full px-5 py-4 bg-[#0b0f1a] border border-gray-800 rounded-2xl text-white focus:ring-2 focus:ring-indigo-500 outline-none appearance-none cursor-pointer transition" required>
                            <option value="" disabled selected>Pilih Folder Tujuan...</option>
                            @foreach($albums as $album)
                            <option value="{{ $album->id }}">{{ $album->nama_album }}</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-gray-600 pointer-events-none"></i>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em] ml-1">File Visual</label>
                    <div class="relative group">
                        <input type="file" name="foto" id="fotoInput" accept="image/*"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required>
                        <div id="dropZone" class="w-full py-8 border-2 border-dashed border-gray-800 group-hover:border-indigo-500 bg-[#0b0f1a]/50 rounded-[2rem] transition-all flex flex-col items-center justify-center gap-3">
                            <div id="previewContainer" class="hidden mb-2">
                                <img id="imagePreview" src="#" alt="Preview" class="h-32 rounded-xl border border-gray-700 object-cover shadow-lg">
                            </div>
                            <i id="uploadIcon" class="fa-solid fa-image text-3xl text-gray-700 group-hover:text-indigo-500 transition-colors"></i>
                            <p id="uploadText" class="text-xs font-bold text-gray-600 group-hover:text-gray-400 transition-colors">Klik atau seret foto ke sini</p>
                        </div>
                    </div>
                </div>

                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-black py-4 rounded-2xl shadow-xl shadow-indigo-900/20 transition-all transform active:scale-[0.98] uppercase tracking-widest text-xs">
                    Konfirmasi & Upload
                </button>

            </form>
        </div>
    </div>

    <script>
        const fotoInput = document.getElementById('fotoInput');
        const imagePreview = document.getElementById('imagePreview');
        const previewContainer = document.getElementById('previewContainer');
        const uploadIcon = document.getElementById('uploadIcon');
        const uploadText = document.getElementById('uploadText');

        fotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                    uploadIcon.classList.add('hidden');
                    uploadText.innerText = file.name;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>

</body>
</html>