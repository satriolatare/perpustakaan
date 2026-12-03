<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Kategori extends Model
{
    protected $fillable = ['nama'];
    public function bukus(): BelongsToMany
{
    return $this->belongsToMany(Buku::class, 'buku_kategori')->withTimestamps();
}
}
