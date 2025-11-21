<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    public function index()
    {
        $rumahSakit = RumahSakit::latest()->get();
        return view('rumah-sakit.index', compact('rumahSakit'));
    }

    public function create()
    {
        return view('rumah-sakit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required',
            'alamat' => 'required',
            'email' => 'required|email',
            'telepon' => 'required',
        ]);

        RumahSakit::create($request->all());

        return redirect()->route('rumah-sakit.index')->with('success', 'Data rumah sakit berhasil ditambahkan.');
    }

    public function show(RumahSakit $rumahSakit)
    {
        return view('rumah-sakit.show', compact('rumahSakit'));
    }

    public function edit(RumahSakit $rumahSakit)
    {
        return view('rumah-sakit.edit', compact('rumahSakit'));
    }

    public function update(Request $request, RumahSakit $rumahSakit)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required',
            'alamat' => 'required',
            'email' => 'required|email',
            'telepon' => 'required',
        ]);

        $rumahSakit->update($request->all());

        return redirect()->route('rumah-sakit.index')->with('success', 'Data rumah sakit berhasil diperbarui.');
    }

    public function destroy(RumahSakit $rumahSakit)
    {
        $rumahSakit->delete();
        return redirect()->route('rumah-sakit.index')->with('success', 'Data rumah sakit berhasil dihapus.');
    }

    public function destroyAjax($id)
    {
        try {
            $rumahSakit = RumahSakit::findOrFail($id);
            $rumahSakit->delete();
            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data.'], 500);
        }
    }
}
