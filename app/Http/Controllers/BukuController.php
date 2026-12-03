<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::with('kategoris')->orderBy('id', 'desc')->get();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama')->get();
        return view('buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'penulis' => 'required|max:255',
            'penerbit' => 'nullable|max:255',
            'tahun_terbit' => 'nullable|integer|min:1901|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'nullable|array',
            'kategori_id.*' => 'exists:kategoris,id',
        ]);

        $buku = Buku::create($request->only('judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok'));
        $buku->kategoris()->sync($request->kategori_id ?? []);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        $kategori = Kategori::orderBy('nama')->get();
        return view('buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'penulis' => 'required|max:255',
            'penerbit' => 'nullable|max:255',
            'tahun_terbit' => 'nullable|integer|min:1901|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'nullable|array',
            'kategori_id.*' => 'exists:kategoris,id',
        ]);

        $buku->update($request->only('judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok'));
        $buku->kategoris()->sync($request->kategori_id ?? []);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diubah.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}