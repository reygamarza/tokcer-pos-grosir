<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::latest('id_pelanggan')->get();
        return view('owner.pelanggan.index', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:150',
            'kontak'        => 'nullable|string|max:50',
            'alamat'        => 'nullable|string',
            'status_kredit' => 'required|in:diizinkan,tidak',
            'batas_kredit'  => 'required|numeric|min:0',
        ]);

        Pelanggan::create($request->only(['nama', 'kontak', 'alamat', 'status_kredit', 'batas_kredit']));

        return back()->with('success', 'Data pelanggan langganan berhasil ditambahkan!');
    }

    public function updateKredit(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'status_kredit' => 'required|in:diizinkan,tidak',
            'batas_kredit'  => 'required|numeric|min:0',
        ]);

        $pelanggan->update([
            'status_kredit' => $request->status_kredit,
            'batas_kredit'  => $request->batas_kredit,
        ]);

        return back()->with('success', "Limit kredit {$pelanggan->nama} berhasil diperbarui!");
    }
}
