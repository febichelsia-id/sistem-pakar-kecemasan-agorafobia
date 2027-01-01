@extends('layouts.app')

@section('content')
@php $currentAv = \App\Helpers\AvatarHelper::get(auth()->user()->avatar ?? 'kiko'); @endphp

<div class="space-y-6">
    <!-- Banner Selamat Datang Admin / Pakar -->
    <div class="glass-card rounded-3xl p-6 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4 bg-gradient-to-r from-indigo-50 via-white to-amber-50">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full border-2 border-white shadow-md overflow-hidden shrink-0">
                {!! $currentAv['svg'] !!}
            </div>
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">
                    Panel Pakar & Administrator
                </span>
                <h1 class="text-xl font-extrabold text-slate-800 mt-1">Halo, {{ auth()->user()->name }} 👋</h1>
                <p class="text-xs text-slate-500">Kelola Master Gangguan, Gejala, Bobot Densitas Dempster-Shafer, serta balas Saran Pengguna.</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.profile') }}" class="px-4 py-2.5 rounded-2xl bg-white border border-slate-200 text-slate-700 text-xs font-bold shadow-sm hover:bg-slate-50 transition">
                👤 Pengaturan Profil Admin
            </a>
            <a href="{{ route('admin.aturan.index') }}" class="px-4 py-2.5 rounded-2xl bg-indigo-600 text-white text-xs font-bold shadow-sm hover:bg-indigo-700 transition">
                ⚙️ Kelola Basis Aturan →
            </a>
        </div>
    </div>

    <!-- 4 Kartu Statistik Ringkas -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.gangguan.index') }}" class="glass-card rounded-3xl p-5 shadow-sm hover:border-indigo-300 transition block">
            <p class="text-xs font-bold text-slate-400">Master Gangguan (Θ)</p>
            <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $totalGangguan ?? 0 }}</p>
            <p class="text-[11px] text-indigo-500 font-semibold mt-2">Kelola Hipotesis →</p>
        </a>

        <a href="{{ route('admin.gejala.index') }}" class="glass-card rounded-3xl p-5 shadow-sm hover:border-pink-300 transition block">
            <p class="text-xs font-bold text-slate-400">Master Gejala</p>
            <p class="text-3xl font-extrabold text-pink-600 mt-1">{{ $totalGejala ?? 0 }}</p>
            <p class="text-[11px] text-pink-500 font-semibold mt-2">Kelola Gejala →</p>
        </a>

        <a href="{{ route('admin.aturan.index') }}" class="glass-card rounded-3xl p-5 shadow-sm hover:border-emerald-300 transition block">
            <p class="text-xs font-bold text-slate-400">Basis Aturan Pakar</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $totalAturan ?? 0 }}</p>
            <p class="text-[11px] text-emerald-600 font-semibold mt-2">Atur Densitas m(X) →</p>
        </a>

        <a href="{{ route('admin.saran.index') }}" class="glass-card rounded-3xl p-5 shadow-sm hover:border-amber-300 transition block">
            <p class="text-xs font-bold text-slate-400">Kotak Saran Pengguna</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $totalSaran ?? 0 }}</p>
            <p class="text-[11px] text-amber-600 font-semibold mt-2">Lihat & Balas Saran →</p>
        </a>
    </div>

    <!-- Tabel Ringkasan Matriks Basis Pengetahuan -->
    <div class="glass-card rounded-3xl p-6 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-base font-extrabold text-slate-800">Ringkasan Basis Pengetahuan Aktif (Dempster-Shafer)</h2>
            <span class="text-xs text-slate-400">Total {{ isset($aturans) ? $aturans->count() : 0 }} Aturan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-100/80 text-slate-700">
                        <th class="p-3 rounded-tl-xl font-extrabold">Aturan</th>
                        <th class="p-3 font-extrabold">Kode Gejala</th>
                        <th class="p-3 font-extrabold">Deskripsi Gejala</th>
                        <th class="p-3 font-extrabold">Hipotesis</th>
                        <th class="p-3 rounded-tr-xl font-extrabold">Densitas m(X)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($aturans ?? [] as $a)
                    <tr class="hover:bg-slate-50/70">
                        <td class="p-3 font-bold text-indigo-600">{{ $a->kode_aturan }}</td>
                        <td class="p-3 font-bold">{{ $a->gejala->kode_gejala ?? '-' }}</td>
                        <td class="p-3 text-slate-600 max-w-md">{{ $a->gejala->nama_gejala ?? '-' }}</td>
                        <td class="p-3 font-mono font-bold text-pink-600">{ {{ is_array($a->hipotesis) ? implode(', ', $a->hipotesis) : $a->hipotesis }} }</td>
                        <td class="p-3 font-extrabold text-emerald-600">{{ number_format($a->densitas_pakar, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-slate-400">Belum ada data basis aturan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection