<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use Illuminate\Http\Request;

class AturanController extends Controller
{
    public function index()
    {
        $aturans   = Aturan::with('gejala')->orderBy('kode_aturan')->get();
        $gejalas   = Gejala::orderBy('kode_gejala')->get();
        $gangguans = Gangguan::orderBy('kode_gangguan')->get();

        return view('admin.aturan.index', compact('aturans', 'gejalas', 'gangguans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_aturan'    => 'required|string|max:10|unique:aturans,kode_aturan',
            'gejala_id'      => 'required|exists:gejalas,id',
            'hipotesis'      => 'required|array|min:1',
            'hipotesis.*'    => 'string',
            'densitas_pakar' => 'required|numeric|min:0.1|max:1',
        ]);

        $data['kode_aturan'] = strtoupper(trim($data['kode_aturan']));
        Aturan::create($data);

        return back()->with('success', 'Basis Aturan baru berhasil ditambahkan.');
    }

    public function update(Request $request, Aturan $aturan)
    {
        $data = $request->validate([
            'kode_aturan'    => 'required|string|max:10|unique:aturans,kode_aturan,' . $aturan->id,
            'gejala_id'      => 'required|exists:gejalas,id',
            'hipotesis'      => 'required|array|min:1',
            'hipotesis.*'    => 'string',
            'densitas_pakar' => 'required|numeric|min:0.1|max:1',
        ]);

        $data['kode_aturan'] = strtoupper(trim($data['kode_aturan']));
        $aturan->update($data);

        return back()->with('success', 'Basis Aturan berhasil diperbarui.');
    }

    public function destroy(Aturan $aturan)
    {
        $aturan->delete();
        return back()->with('success', 'Basis Aturan berhasil dihapus.');
    }
}