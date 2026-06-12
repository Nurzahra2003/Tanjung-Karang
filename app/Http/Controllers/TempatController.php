<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tempat;
use App\Models\Kategori;

class TempatController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $tempat = Tempat::with('kategori')->get();

        return view('admin.tempat.index', compact('tempat'));
    }

    // FORM TAMBAH
    public function create()
    {
        $kategori = Kategori::all();

        return view('admin.tempat.create', compact('kategori'));
    }

    // SIMPAN
    public function store(Request $request)
    {
        $gambar = null;

        if($request->hasFile('gambar')){
            $file = $request->file('gambar');
            $gambar = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images'), $gambar);
        }

        Tempat::create([
            'nama_tempat' => $request->nama_tempat,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
            'kategori_id' => $request->kategori_id
        ]);

        return redirect()->route('tempat.index')
            ->with('success','Tempat berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $tempat = Tempat::findOrFail($id);
        $kategori = Kategori::all();

        return view('admin.tempat.edit', compact('tempat','kategori'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $tempat = Tempat::findOrFail($id);

        $gambar = $tempat->gambar;

        if($request->hasFile('gambar')){
            $file = $request->file('gambar');
            $gambar = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images'), $gambar);
        }

        $tempat->update([
            'nama_tempat' => $request->nama_tempat,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
            'kategori_id' => $request->kategori_id
        ]);

        return redirect()->route('tempat.index')
            ->with('success','Tempat berhasil diupdate');
    }

    // HAPUS
    public function destroy($id)
    {
        $tempat = Tempat::findOrFail($id);
        $tempat->delete();

        return redirect()->route('tempat.index')
            ->with('success','Tempat berhasil dihapus');
    }
}
