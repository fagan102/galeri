<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::all();
        return view('album', compact('albums'));
    }

   public function create()
{
    return view('auth.tambah_album');
}

    public function store(Request $request)
    {
        $album = Album::create([
            'nama_album' => $request->nama_album,
            'deskripsi' => $request->deskripsi,
            'user_id' => auth()->id()
        ]);

        // setelah membuat album langsung ke upload foto
        return redirect('/foto/tambah/'.$album->id);
    }
}