@extends('layouts.app')

@section('content')
@php
    $currentAv = \App\Helpers\AvatarHelper::get(auth()->user()->avatar ?? 'mochi');
    $allAvatars = \App\Helpers\AvatarHelper::all();
@endphp

<div class="space-y-6">
    <!-- Header Pojok Tenang -->
    <div class="glass-card rounded-3xl p-6 shadow-sm bg-gradient-to-r from-pink-50/90 via-white to-sky-50/90 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full border-2 border-white shadow-md overflow-hidden shrink-0">
                {!! $currentAv['svg'] !!}
            </div>
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-pink-100 text-pink-700">Zona Anti-Jenuh & Relaksasi</span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-1">🎮 Pojok Tenang Bersama {{ $currentAv['name'] }}</h1>
                <p class="text-xs text-slate-500">Istirahatkan pikiranmu sejenak lewat 3 permainan ringan yang menenangkan hati.</p>
            </div>
        </div>
    </div>

    <!-- Pilihan 3 Tab Mini Game -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <button type="button" onclick="switchGameTab('bubble')" id="tabBtn_bubble"
            class="game-tab p-4 rounded-2xl border-2 border-indigo-500 bg-white shadow-md text-left transition flex items-center gap-3">
            <span class="text-2xl">🫧</span>
            <div>
                <p class="text-xs sm:text-sm font-extrabold text-slate-800">Pecahkan Gelembung Cemas</p>
                <span class="text-[11px] font-bold text-indigo-600" id="statBubble">0 Meletus</span>
            </div>
        </button>

        <button type="button" onclick="switchGameTab('breath')" id="tabBtn_breath"
            class="game-tab p-4 rounded-2xl border-2 border-white/80 bg-white/70 hover:bg-white text-left transition flex items-center gap-3">
            <span class="text-2xl">🌬️</span>
            <div>
                <p class="text-xs sm:text-sm font-extrabold text-slate-800">Napas 4-7-8 & Tangkap Bintang</p>
                <span class="text-[11px] font-bold text-indigo-600" id="statStar">0 Bintang</span>
            </div>
        </button>

        <button type="button" onclick="switchGameTab('memory')" id="tabBtn_memory"
            class="game-tab p-4 rounded-2xl border-2 border-white/80 bg-white/70 hover:bg-white text-left transition flex items-center gap-3">
            <span class="text-2xl">🃏</span>
            <div>
                <p class="text-xs sm:text-sm font-extrabold text-slate-800">Tebak Kartu Avatar Lucu</p>
                <span class="text-[11px] font-bold text-indigo-600" id="statMemory">0 Menang</span>
            </div>
        </button>
    </div>

    <!-- Stage Game 1: Bubble Pop -->
    <div id="stage_bubble" class="glass-card rounded-3xl p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-lg font-extrabold text-slate-800">🫧 Pecahkan Gelembung Cemas</h2>
                <p class="text-xs text-slate-500">Klik setiap gelembung pikiran cemas untuk mengubahnya menjadi afirmasi positif!</p>
            </div>
            <button type="button" onclick="spawnAllBubbles()" class="px-4 py-2 rounded-full bg-pink-500 hover:bg-pink-600 text-white text-xs font-bold shadow-sm transition">
                🔄 Munculkan Gelembung Baru
            </button>
        </div>
        <div id="bubbleArena" class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-5 rounded-3xl bg-gradient-to-b from-sky-50/80 to-indigo-50/80 border border-indigo-100"></div>
    </div>

    <!-- Stage Game 2: Napas 4-7-8 & Tangkap Bintang -->
    <div id="stage_breath" class="hidden glass-card rounded-3xl p-6 shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
            <div class="p-6 rounded-3xl bg-gradient-to-br from-indigo-50 to-sky-50 border border-indigo-100 text-center">
                <h2 class="text-lg font-extrabold text-slate-800">🌬️ Latihan Napas Ritme 4-7-8</h2>
                <p class="text-xs text-slate-500 mt-1 mb-5">Tarik napas 4 detik • Tahan 7 detik • Hembuskan 8 detik</p>
                <div class="relative w-44 h-44 mx-auto flex items-center justify-center my-4">
                    <div id="breathRing" class="w-24 h-24 rounded-full bg-gradient-to-tr from-indigo-400 to-pink-400 opacity-30 absolute transition-transform duration-1000"></div>
                    <div class="relative z-10 w-24 h-24 rounded-full bg-white shadow-md flex flex-col items-center justify-center">
                        <span id="breathPhaseLabel" class="text-xs font-extrabold text-indigo-700">Siap?</span>
                        <span id="breathTimerNum" class="text-xl font-extrabold text-slate-800 mt-0.5">4-7-8</span>
                    </div>
                </div>
                <button type="button" id="breathToggleBtn" onclick="toggleBreathExercise()"
                    class="px-5 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-sm">
                    ▶ Mulai Panduan Napas
                </button>
            </div>

            <div class="p-6 rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-950 text-white">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-base font-extrabold">🌟 Tangkap Bintang Harapan</h3>
                        <p class="text-[11px] text-indigo-200">Klik bintang bercahaya yang muncul untuk mengumpulkan poin rileks</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-white/15 text-amber-300 text-xs font-extrabold">⭐ <span id="starScoreNum">0</span></span>
                </div>
                <div id="starSkyBox" class="relative w-full h-56 rounded-2xl bg-white/5 border border-white/10 overflow-hidden"></div>
            </div>
        </div>
    </div>

    <!-- Stage Game 3: Tebak Kartu Avatar -->
    <div id="stage_memory" class="hidden glass-card rounded-3xl p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-lg font-extrabold text-slate-800">🃏 Tebak Pasangan Kartu Avatar PEKA</h2>
                <p class="text-xs text-slate-500">Temukan 6 pasangan karakter lucu Mochi, Boba, Lulu, Kumo, Pipi, dan Kiko!</p>
            </div>
            <button type="button" onclick="setupMemoryGame()" class="px-4 py-2 rounded-full bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm">
                🔄 Acak Ulang Kartu
            </button>
        </div>
        <div id="memoryBoard" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3 max-w-3xl mx-auto"></div>
    </div>
</div>

<!-- Template SVG Avatar Tersembunyi untuk Game Kartu -->
<div class="hidden">
    @foreach($allAvatars as $key => $av)
        <div id="tpl_av_{{ $key }}">{!! $av['svg'] !!}</div>
    @endforeach
</div>

<script>
let bubblePopped = 0, starsCaught = 0, memoryWins = 0;
let breathTimer = null, starTimer = null, breathRunning = false;

function switchGameTab(tab) {
    ['bubble', 'breath', 'memory'].forEach(t => {
        document.getElementById('stage_' + t).classList.toggle('hidden', t !== tab);
        document.getElementById('tabBtn_' + t).className = t === tab
            ? 'game-tab p-4 rounded-2xl border-2 border-indigo-500 bg-white shadow-md text-left transition flex items-center gap-3'
            : 'game-tab p-4 rounded-2xl border-2 border-white/80 bg-white/70 hover:bg-white text-left transition flex items-center gap-3';
    });
    if (tab === 'memory' && document.getElementById('memoryBoard').innerHTML === '') setupMemoryGame();
    if (tab === 'breath' && !starTimer) startStarSky();
}

// 1. Game Bubble Pop
const WORRY_WORDS = [
    { worry: 'Overthinking', calm: 'Aku Tenang ✨', color: 'from-rose-200 to-pink-300 text-rose-900' },
    { worry: 'Takut Ramai', calm: 'Aku Aman 🛡️', color: 'from-sky-200 to-indigo-300 text-indigo-900' },
    { worry: 'Jantung Berdebar', calm: 'Napasku Pelan 🌬️', color: 'from-purple-200 to-fuchsia-300 text-purple-900' },
    { worry: 'Panik Tiba-tiba', calm: 'Semua Baik 🌸', color: 'from-amber-200 to-orange-300 text-amber-900' },
    { worry: 'Takut Sendirian', calm: 'Aku Kuat 💪', color: 'from-teal-200 to-emerald-300 text-emerald-900' },
    { worry: 'Gelombang Cemas', calm: 'Ombak Reda 🌊', color: 'from-blue-200 to-cyan-300 text-blue-900' },
    { worry: 'Pikiran Negatif', calm: 'Hati Damai ☀️', color: 'from-pink-200 to-rose-300 text-rose-900' },
    { worry: 'Tegang & Lelah', calm: 'Bahu Rileks 🍃', color: 'from-indigo-200 to-violet-300 text-indigo-900' }
];

function spawnAllBubbles() {
    const shuffled = [...WORRY_WORDS].sort(() => Math.random() - 0.5);
    document.getElementById('bubbleArena').innerHTML = shuffled.map(item => `
        <button type="button" onclick="popBubble(this, '${item.calm}')"
            class="h-28 rounded-full bg-gradient-to-br ${item.color} shadow-md border-2 border-white/80 flex flex-col items-center justify-center p-3 text-center hover:scale-105 transition">
            <span class="text-xs sm:text-sm font-extrabold">${item.worry}</span>
            <span class="text-[10px] opacity-75 mt-1">Klik untuk pecahkan</span>
        </button>
    `).join('');
}
function popBubble(btn, calm) {
    if (btn.dataset.popped) return;
    btn.dataset.popped = '1';
    bubblePopped++;
    document.getElementById('statBubble').textContent = bubblePopped + ' Meletus';
    btn.className = 'h-28 rounded-3xl bg-white border-2 border-emerald-300 flex flex-col items-center justify-center p-3 text-center transition';
    btn.innerHTML = `<span class="text-lg">✨</span><span class="text-xs font-extrabold text-emerald-700">${calm}</span>`;
}
spawnAllBubbles();

// 2. Napas 4-7-8 & Tangkap Bintang
function toggleBreathExercise() {
    const btn = document.getElementById('breathToggleBtn');
    if (breathRunning) {
        clearInterval(breathTimer);
        breathRunning = false;
        btn.textContent = '▶ Mulai Panduan Napas';
        document.getElementById('breathRing').style.transform = 'scale(1)';
        return;
    }
    breathRunning = true;
    btn.textContent = '⏸ Hentikan';
    let sec = 0;
    breathTimer = setInterval(() => {
        const lbl = document.getElementById('breathPhaseLabel');
        const num = document.getElementById('breathTimerNum');
        const ring = document.getElementById('breathRing');
        if (sec < 4) { lbl.textContent = 'Tarik Napas'; num.textContent = (4 - sec) + 'd'; ring.style.transform = 'scale(1.65)'; }
        else if (sec < 11) { lbl.textContent = 'Tahan Pelan'; num.textContent = (11 - sec) + 'd'; ring.style.transform = 'scale(1.65)'; }
        else { lbl.textContent = 'Hembuskan'; num.textContent = (19 - sec) + 'd'; ring.style.transform = 'scale(1)'; }
        sec = (sec + 1) % 19;
    }, 1000);
}

function startStarSky() {
    starTimer = setInterval(() => {
        const box = document.getElementById('starSkyBox');
        if (!box || box.offsetParent === null) return;
        const star = document.createElement('button');
        star.type = 'button';
        star.style.left = (Math.floor(Math.random() * 80) + 5) + '%';
        star.style.top = (Math.floor(Math.random() * 72) + 8) + '%';
        star.className = 'absolute text-2xl sm:text-3xl hover:scale-125 transition animate-pulse';
        star.textContent = '⭐';
        star.onclick = () => {
            starsCaught++;
            document.getElementById('starScoreNum').textContent = starsCaught;
            document.getElementById('statStar').textContent = starsCaught + ' Bintang';
            star.remove();
        };
        box.appendChild(star);
        setTimeout(() => star.remove(), 2300);
    }, 950);
}

// 3. Tebak Kartu Avatar
const AV_KEYS = ['mochi', 'boba', 'lulu', 'kumo', 'pipi', 'kiko'];
let cards = [], flipped = [], matched = [], lock = false;

function setupMemoryGame() {
    cards = [...AV_KEYS, ...AV_KEYS].sort(() => Math.random() - 0.5);
    flipped = []; matched = []; lock = false;
    renderMemory();
}
function renderMemory() {
    document.getElementById('memoryBoard').innerHTML = cards.map((k, idx) => {
        const open = flipped.includes(idx) || matched.includes(k);
        const svgHtml = document.getElementById('tpl_av_' + k).innerHTML;
        return `
        <button type="button" onclick="flipCard(${idx})"
            class="aspect-square rounded-2xl border-2 flex flex-col items-center justify-center p-2 transition ${
                open ? 'border-indigo-400 bg-white shadow-md' : 'border-indigo-100 bg-gradient-to-br from-indigo-500 to-pink-400 text-white'
            }">
            ${open ? `<div class="w-12 h-12 rounded-full overflow-hidden mb-1">${svgHtml}</div><span class="text-[10px] font-extrabold text-slate-700 capitalize">${k}</span>`
                   : `<span class="text-2xl font-extrabold">P</span>`}
        </button>`;
    }).join('');
}
function flipCard(idx) {
    if (lock || flipped.includes(idx) || matched.includes(cards[idx])) return;
    flipped.push(idx);
    renderMemory();
    if (flipped.length === 2) {
        lock = true;
        const [a, b] = flipped;
        if (cards[a] === cards[b]) {
            matched.push(cards[a]);
            flipped = []; lock = false;
            renderMemory();
            if (matched.length === 6) {
                memoryWins++;
                document.getElementById('statMemory').textContent = memoryWins + ' Menang';
            }
        } else {
            setTimeout(() => { flipped = []; lock = false; renderMemory(); }, 700);
        }
    }
}
</script>
@endsection