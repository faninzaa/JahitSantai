<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index()
    {
        $layanan = Layanan::latest()->get();

        $data = $layanan->map(function ($l) {
            return [
                'id' => $l->id,
                'nama_layanan' => $l->nama_layanan,
                'gambar' => $l->gambar ? asset('storage/' . $l->gambar) : null,
                'kategori' => $l->kategori,
                'harga' => $l->harga,
                'estimasi_waktu' => $l->estimasi_waktu,
                'deskripsi' => $l->deskripsi,
                'status' => $l->is_published ? 'Aktif' : 'Nonaktif',
                'is_published' => (bool) $l->is_published,
                'created_at' => $l->created_at,
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|string|max:255',
            'estimasi_waktu' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $validated['is_published'] = $request->has('is_published');

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('layanan', 'public');
        }

        $layanan = Layanan::create($validated);

        return response()->json(['message' => 'Layanan ditambahkan', 'data' => $layanan], 201);
    }

    public function destroy($id)
    {
        Layanan::findOrFail($id)->delete();
        return response()->json(['message' => 'Layanan dihapus']);
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('dashboardkatalog.edit', compact('layanan'));
    }

    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->update([
            'nama_layanan' => $request->nama_layanan,
            'kategori' => $request->kategori,
            'tarif' => $request->tarif,
            'durasi' => $request->durasi,
            'deskripsi' => $request->deskripsi,
            'is_published' => $request->has('is_published') ? 1 : 0,
        ]);
        return redirect('/dashboardkatalog');
    }
}