<?php

namespace App\Http\Controllers;

use App\Models\barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // ambil data dari model barang dengan eloquent model
        $barangs = barang::all();
        // passing data ke view
        return view('barang.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi form
        $validated = $request->validate([
            'nama_barang' => 'required',
            'satuan' => 'required',
            'harga' => 'required|integer',
        ]);

        // menambahkan data barang dengan eloquent model
        barang::create($validated);
        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil ditambahkan');

    }

    /**
     * Display the specified resource.
     */
    public function show(barang $barang)
    {
        //ambil da
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(barang $barang)
    {
        //
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, barang $barang)
    {
        //update data barang berdasarkan id dengan eloquent model
        $validated = $request->validate([
            'nama_barang' => 'required',
            'satuan' => 'required',
            'harga' => 'required|integer',
        ]);
        $barang->update($validated);
        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(barang $barang)
    {
        //hapus data berdasarkan id dengan eloquent model
        $barang->delete();
        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil dihapus');
    }
}
