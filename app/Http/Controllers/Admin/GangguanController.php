<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gangguan;
use Illuminate\Http\Request;

class GangguanController extends Controller
{
    public function index()
    {
        $gangguans = Gangguan::orderBy('kode_gangguan')->get();
        return view('admin.gangguan.index', compact('gangguans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_gangguan'     => 'required|string|max:10|unique:gangguans,kode_gangguan',
            'nama_gangguan'     => 'required|string|max:255',
            'keterangan_klinis' => 'required|string|max:255',
            'solusi'            => 'required|string',
        ]);

        $data['kode_gangguan'] = strtoupper(trim($data['kode_gangguan']));
        Gangguan::create($data);

        return back()->with('success', 'Master Gangguan baru berhasil ditambahkan.');
    }

    public function update(Request $request, Gangguan $gangguan)
    {
        $data = $request->validate([
            'kode_gangguan'     => 'required|string|max:10|unique:gangguans,kode_gangguan,' . $gangguan->id,
            'nama_gangguan'     => 'required|string|max:255',
            'keterangan_klinis' => 'required|string|max:255',
            'solusi'            => 'required|string',
        ]);

        $data['kode_gangguan'] = strtoupper(trim($data['kode_gangguan']));
        $gangguan->update($data);

        return back()->with('success', 'Data Gangguan berhasil diperbarui.');
    }

    public function destroy(Gangguan $gangguan)
    {
        $gangguan->delete();
        return back()->with('success', 'Data Gangguan berhasil dihapus.');
    }
}