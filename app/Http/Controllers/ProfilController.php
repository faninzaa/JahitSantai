<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function show(Request $request)
    {
        return view('profil.profiluser', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update($validated);

        return redirect()->route('profil.show')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $user = $request->user();

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $path = $request->file('foto')->store('pfp', 'public');

        $user->update(['foto' => $path]);

        return redirect()->route('profil.show')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function pesanan(Request $request)
    {
        $filter = $request->query('status', 'semua');

        $query = Pesanan::with(['layanan', 'ulasan'])
            ->where('user_id', auth()->id())
            ->latest();

        if (isset(Pesanan::$kelompok[$filter])) {
            $query->whereIn('status', Pesanan::$kelompok[$filter]);
        }

        return view('profil.profilpesanan', [
            'orders' => $query->get(),
            'filter' => $filter,
        ]);
    }

    public function ulasan(Request $request)
    {
        $tab = $request->query('tab', 'selesai');

        $telahDiulas = Ulasan::with('pesanan.layanan')
            ->where('user_id', auth()->id())
            ->latest('waktu')
            ->get();

        $menunggu = Pesanan::with('layanan')
            ->where('user_id', auth()->id())
            ->where('status', 'selesai')
            ->doesntHave('ulasan')
            ->latest()
            ->get();

        return view('profil.profilulasan', compact('tab', 'telahDiulas', 'menunggu'));
    }

    public function simpanUlasan(Request $request, Pesanan $pesanan)
    {
        abort_if((int) $pesanan->user_id !== (int) auth()->id(), 403);

        if ($pesanan->status !== 'selesai' || $pesanan->ulasan) {
            return back()->with('error', 'Pesanan ini tidak bisa diulas.');
        }

        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'komentar' => 'nullable|string|max:500',
        ]);

        $pesanan->ulasan()->create([
            'user_id' => auth()->id(),
            'rating' => $data['rating'],
            'isi_ulasan' => $data['komentar'] ?? null,
            'waktu' => now(),
        ]);

        return back()->with('success', 'Terima kasih atas ulasanmu!');
    }
}