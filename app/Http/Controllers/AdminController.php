<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Tempat;

class AdminController extends Controller
{
    public function index()
    {
        $totalKategori = Kategori::count();

        $totalTempat = Tempat::count();

        return view('admin.dashboard', compact(
            'totalKategori',
            'totalTempat'
        ));
    }
}
