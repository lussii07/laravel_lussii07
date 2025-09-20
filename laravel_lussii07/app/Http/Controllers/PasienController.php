<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\RumahSakit;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rumahSakit = RumahSakit::all();
        $pasien = Pasien::with('rumahSakit')->get();

        return view('pasien.index', compact('pasien', 'rumahSakit'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rumahSakit = RumahSakit::all();
        return view('pasien.create', compact('rumahSakit'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien'    => 'required|string|max:255',
            'alamat'         => 'required|string',
            'no_telp'        => 'required|string|max:30',
            'rumah_sakit_id' => 'required|exists:rumah_sakit,id'
        ]);

        Pasien::create($request->all());

        return redirect()->route('pasien.index')
            ->with('success', 'Pasien berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pasien = Pasien::with('rumahSakit')->findOrFail($id);
        return view('pasien.show', compact('pasien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pasien = Pasien::findOrFail($id);
        $rumahSakit = RumahSakit::all();
        return view('pasien.edit', compact('pasien', 'rumahSakit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_pasien'    => 'required|string|max:255',
            'alamat'         => 'required|string',
            'no_telp'        => 'required|string|max:30',
            'rumah_sakit_id' => 'required|exists:rumah_sakit,id'
        ]);

        $pasien = Pasien::findOrFail($id);
        $pasien->update($request->all());

        return redirect()->route('pasien.index')
            ->with('success', 'Data Pasien berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pasien = Pasien::find($id);

        if (!$pasien) {
            return response()->json([
                'success' => false,
                'message' => 'Data pasien tidak ditemukan'
            ], 404);
        }

        try {
            $pasien->delete();
            return response()->json([
                'success' => true,
                'message' => 'Pasien berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus pasien'
            ], 500);
        }
    }

    /**
     * Filter pasien by rumah sakit (AJAX, JSON).
     */
    public function filterByRumahSakit(Request $request)
    {
        $query = Pasien::with('rumahSakit')
            ->when($request->rumah_sakit_id, function ($q) use ($request) {
                $q->where('rumah_sakit_id', $request->rumah_sakit_id);
            });

        $pasien = $query->get()->map(function($p){
            return [
                'id' => $p->id,
                'nama_pasien' => $p->nama_pasien,
                'alamat' => $p->alamat,
                'no_telp' => $p->no_telp,
                'rumah_sakit' => $p->rumahSakit ? ['nama_rumah_sakit' => $p->rumahSakit->nama_rumah_sakit] : null,
            ];
        });

        return response()->json(['pasien' => $pasien]);
    }
}
