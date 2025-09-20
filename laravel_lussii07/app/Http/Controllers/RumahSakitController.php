<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RumahSakit;

class RumahSakitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rumahSakit = RumahSakit::all();
        return view('rumah-sakit.index', compact('rumahSakit'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rumah-sakit.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required',
            'alamat' => 'required',
            'email' => 'required|email',
            'telepon' => 'required'
        ]);

        RumahSakit::create($request->all());

        return redirect()->route('rumah-sakit.index')
            ->with('success', 'Rumah sakit berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $rumahSakit = RumahSakit::findOrFail($id);
        return view('rumah-sakit.show', compact('rumahSakit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $rumahSakit = RumahSakit::findOrFail($id);
        return view('rumah-sakit.edit', compact('rumahSakit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required',
            'alamat' => 'required',
            'email' => 'required|email',
            'telepon' => 'required'
        ]);

        $rumahSakit = RumahSakit::findOrFail($id);
        $rumahSakit->update($request->all());

        return redirect()->route('rumah-sakit.index')
            ->with('success', 'Data Rumah sakit berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $rumahSakit = RumahSakit::find($id);

    if (!$rumahSakit) {
        return response()->json([
            'success' => false,
            'message' => 'Data rumah sakit tidak ditemukan'
        ], 404);
    }

    $rumahSakit->delete();

    return response()->json([
        'success' => true,
        'message' => 'Rumah sakit berhasil dihapus'
    ]);
    }
}
