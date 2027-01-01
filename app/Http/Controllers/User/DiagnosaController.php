<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Models\RiwayatKonsultasi;
use App\Services\DempsterShaferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiagnosaController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala')->get();
        return view('user.diagnosa', compact('gejalas'));
    }

    public function proses(Request $request, DempsterShaferService $dsService)
    {
        $request->validate([
            'gejala_ids'   => 'required|array|min:2',
            'gejala_ids.*' => 'exists:gejalas,id',
        ], [
            'gejala_ids.required' => 'Aturan R12: Silakan pilih minimal 2 gejala terlebih dahulu.',
            'gejala_ids.min'      => 'Aturan R12: Silakan pilih minimal 2 gejala untuk melakukan diagnosa.',
        ]);

        $hasil = $dsService->hitung($request->gejala_ids);
        $gejalaTerpilih = Gejala::whereIn('id', $request->gejala_ids)->orderBy('kode_gejala')->get();

        $riwayat = RiwayatKonsultasi::create([
            'user_id'            => Auth::id(),
            'gejala_terpilih'    => $gejalaTerpilih->pluck('kode_gejala')->toArray(),
            'status_keputusan'   => $hasil['status'],
            'kode_hipotesis'     => $hasil['utama']['kode'] ?? null,
            'nama_gangguan'      => $hasil['utama']['nama'] ?? $hasil['status'],
            'nilai_kepercayaan'  => $hasil['utama']['nilai'] ?? 0,
            'detail_perhitungan' => $hasil,
        ]);

        return view('user.hasil', compact('hasil', 'gejalaTerpilih', 'riwayat'));
    }

    public function riwayat()
    {
        $riwayats = RiwayatKonsultasi::where('user_id', Auth::id())->latest()->get();
        return view('user.riwayat', compact('riwayats'));
    }

    public function show(RiwayatKonsultasi $riwayat)
    {
        abort_if($riwayat->user_id !== Auth::id(), 403);
        $hasil = $riwayat->detail_perhitungan;
        $gejalaTerpilih = Gejala::whereIn('kode_gejala', $riwayat->gejala_terpilih ?? [])->orderBy('kode_gejala')->get();

        return view('user.hasil', compact('hasil', 'gejalaTerpilih', 'riwayat'));
    }
}