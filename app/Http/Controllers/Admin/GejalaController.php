<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use Illuminate\Http\Request;

class GejalaController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala')->get();
        return view('admin.gejala.index', compact('gejalas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_gejala' => 'required|string|max:10|unique:gejalas,kode_gejala',
            'kode_sumber' => 'nullable|string|max:20',
            'nama_gejala' => 'required|string',
        ]);

        $data['kode_gejala'] = strtoupper(trim($data['kode_gejala']));
        Gejala::create($data);

        return back()->with('success', 'Master Gejala baru berhasil ditambahkan.');
    }

    public function update(Request $request, Gejala $gejala)
    {
        $data = $request->validate([
            'kode_gejala' => 'required|string|max:10|unique:gejalas,kode_gejala,' . $gejala->id,
            'kode_sumber' => 'nullable|string|max:20',
            'nama_gejala' => 'required|string',
        ]);

        $data['kode_gejala'] = strtoupper(trim($data['kode_gejala']));
        $gejala->update($data);

        return back()->with('success', 'Data Gejala berhasil diperbarui.');
    }

    public function destroy(Gejala $gejala)
    {
        $gejala->delete();
        return back()->with('success', 'Data Gejala berhasil dihapus.');
    }
}