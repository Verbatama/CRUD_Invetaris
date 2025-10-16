<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::all();
        return view('inventories.index', compact('inventories'));
    }

    public function create()
    {
        return view('inventories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:inventories',
            'nama_barang' => 'required',
            'jumlah' => 'required|integer',
            'lokasi' => 'required',
            'kondisi' => 'required',
            'tanggal_masuk' => 'required|date',
        ]);

        Inventory::create($request->all());
        return redirect()->route('inventories.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Inventory $inventory)
    {
        return view('inventories.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'kode_barang' => 'required|unique:inventories,kode_barang,' . $inventory->id,
            'nama_barang' => 'required',
            'jumlah' => 'required|integer',
            'lokasi' => 'required',
            'kondisi' => 'required',
            'tanggal_masuk' => 'required|date',
        ]);

        $inventory->update($request->all());
        return redirect()->route('inventories.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventories.index')->with('success', 'Data berhasil dihapus');
    }
}
