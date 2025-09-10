<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RumahSakitController extends Controller
{
    public function index()
    {
        $data = RumahSakit::all();
        return view('rumah_sakit', compact('data'));
    }

    public function create()
    {
        return view('rumah_sakit.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_rumah_sakit' => 'required|string|max:255',
            'alamat' => 'required|string',
            'email' => 'nullable|email',
            'telepon' => 'nullable|string|max:20',
        ]);

        // Ambil id terakhir
        $lastId = DB::table('rumah_sakit')->max('id');
        $newId = $lastId ? $lastId + 1 : 1;

        // Insert manual sekali saja
        DB::table('rumah_sakit')->insert([
            'id' => $newId,
            'nama_rumah_sakit' => $validated['nama_rumah_sakit'],
            'alamat' => $validated['alamat'],
            'email' => $validated['email'],
            'telepon' => $validated['telepon'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('rumah_sakit')->with('success', 'Rumah Sakit berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $rumahSakit = RumahSakit::findOrFail($id);
        return view('rumah_sakit.edit', compact('rumahSakit'));
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_rumah_sakit' => 'required|string|max:255',
            'alamat' => 'required|string',
            'email' => 'nullable|email',
            'telepon' => 'nullable|string|max:20',
        ]);

        $rumahSakit = RumahSakit::findOrFail($id);
        $rumahSakit->update($validated);

        return redirect()->route('rumah_sakit')->with('success', 'Rumah Sakit berhasil diupdate.');
    }

    public function destroy($id)
    {
        $rumahSakit = RumahSakit::findOrFail($id);
        $rumahSakit->delete();

        return response()->json(['success' => true]);
    }
}
