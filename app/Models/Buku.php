<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul', 'slug', 'penulis', 'penerbit', 'tahun',
        'isbn', 'jumlah', 'jumlah_tersedia', 'kategori_id',
        'cover', 'deskripsi',
    ];

    protected static function booted()
    {
        static::creating(function ($buku) {
            $buku->slug = Str::slug($buku->judul);
        });
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}