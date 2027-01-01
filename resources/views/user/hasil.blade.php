@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <span class="text-[11px] font-bold text-indigo-600 uppercase">Hasil Analisis Metode Dempster-Shafer</span>
                <h1 class="text-2xl font-extrabold text-slate-800">Ringkasan Deteksi Dini</h1>
            </div>
            <div class="flex gap-2">
                <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">🖨️ Cetak</button>
                <a href="{{ route('user.diagnosa.index') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold">🔄 Cek Ulang</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-7 p-6 rounded-3xl bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 border border-indigo-100">
                <span class="inline-block text-[11px] font-extrabold px-3 py-1 rounded-full bg-white text-indigo-700 mb-2">
                    Status: {{ $hasil['status'] }}
                </span>
                @if(!empty($hasil['utama']))
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $hasil['utama']['nama'] }}</h2>
                    <div class="flex items-baseline gap-2 mt-2">
                        <span class="text-4xl font-extrabold text-indigo-600">{{ number_format($hasil['utama']['persen'], 2) }}%</span>
                        <span class="text-xs font-bold text-slate-500">(m = {{ number_format($hasil['utama']['nilai'], 4) }})</span>
                    </div>
                    <p class="text-xs text-slate-600 mt-3 bg-white/80 p-3.5 rounded-2xl">
                        <strong>Rekomendasi Awal:</strong> {{ $hasil['utama']['solusi'] }}
                    </p>
                @else
                    <h2 class="text-xl font-extrabold text-amber-800">Hasil Tidak Konklusif / Seri</h2>
                    <p class="text-xs text-slate-600 mt-2">Silakan konsultasikan langsung dengan psikolog atau psikiater.</p>
                @endif
            </div>

            <div class="lg:col-span-5 space-y-3 bg-white/80 p-5 rounded-3xl border border-slate-100">
                <h3 class="text-xs font-extrabold uppercase text-slate-500">Distribusi Keyakinan Akhir</h3>
                @foreach($hasil['semua_hipotesis'] as $h)
                <div>
                    <div class="flex justify-between text-xs font-bold mb-1">
                        <span>{{ $h['kode'] }} — {{ $h['nama'] }}</span>
                        <span class="text-indigo-600">{{ number_format($h['persen'], 2) }}%</span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-indigo-500 to-pink-500" style="width: {{ min($h['persen'], 100) }}%"></div>
                    </div>
                </div>
                @endforeach
                <div class="pt-2 border-t border-slate-100 flex justify-between text-xs text-slate-500 font-semibold">
                    <span>Ketidakpastian Semesta (Θ)</span>
                    <span>{{ number_format($hasil['persen_theta'], 2) }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Langkah Kombinasi Dempster-Shafer -->
    <div class="glass-card rounded-3xl p-6 shadow-sm">
        <h3 class="text-base font-extrabold text-slate-800 mb-3">🧮 Rincian Langkah Perhitungan Dempster-Shafer</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-indigo-50/80 text-indigo-900">
                        <th class="p-3 rounded-tl-2xl font-extrabold">Tahap</th>
                        <th class="p-3 font-extrabold">Gejala</th>
                        <th class="p-3 font-extrabold">Densitas Pakar</th>
                        <th class="p-3 font-extrabold">Konflik (k)</th>
                        <th class="p-3 font-extrabold">Pembagi (1-k)</th>
                        <th class="p-3 rounded-tr-2xl font-extrabold">Hasil Distribusi m</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($hasil['langkah'] as $st)
                    <tr>
                        <td class="p-3 font-extrabold text-indigo-600">Tahap {{ $st['step'] }}</td>
                        <td class="p-3 font-bold">{{ $st['kode_gejala'] }} ({{ $st['kode_aturan'] }})</td>
                        <td class="p-3">{{ $st['hipotesis_label'] }} • m = {{ number_format($st['densitas_pakar'], 2) }}</td>
                        <td class="p-3 font-mono">{{ number_format($st['konflik_k'], 4) }}</td>
                        <td class="p-3 font-mono">{{ number_format($st['pembagi'], 4) }}</td>
                        <td class="p-3 space-x-1">
                            @foreach($st['distribusi'] as $k => $v)
                                <span class="inline-block px-2 py-1 rounded-lg bg-white border border-slate-200 font-mono text-[11px]">
                                    <strong>m{{ '{'.$k.'}' }}</strong>: {{ number_format($v, 4) }}
                                </span>
                            @endforeach
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection