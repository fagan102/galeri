<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komentar;

class KomentarController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'foto_id' => 'required|exists:fotos,id',
            'komentar' => 'required|string',
        ]);

        Komentar::create([
            'foto_id' => $request->foto_id,
            'user_id' => auth()->id(),
            'komentar' => $request->komentar,
        ]);

        return redirect('/galeri');
    }

    public function destroy($id)
    {
        $komentar = Komentar::findOrFail($id);

        if(auth()->user()->role == 'admin' || $komentar->user_id == auth()->id()){
            $komentar->delete();
        }

        return redirect('/galeri');
    }
}