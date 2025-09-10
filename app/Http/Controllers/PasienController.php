<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $data = Pasien::with('rumahSakit')->get();
        $rumahSakitList = RumahSakit::all();
        return view('pasien', compact('data', 'rumahSakitList'));
    }

    public function create()
    {
        $rumahSakitList = RumahSakit::all();
        return view('pasien.create', compact('rumahSakitList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telpon' => 'required|string|max:20',
            'id_rumah_sakit' => 'nullable|exists:rumah_sakit,id',
        ]);

        $lastId = DB::table('data_pasien')->max('id');
        $newId = $lastId ? $lastId + 1 : 1;

        DB::table('data_pasien')->insert([
            'id' => $newId,
            'nama_pasien' => $validated['nama_pasien'],
            'alamat' => $validated['alamat'],
            'no_telpon' => $validated['no_telpon'],
            'id_rumah_sakit' => $validated['id_rumah_sakit'] ?? null,

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pasien')->with('success', 'Pasien berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);
        $rumahSakitList = RumahSakit::all();
        return view('pasien.edit', compact('pasien', 'rumahSakitList'));
    }

    public function destroy($id)
    {
        $pasien = Pasien::findOrFail($id);
        $pasien->delete();

        return response()->json(['success' => true]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telpon' => 'required|string|max:20',
            'id_rumah_sakit' => 'nullable|exists:rumah_sakit,id',
        ]);

        $pasien = Pasien::findOrFail($id);
        $pasien->update($validated);

        return redirect()->route('pasien')->with('success', 'Pasien berhasil diupdate.');
    }
    public function filter($id = null)
    {
        $query = Pasien::with('rumahSakit');

        if ($id) {
            $query->where('id_rumah_sakit', $id);
        }

        $pasien = $query->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'nama_pasien' => $p->nama_pasien,
                'alamat' => $p->alamat,
                'no_telpon' => $p->no_telpon,
                'rumah_sakit' => $p->rumahSakit->nama_rumah_sakit ?? '-'
            ];
        });

        return response()->json($pasien);
    }
}
