<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;

    // Nama tabel, opsional kalau sesuai default "fotos"
    protected $table = 'fotos';

    // Field yang bisa diisi mass assignment
    protected $fillable = [
        'judul',
        'deskripsi',
        'file',
        'user_id',
        'album_id',
    ];

    /**
     * Relasi ke User (pemilik foto)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Album
     */
    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    /**
     * Relasi ke komentar
     */
    public function komentar()
{
    return $this->hasMany(Komentar::class);
}

    /**
     * Relasi ke like
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}