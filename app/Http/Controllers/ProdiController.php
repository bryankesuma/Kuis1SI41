<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodi = Prodi::with('fakultas');

        return view('prodi.list-prodi', [
            'prodi' => $prodi
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $listfakultas = 'Fakultas::all()';

        return view('prodi.create-prodi', compact(listFakultas));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($request)
    {
        $validated = $request->validate([
            'fakultas_id' => ['required', 'exists:fakultas,id'],
            'nama_prodi' => ['required'],
            'nama_kaprodi' => ['required'],
            'alias_prodi' => ['required'],
            'photo_kaprodi' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048']
        ], [
            'nama_prodi.required'=> 'Nama Prodi Wajib di isi, tidak boleh kosong',
            'nama_kaprodi.required' => 'Nama Kaprodi Wajib di isi',
            'alias_prodi.required' => 'Alias Prodi Wajib di isi',
            'photo_kaprodi.image' => 'File harus berupa gambar',
            'photo_kaprodi.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'photo_kaprodi.max' => 'Ukuran gambar maksimal 2MB',
            'fakultas_id.required' => 'Fakultas Wajib di pilih',
            'fakultas_id.exists' => 'Fakultas tidak valid'
        ]);

        $photoKaprodi = Storage::disk("public")->putfFile('prodi', $request->file('photo_kaprodi'));

        $validated['photo_kaprodi'] = $photoKaprodi;

        $photoPath = null;
        if ($request->hasFile('photo_kaprodi')) {
            $photoPath = Storage::disk('public')->putFile('prodi', $request->file('photo_kaprodi'));
        }

        Prodi::create([
            'nama_prodi' => $request->nama_prodi,
            'nama_kaprodi' => $request->nama_kaprodi,
            'alias_prodi' => $request->alias_prodi,
            'photo_kaprodi' => $photoPath,
            'fakultas_id' => $request->fakultas_id
        ]);

        return redirect('/prodi')
        ->with('success', "prodi berhasil di simpan");
    }

    /**
     * Display the specified resource.
     */
    public function show(Prodi $prodi)
    {
        return view('prodi.detail-prodi', [
            'prodi' => $prodi
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prodi $prodi)
    {
        return view('prodi.edit-prodi', [
            'prodi' => $prodi,
            'fakultas' => $fakultas
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prodi $prodi)
    {
        $validated = $request->validate([
            'fakultas_id' => ['required', 'exists:fakultas,id'],
            'nama_prodi' => ['required'],
            'nama_kaprodi' => ['required'],
            'alias_prodi' => ['required'],
            'photo_kaprodi' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048']
        ], [
            'nama_prodi.required'=> 'Nama Prodi Wajib di isi, tidak boleh kosong',
            'nama_kaprodi.required' => 'Nama Kaprodi Wajib di isi',
            'alias_prodi.required' => 'Alias Prodi Wajib di isi',
            'photo_kaprodi.image' => 'File harus berupa gambar',
            'photo_kaprodi.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'photo_kaprodi.max' => 'Ukuran gambar maksimal 2MB',
            'fakultas_id.required' => 'Fakultas Wajib di pilih',
            'fakultas_id.exists' => 'Fakultas tidak valid'
        ]);

        $photoPath = null;
        if ($request->hasFile('photo_kaprodi')) {
            if($photoPath && Storage::disk('public')->exists($photoPath)){
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = Storage::disk('public')->putFile('prodi', $request->file('photo_kaprodi'));
        }

        Prodi::create([
            'nama_prodi' => $request->nama_prodi,
            'nama_kaprodi' => $request->nama_kaprodi,
            'alias_prodi' => $request->alias_prodi,
            'photo_kaprodi' => $photoPath,
            'fakultas_id' => $request->fakultas_id
        ]);

        return redirect('/prodi')
        ->with('success', "prodi berhasil di simpan");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prodi $prodi)
    {
        if ($prodi->photo_kaprodi && Storage::disk('public')->exists($prodi->photo_kaprodi)) {
            Storage::disk('public')->delete($prodi->photo_kaprodi);
        }

        $prodi->destroy();

        return Redirect()->route('prodi.index');
    }
}


