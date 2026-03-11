<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foto;
use App\Models\Album;

class FotoController extends Controller
{
    // Semua foto
    public function index()
    {
        if(auth()->user()->role == 'admin'){
            $foto = Foto::with(['komentar','likes'])->get();
        } else {
            $foto = Foto::with(['komentar','likes'])
                        ->where('user_id', auth()->id())
                        ->get();
        }

        return view('galeri', compact('foto'));
    }

    // Upload foto
    public function create($album_id = null)
    {
        $albums = Album::all();
        $selectedAlbum = $album_id;

        return view('upload', compact('albums','selectedAlbum'));
    }

    public function store(Request $request)
    {
        $file = $request->file('foto');
        $nama_file = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('foto'), $nama_file);

        Foto::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file' => $nama_file,
            'user_id' => auth()->id(),
            'album_id' => $request->album_id
        ]);

        return redirect('/galeri');
    }

    public function destroy($id)
    {
        $foto = Foto::findOrFail($id);
        $path = public_path('foto/'.$foto->file);
        if(file_exists($path)){
            unlink($path);
        }
        $foto->delete();

        return redirect('/galeri');
    }

    // Tampilkan foto per album
    public function showByAlbum($album_id)
    {
        if(auth()->user()->role == 'admin'){
            $foto = Foto::with(['komentar','likes'])
                        ->where('album_id', $album_id)
                        ->get();
        } else {
            $foto = Foto::with(['komentar','likes'])
                        ->where('album_id', $album_id)
                        ->where('user_id', auth()->id())
                        ->get();
        }

        return view('galeri', compact('foto'));
    }
}