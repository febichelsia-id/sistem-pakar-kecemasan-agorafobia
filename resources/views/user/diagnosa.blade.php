@extends('layouts.app')

@section('content')
@php $currentAv = \App\Helpers\AvatarHelper::get(auth()->user()->avatar ?? 'mochi'); @endphp

<form action="{{ route('user.diagnosa.proses') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    @csrf
    <!-- Kolom Kiri: Daftar Gejala -->
    <div class="lg:col-span-8 glass-card rounded-3xl p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row items-center gap-4 bg-gradient-to-r from-indigo-50/90 to-pink-50/90 p-5 rounded-2xl mb-6 border border-indigo-100/70">
            <div class="w-16 h-16 rounded-full bg-white p-1 shadow-md overflow-hidden shrink-0">
                {!! $currentAv['svg'] !!}
            </div>
            <div class="text-center sm:text-left">
                <span class="inline-block text-[11px] font-bold text-indigo-600 bg-white px-3 py-0.5 rounded-full shadow-sm mb-1">
                    Halo, {{ auth()->user()->name }}! 👋
                </span>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-800">Bagaimana perasaanmu belakangan ini?</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Centang minimal <strong>2 gejala</strong> yang paling sesuai dengan kondisimu saat ini (Aturan R12).
                </p>
            </div>
        </div>

        @error('gejala_ids')
            <div class="mb-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 text-xs font-bold">
                ⚠️ {{ $message }}
            </div>
        @enderror

        <div class="space-y-2.5">
            @forelse($gejalas as $g)
            <label class="flex items-start gap-3.5 p-3.5 rounded-2xl border-2 border-slate-100 bg-white/85 hover:border-indigo-300 cursor-pointer transition">
                <input type="checkbox" name="gejala_ids[]" value="{{ $g->id }}"
                    {{ is_array(old('gejala_ids')) && in_array($g->id, old('gejala_ids')) ? 'checked' : '' }}
                    onchange="hitungGejalaTerpilih()"
                    class="gejala-checkbox mt-1 w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500">
                <div>
                    <span class="inline-block text-[11px] font-extrabold text-white bg-indigo-500 px-2 py-0.5 rounded-md mr-1.5">
                        {{ $g->kode_gejala }}
                    </span>
                    <span class="text-xs sm:text-sm font-medium text-slate-700">{{ $g->nama_gejala }}</span>
                </div>
            </label>
            @empty
            <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                Data master gejala belum tersedia di database. Jalankan <code>php artisan db:seed --class=PekaSeeder</code> di terminal.
            </div>
            @endforelse
        </div>
    </div>

    <!-- Kolom Kanan: Avatar & Tombol Analisis -->
    <div class="lg:col-span-4 space-y-5 lg:sticky lg:top-20">
        <div class="glass-card rounded-3xl p-6 shadow-sm text-center">
            <p class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-3">Avatar Pilihanmu</p>
            <div class="w-28 h-28 mx-auto rounded-full shadow-md overflow-hidden border-4 border-white">
                {!! $currentAv['svg'] !!}
            </div>
            <h3 class="text-base font-extrabold text-slate-800 mt-3">{{ $currentAv['name'] }}</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">{{ $currentAv['tagline'] }}</p>
            <button type="button" onclick="document.getElementById('avatarModal')?.classList.remove('hidden')"
                class="mt-3 px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-xs font-bold hover:bg-indigo-100 transition">
                Ganti Avatar ✨
            </button>
        </div>

        <div class="glass-card rounded-3xl p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs mb-3">
                <span class="font-bold text-slate-600">Gejala Dipilih:</span>
                <span id="badgeJumlahGejala" class="font-extrabold px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700">
                    0 Gejala
                </span>
            </div>
            <button type="submit"
                class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 text-white font-extrabold text-xs sm:text-sm shadow-lg hover:opacity-95 transition">
                🔍 Analisis Gejala (Dempster-Shafer)
            </button>
        </div>
    </div>
</form>

<script>
function hitungGejalaTerpilih() {
    const jumlah = document.querySelectorAll('.gejala-checkbox:checked').length;
    const badge = document.getElementById('badgeJumlahGejala');
    badge.textContent = jumlah + ' Gejala';
    badge.className = jumlah >= 2
        ? 'font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700'
        : 'font-extrabold px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700';
}
hitungGejalaTerpilih();
</script>
@endsection