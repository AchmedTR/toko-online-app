<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        // Mengambil semua data produk dari database
        $produk = Produk::all();

        // Mengirim data ke view
        return view('produk.index', compact('produk'));
    }
}
