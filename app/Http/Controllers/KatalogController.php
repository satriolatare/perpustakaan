<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::orderBy('nama')->get();

        $buku = Buku::with('kategoris')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('judul', 'like', "%{$q}%")
                        ->orWhere('penulis', 'like', "%{$q}%");
                });
            })
            ->when($request->kategori, function ($query, $id) {
                $query->whereHas('kategoris', function ($k) use ($id) {
                    $k->where('kategoris.id', $id);
                });
            })
            ->orderBy('judul')
            ->get();

        return view('katalog.index', compact('buku', 'kategori'));
    }
}