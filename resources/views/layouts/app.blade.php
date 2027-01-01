<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PEKA — Peduli Kecemasan & Agorafobia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #fff1f2 0%, #f0f9ff 50%, #eef2ff 100%);
            min-height: 100vh;
            color: #334155;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }
    </style>
</head>
<body class="antialiased">
    @php $currentAvatar = \App\Helpers\AvatarHelper::get(auth()->user()->avatar ?? 'mochi'); @endphp

    <!-- Navbar Utama -->
    <header class="sticky top-0 z-40 bg-white/85 backdrop-blur-md border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-500 via-purple-500 to-pink-400 flex items-center justify-center text-white font-extrabold text-xl shadow-md">P</div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="font-extrabold text-xl bg-gradient-to-r from-indigo-600 to-pink-500 bg-clip-text text-transparent">PEKA</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ auth()->user()->role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-700' }} uppercase">
                            {{ auth()->user()->role === 'admin' ? 'Admin / Pakar' : 'Pengguna' }}
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400 -mt-0.5">Peduli Kecemasan & Agorafobia</p>
                </div>
            </a>

            <!-- Navigasi Khusus Role -->
            <nav class="flex items-center gap-1.5 text-xs font-semibold overflow-x-auto">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">Dashboard</a>
                    <a href="{{ route('admin.gangguan.index') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('admin.gangguan.*') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">Master Gangguan</a>
                    <a href="{{ route('admin.gejala.index') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('admin.gejala.*') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">Master Gejala</a>
                    <a href="{{ route('admin.aturan.index') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('admin.aturan.*') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">Basis Aturan</a>
                    <a href="{{ route('admin.saran.index') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('admin.saran.*') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">Kotak Saran</a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('user.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">🏠 Beranda</a>
                    <a href="{{ route('user.diagnosa.index') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('user.diagnosa.*') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">🩺 Cek Gejala</a>
                    <a href="{{ route('user.games') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('user.games') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">🎮 Pojok Tenang</a>
                    <a href="{{ route('user.saran') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('user.saran') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">💌 Saran & Pesan</a>
                    <a href="{{ route('user.diagnosa.riwayat') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('user.diagnosa.riwayat') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">🗂️ Riwayat</a>
                    <a href="{{ route('user.edukasi') }}" class="px-3 py-1.5 rounded-xl {{ request()->routeIs('user.edukasi') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-indigo-50' }}">📘 Edukasi</a>
                @endif
            </nav>

            <!-- Kartu Profil & Ganti Avatar -->
            <div class="flex items-center gap-2">
                <button type="button" onclick="document.getElementById('avatarModal').classList.remove('hidden')"
                    class="flex items-center gap-2 bg-gradient-to-r from-rose-50 to-indigo-50 border border-slate-200 pl-1.5 pr-3 py-1 rounded-full shadow-sm hover:from-rose-100 hover:to-indigo-100 transition">
                    <div class="w-8 h-8 rounded-full bg-white overflow-hidden">{!! $currentAvatar['svg'] !!}</div>
                    <div class="text-left leading-tight">
                        <p class="text-xs font-extrabold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-indigo-600 font-bold">Ganti Avatar ✨</p>
                    </div>
                </button>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-rose-500 hover:bg-rose-50 px-2.5 py-2 rounded-xl transition">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="max-w-7xl mx-auto px-4 py-6 sm:py-8">
        @if(session('success'))
            <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl text-xs font-bold">
                ✨ {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Modal Pilih Avatar Lucu -->
    <div id="avatarModal" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-800">Pilih Teman Avatar PEKA ✨</h3>
                    <p class="text-xs text-slate-500">Pilih karakter lucu yang menemani sesi konsultasimu</p>
                </div>
                <button type="button" onclick="document.getElementById('avatarModal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 font-bold">✕</button>
            </div>

            <form action="{{ route('profile.avatar') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-5">
                    @foreach(\App\Helpers\AvatarHelper::all() as $key => $av)
                    <label class="cursor-pointer">
                        <input type="radio" name="avatar" value="{{ $key }}" class="peer hidden" {{ auth()->user()->avatar === $key ? 'checked' : '' }}>
                        <div class="p-3 rounded-2xl border-2 border-slate-100 peer-checked:border-indigo-500 peer-checked:bg-indigo-50/70 text-center transition">
                            <div class="w-16 h-16 mx-auto rounded-full overflow-hidden mb-2">{!! $av['svg'] !!}</div>
                            <p class="text-xs font-extrabold text-slate-800 leading-tight">{{ $av['name'] }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
                <button type="submit" class="w-full py-3 rounded-2xl bg-gradient-to-r from-indigo-500 to-pink-500 text-white font-bold text-sm shadow-md">
                    Simpan Avatar Pilihan
                </button>
            </form>
        </div>
    </div>

<!-- WIDGET CHATBOT CURHAT TEMAN PEKA (TERHUBUNG KE GOOGLE GEMINI AI) -->
@if(auth()->user()->role === 'user')
<div class="fixed bottom-5 left-5 z-40">
    <!-- Jendela Obrolan -->
    <div id="pekaChatWindow" class="hidden mb-3 w-80 sm:w-96 bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl border border-indigo-100 overflow-hidden flex flex-col">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 p-4 text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-full bg-white p-0.5 overflow-hidden shadow-sm shrink-0">
                    {!! $currentAvatar['svg'] !!}
                </div>
                <div>
                    <h4 class="text-xs font-extrabold">{{ $currentAvatar['name'] }} (AI)</h4>
                    <p class="text-[10px] text-indigo-100 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span> Sahabat Curhat PEKA
                    </p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('pekaChatWindow').classList.add('hidden')"
                class="w-7 h-7 rounded-full bg-white/20 hover:bg-white/30 text-white text-xs font-bold transition">✕</button>
        </div>

        <!-- Daftar Pesan -->
        <div id="pekaChatMessages" class="p-4 h-72 overflow-y-auto space-y-3 bg-slate-50/70 text-xs">
            <div class="flex items-start gap-2">
                <div class="w-7 h-7 rounded-full overflow-hidden shrink-0 bg-white border border-slate-200">{!! $currentAvatar['svg'] !!}</div>
                <div class="max-w-[82%] px-3.5 py-2.5 rounded-2xl rounded-bl-sm bg-white border border-slate-200/80 text-slate-700 shadow-sm leading-relaxed">
                    Hai <strong>{{ auth()->user()->name }}</strong>, ruang ini aman buat kamu 🌸 Kamu nggak harus kuat sendirian hari ini. Ceritain aja pelan-pelan apa yang lagi bikin hatimu berat atau gelisah, aku dengerin sampai selesai ya.
                </div>
            </div>
        </div>

        <!-- Tombol Cepat Curhat -->
        <div class="px-3 py-2 bg-white border-t border-slate-100 flex gap-1.5 overflow-x-auto">
            <button type="button" onclick="kirimCurhatCepat('Hari ini rasanya capek banget dan pikiran penuh...')"
                class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-bold text-[10px] whitespace-nowrap hover:bg-rose-100 transition">🥺 Capek & overthinking</button>
            <button type="button" onclick="kirimCurhatCepat('Aku lagi takut keluar rumah atau ke tempat ramai')"
                class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 font-bold text-[10px] whitespace-nowrap hover:bg-indigo-100 transition">🫂 Takut tempat ramai</button>
            <button type="button" onclick="kirimCurhatCepat('Boleh temani aku tarik napas biar lebih tenang?')"
                class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[10px] whitespace-nowrap hover:bg-emerald-100 transition">🌬️ Temani aku tenang</button>
        </div>

        <!-- Input Kirim Curhat -->
        <form onsubmit="kirimCurhatKeAI(event)" class="p-3 bg-white border-t border-slate-100 flex gap-2">
            <input type="text" id="pekaChatInput" placeholder="Ceritakan perasaanmu di sini..." required
                class="flex-1 px-3.5 py-2 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
            <button type="submit" id="pekaChatSendBtn"
                class="px-3.5 py-2 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-sm transition">
                Kirim
            </button>
        </form>
    </div>

    <!-- Tombol Bubble Pembuka -->
    <button type="button" onclick="document.getElementById('pekaChatWindow').classList.toggle('hidden')"
        class="group flex items-center gap-2.5 bg-white hover:bg-indigo-50 border-2 border-indigo-200 pl-2 pr-4 py-2 rounded-full shadow-xl transition hover:-translate-y-0.5">
        <div class="w-9 h-9 rounded-full overflow-hidden shadow-sm">{!! $currentAvatar['svg'] !!}</div>
        <div class="text-left leading-tight">
            <p class="text-xs font-extrabold text-slate-800">Curhat ke Teman PEKA 💬</p>
            <p class="text-[10px] text-indigo-600 font-bold">Sahabat Empati 24/7</p>
        </div>
    </button>
</div>

<script>
function kirimCurhatCepat(teks) {
    document.getElementById('pekaChatInput').value = teks;
    kirimCurhatKeAI(new Event('submit'));
}

async function kirimCurhatKeAI(e) {
    e.preventDefault();
    const input = document.getElementById('pekaChatInput');
    const box   = document.getElementById('pekaChatMessages');
    const btn   = document.getElementById('pekaChatSendBtn');
    const pesan = input.value.trim();
    if (!pesan) return;

    // Tampilkan pesan pengguna
    const userBubble = document.createElement('div');
    userBubble.className = 'flex justify-end';
    userBubble.innerHTML = `<div class="max-w-[80%] px-3.5 py-2.5 rounded-2xl rounded-br-sm bg-indigo-600 text-white shadow-sm leading-relaxed"></div>`;
    userBubble.firstChild.textContent = pesan;
    box.appendChild(userBubble);

    input.value = '';
    btn.disabled = true;

    // Indikator mengetik
    const loadingId = 'typing_' + Date.now();
    const typingDiv = document.createElement('div');
    typingDiv.id = loadingId;
    typingDiv.className = 'flex items-start gap-2';
    typingDiv.innerHTML = `
        <div class="w-7 h-7 rounded-full overflow-hidden shrink-0 bg-white border border-slate-200">{!! $currentAvatar['svg'] !!}</div>
        <div class="px-3.5 py-2.5 rounded-2xl rounded-bl-sm bg-white border border-slate-200/80 text-slate-400 italic">
            Sedang mendengarkan & mengetik... 🌸
        </div>
    `;
    box.appendChild(typingDiv);
    box.scrollTop = box.scrollHeight;

    try {
        const res = await fetch("{{ route('user.chatbot') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({ message: pesan })
        });
        const data = await res.json();
        document.getElementById(loadingId).innerHTML = `
            <div class="w-7 h-7 rounded-full overflow-hidden shrink-0 bg-white border border-slate-200">{!! $currentAvatar['svg'] !!}</div>
            <div class="max-w-[82%] px-3.5 py-2.5 rounded-2xl rounded-bl-sm bg-white border border-slate-200/80 text-slate-700 shadow-sm leading-relaxed">
                ${data.reply}
            </div>
        `;
    } catch (err) {
        document.getElementById(loadingId).remove();
    } finally {
        btn.disabled = false;
        box.scrollTop = box.scrollHeight;
    }
}
</script>
@endif

</body>
</html>