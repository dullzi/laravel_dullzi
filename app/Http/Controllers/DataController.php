<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RumahSakit;
use App\Models\Pasien;

class DataController extends Controller
{
    public function rumahSakit()
    {
        $data = RumahSakit::all();
        return view('rumah_sakit', compact('data'));
    }

    public function pasien()
    {
        // ambil pasien beserta nama rumah sakit
        $data = Pasien::with('rumahSakit')->get();
        return view('pasien', compact('data'));
    }
}
