<?php

namespace App\Http\Controllers;

use App\Models\Aplikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AplikasiController extends Controller
{
    // Menampilkan semua data aplikasi
    public function index()
    {
        $aplikasis = Aplikasi::latest()->get();

        return view('admin.aplikasi.index', compact('aplikasis'));
    }

    // Menampilkan form tambah aplikasi
    public function create()
    {
        return view('admin.aplikasi.create');
    }

    // Menyimpan data aplikasi
    public function store(Request $request)
    {
        $request->validate([
            'id_aplikasi' => 'required|string|max:50|unique:aplikasis,id_aplikasi',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_aplikasi' => 'required|string|max:100',
            'developer' => 'required|string|max:100',
            'versi' => 'required|string|max:50',
            'deskripsi' => 'required|string',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('aplikasi', 'public');
        }

        Aplikasi::create($data);

        return redirect()->route('aplikasi.index')
            ->with('success', 'Data aplikasi berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Aplikasi $aplikasi)
    {
        return view('admin.aplikasi.edit', compact('aplikasi'));
    }

    // Memperbarui data aplikasi
    public function update(Request $request, Aplikasi $aplikasi)
    {
        $request->validate([
            'id_aplikasi' => 'required|string|max:50|unique:aplikasis,id_aplikasi,' . $aplikasi->id,
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_aplikasi' => 'required|string|max:100',
            'developer' => 'required|string|max:100',
            'versi' => 'required|string|max:50',
            'deskripsi' => 'required|string',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($aplikasi->gambar) {
                Storage::disk('public')->delete($aplikasi->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('aplikasi', 'public');
        }

        $aplikasi->update($data);

        return redirect()->route('aplikasi.index')
            ->with('success', 'Data aplikasi berhasil diperbarui!');
    }

    // Menghapus data aplikasi
    public function destroy(Aplikasi $aplikasi)
    {
        if ($aplikasi->gambar) {
            Storage::disk('public')->delete($aplikasi->gambar);
        }

        $aplikasi->delete();

        return redirect()->route('aplikasi.index')
            ->with('success', 'Data aplikasi berhasil dihapus!');
    }
}
