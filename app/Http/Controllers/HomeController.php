<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Tempat;

class HomeController extends Controller
{
    // Homepage
    public function index()
    {
        $kategori = Kategori::all();

        $tempat = Tempat::all();

        return view('home', compact('kategori', 'tempat'));
    }

    // Detail tempat
    public function detail($id)
    {
        $tempat = Tempat::findOrFail($id);

        return view('detail', compact('tempat'));
    }

    // Filter kategori
    public function kategori($id)
    {
        $kategori = Kategori::findOrFail($id);

        $tempat = Tempat::where('kategori_id', $id)->get();

        return view('kategori', compact('kategori', 'tempat'));
    }
}
