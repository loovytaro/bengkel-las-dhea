<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Galeri;
use App\Models\Aktivitas;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $galeri = Galeri::latest()->get();

        return view('galeri.index', compact('galeri'));
    }

    public function publik()
    {
        $galeri = Galeri::latest()->get();

        return view('pengunjung.galeri', compact('galeri'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('galeri.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nama_galeri' => 'required|string|max:100',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $foto = $request->file('foto')->store('galeri', 'public');

        $galeri = Galeri::create([
            'id_admin' => session('admin_id'),
            'nama_galeri' => $request->nama_galeri,
            'foto' => $foto,
        ]);

        Aktivitas::create([
            'nama_admin' => session('admin_username'),
            'role_admin' => session('admin_role'),
            'aktivitas' => 'Galeri ditambahkan',
            'detail' => 'Foto "' . $galeri->nama_galeri . '" ditambahkan ke galeri',
        ]);

        return redirect()
            ->route('galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $galeri = Galeri::findOrFail($id);

        return view('galeri.edit', compact('galeri'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'nama_galeri' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $galeri = Galeri::findOrFail($id);

        $data = [
            'id_admin' => session('admin_id'),
            'nama_galeri' => $request->nama_galeri,
        ];

        if ($request->hasFile('foto')) {

            if ($galeri->foto) {
                Storage::disk('public')->delete($galeri->foto);
            }

            $data['foto'] = $request->file('foto')->store('galeri', 'public');
        }

        $galeri->update($data);

        Aktivitas::create([
            'nama_admin' => session('admin_username'),
            'role_admin' => session('admin_role'),
            'aktivitas' => 'Galeri diperbarui',
            'detail' => 'Foto "' . $galeri->nama_galeri . '" diperbarui',
        ]);

        return redirect()
            ->route('galeri.index')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $galeri = Galeri::findOrFail($id);

        if ($galeri->foto) {
            Storage::disk('public')->delete($galeri->foto);
        }

        $namaGaleri = $galeri->nama_galeri;

        $galeri->delete();

        Aktivitas::create([
            'nama_admin' => session('admin_username'),
            'role_admin' => session('admin_role'),
            'aktivitas' => 'Galeri dihapus',
            'detail' => 'Foto "' . $namaGaleri . '" dihapus dari galeri',
        ]);

        return redirect()
            ->route('galeri.index')
            ->with('success', 'Galeri berhasil dihapus.');
    }
}
