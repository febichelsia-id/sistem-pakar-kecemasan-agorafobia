@extends('layouts.app')

@section('content')
<div class="glass-card rounded-3xl p-6 sm:p-8 shadow-sm">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800">Riwayat Konsultasi Saya 🗂️</h1>
            <p class="text-xs text-slate-500">Data hasil pemeriksaan tersimpan di database MySQL</p>
        </div>
        <a href="{{ route('user.diagnosa.index') }}" class="px-4 py-2.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-500 text-white text-xs font-bold">+ Cek Gejala Baru</a>
    </div>

    @forelse($riwayats as $r)
    <div class="p-4 rounded-2xl border border-slate-200 bg-white mb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <p class="text-[11px] text-slate-400 font-bold">{{ $r->created_at->format('d M Y, H:i') }}</p>
            <h3 class="text-base font-extrabold text-slate-800">
                {{ $r->nama_gangguan }} ({{ number_format($r->nilai_kepercayaan * 100, 2) }}%)
            </h3>
            <p class="text-xs text-slate-500">Gejala: {{ implode(', ', $r->gejala_terpilih ?? []) }}</p>
        </div>
        <a href="{{ route('user.diagnosa.show', $r) }}" class="px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-bold">Lihat Detail →</a>
    </div>
    @empty
    <p class="text-xs text-slate-400 text-center py-10">Belum ada riwayat pemeriksaan gejala.</p>
    @endforelse
</div>
@endsection