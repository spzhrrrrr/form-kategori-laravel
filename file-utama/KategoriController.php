<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function create()
    {
        $kategoris = Kategori::latest()->get();
        return view('kategori.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        Kategori::create($data);

        return redirect()
            ->route('kategori.create')
            ->with('success', 'Kategori berhasil disimpan ke database!');
    }
}
