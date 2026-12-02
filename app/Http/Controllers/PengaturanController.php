<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index(Request $request)
    {
        $p = $request->user()->preferensi ?? [];
        return view('profil.profilpengaturan', compact('p'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'bahasa_app' => 'required|in:id,en',
            'bahasa_notif' => 'required|in:id,en',
        ]);

        $notif = [];
        foreach (['status', 'jadwal', 'invoice', 'chat'] as $k) {
            $notif[$k] = $request->boolean("notif_$k");
        }

        $request->user()->update([
            'preferensi' => [
                'notif' => $notif,
                'bahasa_app' => $request->bahasa_app,
                'bahasa_notif' => $request->bahasa_notif,
            ]
        ]);

        return redirect()->route('pengaturan.index')->with('success', 'Pengaturan disimpan.');
    }
}