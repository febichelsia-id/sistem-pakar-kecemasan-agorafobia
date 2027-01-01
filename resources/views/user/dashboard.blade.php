@extends('layouts.app')

@section('content')
@php $currentAv = \App\Helpers\AvatarHelper::get(auth()->user()->avatar ?? 'mochi'); @endphp

<div class="space-y-6">
    <!-- Hero Sapaan Avatar -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-sm bg-gradient-to-r from-rose-50/90 via-white to-indigo-50/90">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
            <div class="flex flex-col sm:flex-row items-center gap-5 text-center sm:text-left">
                <div class="relative">
                    <div class="w-24 h-24 rounded-full border-4 border-white shadow-lg overflow-hidden">
                        {!! $currentAv['svg'] !!}
                    </div>
                    <button type="button" onclick="document.getElementById('avatarModal').classList.remove('hidden')"
                        class="absolute -bottom-1 -right-1 bg-indigo-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow hover:bg-indigo-700">
                        Ganti ✨
                    </button>
                </div>
                <div>
                    <span class="inline-block text-[11px] font-extrabold px-3 py-0.5 rounded-full bg-white text-indigo-600 shadow-sm mb-1.5">
                        Ditemani oleh {{ $currentAv['name'] }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800">
                        Hai, {{ auth()->user()->name }}! Apa kabar hatimu hari ini?
                    </h1>
                    <p class="text-xs text-slate-500 mt-1 max-w-xl">
                        {{ $currentAv['tagline'] }}. Pilih suasana hatimu di bawah ini untuk mendapatkan saran perawatan diri yang pas.
                    </p>
                </div>
            </div>

            <!-- Kotak Afirmasi Hari Ini (Bisa Diganti-ganti) -->
            <div class="w-full lg:w-80 bg-white/90 rounded-2xl p-4 border border-pink-100 shadow-sm shrink-0">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[11px] font-extrabold text-pink-600 uppercase tracking-wider">🌸 Afirmasi Hari Ini</span>
                    <button type="button" onclick="gantiAfirmasi()"
                        class="text-[11px] font-extrabold text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-2.5 py-0.5 rounded-full transition cursor-pointer">
                        Ganti ↻
                    </button>
                </div>
                <p id="teksAfirmasi" class="text-xs font-semibold text-slate-700 italic leading-relaxed mt-1 transition-opacity duration-200">
                    “Aku aman saat ini. Napasku perlahan menenangkan tubuh dan pikiranku.”
                </p>
            </div>
        </div>
    </div>

    <!-- Check-in Mood Harian + Saran Kondisi Personal -->
    <div class="glass-card rounded-3xl p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-800">Bagaimana Perasaanmu Detik Ini? 🌤️</h2>
                <p class="text-xs text-slate-500">Pilih salah satu mood di bawah untuk melihat pesan & saran perawatan diri khusus untukmu</p>
            </div>
            @if(isset($riwayatTerakhir) && $riwayatTerakhir)
                <div class="px-3.5 py-2 rounded-2xl bg-indigo-50 border border-indigo-100 text-xs">
                    <span class="text-[10px] font-bold text-slate-400 block">Skrining Terakhir:</span>
                    <strong class="text-indigo-700">{{ $riwayatTerakhir->nama_gangguan }} ({{ number_format($riwayatTerakhir->nilai_kepercayaan * 100, 1) }}%)</strong>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 mb-5">
            <button type="button" onclick="pilihKondisiMood('tenang')" id="btnMood_tenang"
                class="mood-btn p-3 rounded-2xl border-2 border-indigo-500 bg-indigo-50/70 text-center transition">
                <span class="text-2xl block mb-1">😊</span>
                <span class="text-xs font-extrabold text-slate-700">Cukup Rileks</span>
            </button>
            <button type="button" onclick="pilihKondisiMood('bahagia')" id="btnMood_bahagia"
                class="mood-btn p-3 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-200 text-center transition">
                <span class="text-2xl block mb-1">🥰</span>
                <span class="text-xs font-extrabold text-slate-700">Sangat Tenang</span>
            </button>
            <button type="button" onclick="pilihKondisiMood('lelah')" id="btnMood_lelah"
                class="mood-btn p-3 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-200 text-center transition">
                <span class="text-2xl block mb-1">😪</span>
                <span class="text-xs font-extrabold text-slate-700">Agak Lelah</span>
            </button>
            <button type="button" onclick="pilihKondisiMood('cemas')" id="btnMood_cemas"
                class="mood-btn p-3 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-200 text-center transition">
                <span class="text-2xl block mb-1">😟</span>
                <span class="text-xs font-extrabold text-slate-700">Sedikit Cemas</span>
            </button>
            <button type="button" onclick="pilihKondisiMood('panik')" id="btnMood_panik"
                class="mood-btn col-span-2 sm:col-span-1 p-3 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-200 text-center transition">
                <span class="text-2xl block mb-1">😰</span>
                <span class="text-xs font-extrabold text-slate-700">Butuh Teman</span>
            </button>
        </div>

        <!-- Kotak Pesan & Saran Dinamis -->
        <div id="kotakSaranKondisi" class="p-5 rounded-2xl bg-gradient-to-r from-sky-50 to-indigo-50 border border-sky-200"></div>
    </div>

    <!-- 4 Menu Pintasan Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('user.diagnosa.index') }}" class="glass-card rounded-3xl p-5 shadow-sm hover:border-indigo-400 hover:-translate-y-1 transition block">
            <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl mb-3">🩺</div>
            <h3 class="text-base font-extrabold text-slate-800">Mulai Cek Gejala</h3>
            <p class="text-xs text-slate-500 mt-1">Skrining Gangguan Panik & Agorafobia dengan metode Dempster-Shafer.</p>
            <span class="inline-block mt-3 text-xs font-bold text-indigo-600">Mulai Analisis →</span>
        </a>

        <a href="{{ route('user.games') }}" class="glass-card rounded-3xl p-5 shadow-sm hover:border-pink-400 hover:-translate-y-1 transition block">
            <div class="w-12 h-12 rounded-2xl bg-pink-100 text-pink-600 flex items-center justify-center text-2xl mb-3">🎮</div>
            <h3 class="text-base font-extrabold text-slate-800">Pojok Tenang & Games</h3>
            <p class="text-xs text-slate-500 mt-1">Pecahkan gelembung cemas dan latihan napas 4-7-8 agar pikiran rileks.</p>
            <span class="inline-block mt-3 text-xs font-bold text-pink-600">Main Sekarang →</span>
        </a>

        <a href="{{ route('user.saran') }}" class="glass-card rounded-3xl p-5 shadow-sm hover:border-amber-400 hover:-translate-y-1 transition block">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-2xl mb-3">💌</div>
            <h3 class="text-base font-extrabold text-slate-800">Saran & Kotak Pesan</h3>
            <p class="text-xs text-slate-500 mt-1">Kirim masukan untuk PEKA atau lihat balasan langsung dari Pakar ({{ $totalSaran ?? 0 }} pesan).</p>
            <span class="inline-block mt-3 text-xs font-bold text-amber-600">Buka Kotak Pesan →</span>
        </a>

        <a href="{{ route('user.diagnosa.riwayat') }}" class="glass-card rounded-3xl p-5 shadow-sm hover:border-emerald-400 hover:-translate-y-1 transition block">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl mb-3">🗂️</div>
            <h3 class="text-base font-extrabold text-slate-800">Riwayat Skrining ({{ $totalRiwayat ?? 0 }})</h3>
            <p class="text-xs text-slate-500 mt-1">Lihat kembali hasil perhitungan dan rincian langkah Dempster-Shafer tersimpan.</p>
            <span class="inline-block mt-3 text-xs font-bold text-emerald-600">Lihat Riwayat →</span>
        </a>
    </div>
</div>

<script>
const daftarAfirmasi = [
    '“Aku aman saat ini. Napasku perlahan menenangkan tubuh dan pikiranku.”',
    '“Rasa cemas hanyalah gelombang sementara, bukan kenyataan yang harus kutakuti selamanya.”',
    '“Aku berhak beristirahat, melangkah pelan, dan merawat kesehatan batinku hari ini.”',
    '“Setiap langkah kecil menuju ketenangan adalah kemenangan yang patut kurayakan.”',
    '“Jantungku berdetak untuk menjagaku tetap hidup, dan perlahan ia akan kembali tenang.”',
    '“Aku tidak harus mengendalikan segalanya hari ini; cukup fokus pada satu napas lembut sekarang.”'
];
let indexAfirmasi = 0;

function gantiAfirmasi() {
    const el = document.getElementById('teksAfirmasi');
    if (!el) return;
    el.style.opacity = '0';
    setTimeout(() => {
        indexAfirmasi = (indexAfirmasi + 1) % daftarAfirmasi.length;
        el.textContent = daftarAfirmasi[indexAfirmasi];
        el.style.opacity = '1';
    }, 180);
}

const saranMoodData = {
    tenang: {
        judul: '💡 Saran Perawatan Diri: Jaga Ritme & Keseimbangan Tubuhmu',
        deskripsi: 'Kondisimu cukup terkendali hari ini. Pertahankan ketenangan ini dengan rutinitas ringan yang menyehatkan:',
        tips: [
            ['💧 Minum Air Hangat', 'Hidrasi yang cukup membantu menjaga detak jantung dan fokus tetap stabil.'],
            ['🍵 Kurangi Kafein', 'Ganti kopi sore dengan teh chamomile atau air putih agar tidur lebih nyenyak.'],
            ['💬 Ngobrol Santai', 'Kalau ada cerita ringan hari ini, kamu bisa berbagi lewat tombol Curhat PEKA di pojok kiri bawah.']
        ]
    },
    bahagia: {
        judul: '💡 Saran Perawatan Diri: Pertahankan Energi Positifmu!',
        deskripsi: 'Hatimu sedang berada dalam suasana yang hangat. Ini saat yang tepat untuk merayakan langkah kecilmu:',
        tips: [
            ['📝 Jurnal Syukur', 'Catat 3 hal sederhana yang membuatmu tersenyum hari ini.'],
            ['🚶 Jalan Santai 15 Menit', 'Nikmati udara segar di luar ruangan untuk menjaga suasana hati tetap cerah.'],
            ['💌 Bagikan Semangat', 'Tulis pesan penyemangat di menu Saran & Kotak Pesan untuk pengguna lain.']
        ]
    },
    lelah: {
        judul: '💡 Saran Perawatan Diri: Waktunya Beristirahat & Pulihkan Energi',
        deskripsi: 'Kelelahan fisik maupun pikiran sering memicu rasa cemas. Berikan izin pada dirimu untuk berhenti sejenak:',
        tips: [
            ['🛌 Power Nap 20 Menit', 'Pejamkan mata sejenak di ruangan yang nyaman tanpa beban pikiran.'],
            ['📵 Jeda Notifikasi', 'Matikan notifikasi ponsel selama 30 menit agar pikiranmu benar-benar beristirahat.'],
            ['🧘 Peregangan Bahu', 'Tarik napas dalam, angkat bahu perlahan, lalu lepaskan ketegangannya.']
        ]
    },
    cemas: {
        judul: '💡 Saran Perawatan Diri: Tarik Napas Perlahan, Kamu Aman',
        deskripsi: 'Saat pikiran mulai penuh dan gelisah, alihkan fokus ke tubuhmu saat ini:',
        tips: [
            ['🌬️ Teknik Napas 4-7-8', 'Buka menu Pojok Tenang dan ikuti panduan napas 4 detik tarik, 7 tahan, 8 hembus.'],
            ['🫧 Pecahkan Gelembung Cemas', 'Ubah pikiran overthinking menjadi afirmasi positif lewat mini-game ringan.'],
            ['💬 Curhat ke Teman PEKA', 'Klik tombol Curhat di pojok kiri bawah untuk meluapkan isi hatimu tanpa dihakimi.']
        ]
    },
    panik: {
        judul: '💡 Langkah Cepat Menenangkan Diri Saat Panik',
        deskripsi: 'Serangan panik terasa sangat tidak nyaman, namun gelombang ini pasti mereda. Lakukan langkah ini sekarang:',
        tips: [
            ['👀 Grounding 5-4-3-2-1', 'Sebutkan 5 benda yang kamu lihat dan 4 benda yang bisa kamu sentuh di sekitarmu.'],
            ['🤝 Hubungi Orang Terdekat', 'Beri tahu keluarga atau teman tepercaya agar menemanimu berbicara.'],
            ['🩺 Skrining & Konsultasi', 'Lakukan cek gejala awal di menu Cek Gejala dan jadwalkan konsultasi psikolog/psikiater.']
        ]
    }
};

function pilihKondisiMood(key) {
    document.querySelectorAll('.mood-btn').forEach(b => {
        b.className = 'mood-btn p-3 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-200 text-center transition';
    });
    const activeBtn = document.getElementById('btnMood_' + key);
    if (activeBtn) {
        activeBtn.className = 'mood-btn p-3 rounded-2xl border-2 border-indigo-500 bg-indigo-50/70 text-center transition shadow-sm';
    }

    const d = saranMoodData[key];
    document.getElementById('kotakSaranKondisi').innerHTML = `
        <h3 class="text-sm sm:text-base font-extrabold text-slate-800">${d.judul}</h3>
        <p class="text-xs text-slate-600 mt-1 mb-3">${d.deskripsi}</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            ${d.tips.map(t => `
                <div class="p-3.5 rounded-2xl bg-white/95 border border-white shadow-sm">
                    <h4 class="text-xs font-extrabold text-indigo-700">${t[0]}</h4>
                    <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">${t[1]}</p>
                </div>
            `).join('')}
        </div>
    `;
}
pilihKondisiMood('tenang');
</script>
@endsection