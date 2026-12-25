<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $barangs = Barang::with('kategori')
            ->when($search, function ($query, $search) {
                $query->where('kode_barang', 'like', "%{$search}%")
                      ->orWhere('nama_barang', 'like', "%{$search}%");
            })
            ->orderBy('kode_barang')
            ->paginate(10)
            ->withQueryString();

        return view('barang.index', compact('barangs', 'search'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:20|unique:barang,kode_barang',
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori,id',
            'tahun_pengadaan' => 'required|integer|digits:4|min:2000|max:2026',
            'jumlah' => 'required|integer|min:0|max:9999',
            'lokasi' => 'nullable|string',
        ], [
            'kode_barang.unique' => 'Kode barang sudah terdaftar, silakan gunakan kode lain.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        $barang->load('kategori');

        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:20|unique:barang,kode_barang,' . $barang->id,
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori,id',
            'tahun_pengadaan' => 'required|integer|digits:4|min:2000|max:2026',
            'jumlah' => 'required|integer|min:0|max:9999',
            'lokasi' => 'nullable|string',
        ], [
            'kode_barang.unique' => 'Kode barang sudah terpakai oleh data lain.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $namaBarang = $barang->nama_barang;
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', "Data barang \"{$namaBarang}\" berhasil dihapus.");
    }
}