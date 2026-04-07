<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // =========================
    // ADMIN VIEW
    // =========================
    public function index(Request $request)
    {
        $search = $request->search;

        $bukus = Buku::when($search, function($q) use ($search){
            $q->where('judul','like',"%$search%")
              ->orWhere('penulis','like',"%$search%");
        })->latest()->get();

        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_buku'     => 'required|unique:bukus',
            'judul'         => 'required',
            'penulis'       => 'required',
            'penerbit'      => 'required',
            'tahun_terbit'  => 'required|digits:4|integer',
        ]);

        // Default stok 1
        Buku::create(array_merge($request->all(), ['stok' => 1]));

        return redirect()->route('buku.index')
            ->with('success','Buku berhasil ditambah');
    }

    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'kode_buku'     => 'required|unique:bukus,kode_buku,' . $id,
            'judul'         => 'required',
            'penulis'       => 'required',
            'penerbit'      => 'required',
            'tahun_terbit'  => 'required|digits:4|integer',
        ]);

        $buku->update(array_merge($request->all(), ['stok' => 1]));

        return redirect()->route('buku.index')
            ->with('success','Buku berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return back()->with('success','Buku dihapus');
    }
}
