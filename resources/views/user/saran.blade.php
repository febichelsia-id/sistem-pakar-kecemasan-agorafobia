@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Kiri: Botol Pesan Penyemangat -->
    <div class="lg:col-span-5 glass-card rounded-3xl p-6 shadow-sm bg-gradient-to-br from-amber-50/90 via-white to-rose-50/90 border border-amber-100">
        <span class="text-xs font-extrabold text-amber-700 bg-amber-100 px-3 py-1 rounded-full">🍾 Botol Pesan Penyemangat</span>
        <div class="p-5 rounded-2xl bg-white border border-amber-200/70 shadow-sm my-4">
            <p id="botolTeks" class="text-sm font-semibold text-slate-700 italic leading-relaxed">
                “Perasaan cemas ini hanya ombak sementara, kamu jauh lebih kuat dari yang kamu kira. Tarik napas pelan ya!”
            </p>
            <p id="botolPenulis" class="text-xs font-extrabold text-indigo-600 mt-3">— Teman Kumo ☁️</p>
        </div>
        <button type="button" onclick="bukaBotolLain()"
            class="w-full py-2.5 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-xs shadow-sm transition">
            🎲 Buka Botol Pesan Lainnya
        </button>
    </div>

    <!-- Kanan: Form Kirim Saran & Balasan Admin -->
    <div class="lg:col-span-7 space-y-6">
        <div class="glass-card rounded-3xl p-6 shadow-sm">
            <h1 class="text-lg font-extrabold text-slate-800 mb-1">💌 Kirim Saran & Masukan</h1>
            <p class="text-xs text-slate-500 mb-4">Tulis masukan atau ceritamu untuk tim pakar PEKA.</p>
            <form action="{{ route('user.saran.store') }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Kategori</label>
                        <select name="kategori" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white">
                            <option value="Fitur Aplikasi">Fitur Aplikasi & Skrining</option>
                            <option value="Tampilan & Avatar">Tampilan & Avatar Lucu</option>
                            <option value="Pojok Tenang">Pojok Tenang & Games</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Rating Kenyamanan</label>
                        <select name="rating" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white">
                            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                            <option value="4">⭐⭐⭐⭐ (4)</option>
                            <option value="3">⭐⭐⭐ (3)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Pesan</label>
                    <textarea name="pesan" rows="3" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs"></textarea>
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-500 text-white font-bold text-xs shadow-md">
                    🚀 Kirim Pesan
                </button>
            </form>
        </div>

        <div class="glass-card rounded-3xl p-6 shadow-sm space-y-3">
            <h2 class="text-base font-extrabold text-slate-800">📬 Pesan & Balasan Pakar</h2>
            @forelse($saranList as $s)
            <div class="p-4 rounded-2xl bg-white border border-slate-200">
                <div class="flex justify-between text-xs font-bold">
                    <span>{{ $s->user->name ?? 'Pengguna' }} • <span class="text-indigo-600">{{ $s->kategori }}</span></span>
                    <span class="text-amber-500">{{ str_repeat('⭐', $s->rating) }}</span>
                </div>
                <p class="text-xs text-slate-600 mt-1">{{ $s->pesan }}</p>
                @if($s->balasan_admin)
                    <div class="mt-2 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                        <strong>🩺 Balasan Admin:</strong> {{ $s->balasan_admin }}
                    </div>
                @endif
            </div>
            @empty
            <p class="text-xs text-slate-400">Belum ada pesan.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
const botolList = [
    { p: 'Teman Kumo ☁️', t: 'Perasaan cemas ini hanya ombak sementara, kamu jauh lebih kuat dari yang kamu kira. Tarik napas pelan ya!' },
    { p: 'Teman Boba 🐻', t: 'Tidak apa-apa kalau hari ini langkahmu kecil. Bertahan dan peduli pada dirimu sendiri sudah merupakan keberanian besar.' },
    { p: 'Teman Lulu 🐰', t: 'Kamu aman di saat ini. Fokus pada satu tarikan napas lembut, bahumu boleh turun dan rileks sekarang.' },
    { p: 'Teman Mochi 🐱', t: 'Setiap badai pasti reda. Kalau dunia terasa terlalu ramai, istirahatlah sejenak ditemani teh hangat.' }
];
let idxBotol = 0;
function bukaBotolLain() {
    idxBotol = (idxBotol + 1) % botolList.length;
    document.getElementById('botolTeks').textContent = '“' + botolList[idxBotol].t + '”';
    document.getElementById('botolPenulis').textContent = '— ' + botolList[idxBotol].p;
}
</script>
@endsection