@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Latihan Grounding 5-4-3-2-1 Interaktif -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-sm bg-gradient-to-r from-emerald-50/80 via-white to-sky-50/80">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <span class="text-[11px] font-extrabold px-3 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Pertolongan Pertama Saat Cemas</span>
                <h2 class="text-xl font-extrabold text-slate-800 mt-1">🧘 Latihan Grounding Sensorik 5-4-3-2-1</h2>
                <p class="text-xs text-slate-500">Klik setiap kartu langkah di bawah ini secara berurutan untuk menenangkan sistem sarafmu.</p>
            </div>
            <button type="button" onclick="resetGrounding()" class="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-600">Reset Latihan</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-3" id="groundingGrid">
            @php
                $steps = [
                    [5, '5 Hal yang Bisa Kamu LIHAT', 'Contoh: lampu meja, awan di jendela, botol minum...'],
                    [4, '4 Hal yang Bisa Kamu SENTUH', 'Contoh: permukaan baju, meja kayu, telapak tangan...'],
                    [3, '3 Suara yang Bisa Kamu DENGAR', 'Contoh: detak jam, suara kipas, kicau burung...'],
                    [2, '2 Aroma yang Bisa Kamu CIUM', 'Contoh: aroma teh hangat, sabun, udara segar...'],
                    [1, '1 Hal Baik Tentang Dirimu', 'Contoh: aku berani peduli pada kesehatanku hari ini.'],
                ];
            @endphp
            @foreach($steps as $st)
            <button type="button" onclick="this.classList.toggle('border-emerald-500'); this.classList.toggle('bg-emerald-50/80');"
                class="grounding-card p-4 rounded-2xl border-2 border-white bg-white/95 hover:border-emerald-200 text-left transition flex flex-col justify-between">
                <div>
                    <span class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 font-extrabold text-sm flex items-center justify-center mb-2">{{ $st[0] }}</span>
                    <p class="text-xs font-extrabold text-slate-800">{{ $st[1] }}</p>
                </div>
                <p class="text-[10px] text-slate-400 mt-2">{{ $st[2] }}</p>
            </button>
            @endforeach
        </div>
    </div>

    <!-- Edukasi Gangguan & Metode Dempster-Shafer -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800">📘 Edukasi Gangguan Panik, Agorafobia & Metode Dempster-Shafer</h1>
            <p class="text-xs text-slate-500 mt-1">Informasi klinis dan aturan inferensi yang digunakan sistem pakar PEKA.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($gangguans as $g)
            <div class="p-5 rounded-2xl bg-gradient-to-br from-indigo-50 to-rose-50 border border-indigo-100">
                <span class="text-xs font-extrabold px-2.5 py-1 rounded-lg bg-white text-indigo-600">{{ $g->kode_gangguan }}</span>
                <h3 class="text-base font-extrabold text-slate-800 mt-2">{{ $g->nama_gangguan }}</h3>
                <p class="text-xs font-semibold text-pink-600 mt-1">{{ $g->keterangan_klinis }}</p>
                <p class="text-xs text-slate-600 mt-2">{{ $g->solusi }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
function resetGrounding() {
    document.querySelectorAll('.grounding-card').forEach(el => {
        el.classList.remove('border-emerald-500', 'bg-emerald-50/80');
    });
}
</script>
@endsection