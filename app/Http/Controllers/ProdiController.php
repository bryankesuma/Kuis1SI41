<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

class FakultasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodi = Prodi::orderBy('created_at', 'desc')->get();
        return view('prodi.list-prodi', compact('prodi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('prodi.add-prodi');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_prodi' => ['required', 'min:3'],
            'nama_kaprodi' => ['required', 'min:3'],
            'alias_kaprodi' => ['required', 'min:3']
        ]);

        Fakultas::create([
            'nama' => $request->nama_prodi,
            'kaprodi' => $request->nama_kaprodi,
            'alias' => $request->alias_prodi
        ]);

        return redirect('prodi')->with('success', "data berhasil di simpan");;
    }

    /**
     * Display the specified resource.
     */
    public function show(Prodi $prodi)
    {
        return view('fakultas.detail-prodi', compact('prodi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fakultas $fakulta)
    {
        return view('fakultas.edit-fakultas', [
            'fakultas' => $fakulta
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fakultas $fakulta)
    {
        $request->validate([
        'nama_fakultas' => ['required', 'min:3'],
         'nama_dekan' => ['required', 'min:3']
        ]);

        Fakultas::create([
            'nama' => $request->nama_fakultas,
            'dekan' => $request->nama_dekan
        ]);
        $fakulta->update([
            'nama' => $request->nama_fakultas,
            'dekan' => $request->nama_dekan
        ]);

        return redirect('/fakultas')->with('success', "data berhasil di edit");;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fakultas $fakulta)
    {
        $fakulta->delete(0);

        return Redirect()->back()->with('success', "data berhasil di hapus");
    }
}
