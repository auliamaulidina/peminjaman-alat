<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function create()
    {
        return view('alat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required'
        ]);

        Alat::create([
            'nama_alat' => $request->nama_alat
        ]);

        return redirect()->back()->with('success', 'Alat berhasil ditambahkan');
    }
}
