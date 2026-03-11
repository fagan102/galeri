<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;

class LikeController extends Controller
{
    public function toggle($foto_id)
    {
        $user_id = auth()->id();

        // Cek apakah user sudah like foto ini
        $like = Like::where('foto_id', $foto_id)
                    ->where('user_id', $user_id)
                    ->first();

        if($like){
            // Kalau sudah like → hapus
            $like->delete();
        } else {
            // Kalau belum like → buat baru
            Like::create([
                'foto_id' => $foto_id,
                'user_id' => $user_id
            ]);
        }

        return redirect()->back();
    }
}