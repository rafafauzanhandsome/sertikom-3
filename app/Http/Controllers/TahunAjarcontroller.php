<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tahun_ajar;

class TahunAjarController extends Controller
{
    public function index()
    {
        $tahun = Tahun_ajar::all();

        return view('tahun_ajar.index', [
            'tahun' => $tahun
        ]);
    }

    public function create()
    {
        return view('tahun_ajar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_tahun_ajar' => 'required',
            'nama_tahun_ajar' => 'required',
        ]);

        Tahun_ajar::create($request->all());
        return redirect()->route('tahun-ajar.index')->with('success', 'Data tahun ajar berhasil ditambahkan');
    }

    public function edit(Tahun_ajar $tahun_ajar)
    {
        return view('tahun_ajar.edit', compact('tahun_ajar'));
    }

    public function update(Request $request, Tahun_ajar $tahun_ajar)
    {
        $request->validate([
            'kode_tahun_ajar' => 'required',
            'nama_tahun_ajar' => 'required',
        ]);

        $tahun_ajar->update($request->all());
        return redirect()->route('tahun-ajar.index')->with('success', 'Data tahun ajar berhasil diupdate');
    }

    public function destroy(Tahun_ajar $tahun_ajar)
    {
        $tahun_ajar->delete();
        return back()->with('success', 'Data tahun ajar berhasil dihapus');
    }
}
