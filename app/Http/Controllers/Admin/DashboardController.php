<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\SaranPesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    // Menampilkan ringkasan statistik & matriks basis pengetahuan
    public function index()
    {
        $totalGangguan = Gangguan::count();
        $totalGejala   = Gejala::count();
        $totalAturan   = Aturan::count();
        $totalSaran    = SaranPesan::count();
        $aturans       = Aturan::with('gejala')->orderBy('kode_aturan')->get();

        return view('admin.dashboard', compact(
            'totalGangguan',
            'totalGejala',
            'totalAturan',
            'totalSaran',
            'aturans'
        ));
    }

    // Menampilkan daftar saran pengguna di halaman admin
    public function saran()
    {
        $sarans = SaranPesan::with('user')->latest()->get();
        return view('admin.saran.index', compact('sarans'));
    }

    // Menyimpan balasan pakar/admin atas saran pengguna
    public function balasSaran(Request $request, SaranPesan $saran)
    {
        $request->validate([
            'balasan_admin' => 'required|string|max:1000',
        ]);

        $saran->update([
            'balasan_admin' => $request->balasan_admin,
        ]);

        return back()->with('success', 'Balasan pakar berhasil dikirim ke pengguna!');
    }

    // Menampilkan halaman edit profil khusus Admin
    public function profile()
    {
        $admin = Auth::user();
        return view('admin.profile', compact('admin'));
    }

    // Menyimpan perubahan Nama, Email, dan Password Admin
    public function updateProfile(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $admin->name  = $request->name;
        $admin->email = $request->email;

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return back()->with('success', 'Profil Admin (Nama, Email / Password) berhasil diperbarui!');
    }
}