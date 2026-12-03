<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Buku extends Model
{
    protected $fillable = ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok'];
    public function kategoris(): BelongsToMany
{
    return $this->belongsToMany(Kategori::class, 'buku_kategori')->withTimestamps();
}
}


