<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    // Menampilkan halaman utama beserta semua data pegawai dari database
    public function index()
    {
        $employees = Pegawai::all();
        return view('home', ['employees' => $employees]);
    }

    // Menampilkan halaman form tambah pegawai
    public function createView()
    {
        return view('create');
    }

    // Menyimpan data pegawai baru ke database
    public function create(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'posisi' => 'required|string|max:255',
            'gaji'   => 'required|numeric',
        ]);

        Pegawai::create([
            'nama'   => $request->nama,
            'posisi' => $request->posisi,
            'gaji'   => $request->gaji,
        ]);

        return redirect('/')->with('status', 'Data berhasil ditambahkan');
    }
}