<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasien = Pasien::with('rumahSakit')->latest()->get();
        $rumahSakit = RumahSakit::all();
        return view('pasien.index', compact('pasien', 'rumahSakit'));
    }

    public function create()
    {
        $rumahSakit = RumahSakit::all();
        return view('pasien.create', compact('rumahSakit'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'alamat' => 'required',
            'no_telpon' => 'required',
            'rumah_sakit_id' => 'required|exists:rumah_sakit,id',
        ]);

        Pasien::create($request->all());

        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function show(Pasien $pasien)
    {
        return view('pasien.show', compact('pasien'));
    }

    public function edit(Pasien $pasien)
    {
        $rumahSakit = RumahSakit::all();
        return view('pasien.edit', compact('pasien', 'rumahSakit'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'alamat' => 'required',
            'no_telpon' => 'required',
            'rumah_sakit_id' => 'required|exists:rumah_sakit,id',
        ]);

        $pasien->update($request->all());

        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil dihapus.');
    }

    public function destroyAjax($id)
    {
        try {
            $pasien = Pasien::findOrFail($id);
            $pasien->delete();
            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data.'], 500);
        }
    }

    public function filterAjax(Request $request)
    {
        $rumahSakitId = $request->get('rumah_sakit_id');

        $query = Pasien::with('rumahSakit');

        if ($rumahSakitId && $rumahSakitId != '') {
            $query->where('rumah_sakit_id', $rumahSakitId);
        }

        $pasien = $query->latest()->get();

        return response()->json(['success' => true, 'data' => $pasien]);
    }
}
