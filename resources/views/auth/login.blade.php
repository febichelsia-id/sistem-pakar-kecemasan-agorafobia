<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar PEKA — Peduli Kecemasan & Agorafobia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #fff1f2 0%, #f0f9ff 50%, #eef2ff 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/95 rounded-3xl max-w-5xl w-full p-6 sm:p-10 shadow-xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        
        <!-- Kiri (5 Kolom): Maskot PEKA (Bersih tanpa teks password) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-rose-100 via-sky-100 to-indigo-100 rounded-3xl p-8 text-center">
            <span class="inline-block px-3.5 py-1 rounded-full bg-white font-extrabold text-xs text-indigo-600 shadow-sm mb-3">
                PEKA • Sistem Pakar
            </span>
            <div class="flex justify-center -space-x-3 my-5">
                <div class="w-20 h-20 rounded-full border-4 border-white shadow-md overflow-hidden">{!! \App\Helpers\AvatarHelper::get('mochi')['svg'] !!}</div>
                <div class="w-24 h-24 rounded-full border-4 border-white shadow-lg overflow-hidden z-10">{!! \App\Helpers\AvatarHelper::get('boba')['svg'] !!}</div>
                <div class="w-20 h-20 rounded-full border-4 border-white shadow-md overflow-hidden">{!! \App\Helpers\AvatarHelper::get('lulu')['svg'] !!}</div>
            </div>
            <h2 class="text-xl font-extrabold text-slate-800">Peduli Kecemasan & Agorafobia</h2>
            <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                Deteksi dini gejala Gangguan Panik & Agorafobia menggunakan metode <strong>Dempster-Shafer</strong> dengan teman avatar lucu yang menenangkan hatimu.
            </p>
        </div>

        <!-- Kanan (7 Kolom): Tab Masuk & Daftar Akun Baru -->
        <div class="lg:col-span-7">
            <!-- Tombol Tab -->
            <div class="grid grid-cols-2 gap-2 p-1.5 rounded-2xl bg-slate-100 mb-6">
                <button type="button" id="tabLoginBtn" onclick="switchAuthTab('login')"
                    class="py-2.5 rounded-xl text-xs font-extrabold bg-white text-indigo-600 shadow-sm transition">
                    🔑 Masuk (Login)
                </button>
                <button type="button" id="tabRegisterBtn" onclick="switchAuthTab('register')"
                    class="py-2.5 rounded-xl text-xs font-extrabold text-slate-500 hover:text-slate-700 transition">
                    ✨ Daftar Akun Baru
                </button>
            </div>

            <!-- Pesan Error Validasi -->
            @if($errors->any())
                <div class="mb-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 text-xs font-bold">
                    ⚠️ {{ $errors->first() }}
                </div>
            @endif

            <!-- FORM 1: LOGIN -->
            <div id="formLoginBox">
                <h1 class="text-2xl font-extrabold text-slate-800">Masuk ke Akun PEKA 👋</h1>
                <p class="text-xs text-slate-500 mt-1 mb-5">Masukkan email dan kata sandi akun Pengguna atau Admin Anda.</p>

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email Anda..." required
                            class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                        <div class="relative">
                            <input type="password" id="loginPassword" name="password" placeholder="Masukkan kata sandi..." required
                                class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500 pr-10">
                            <button type="button" onclick="togglePass('loginPassword')"
                                class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 text-xs">👁️</button>
                        </div>
                    </div>
                    <button type="submit"
                        class="w-full py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-500 text-white font-extrabold text-xs shadow-md hover:opacity-95 transition">
                        Masuk Sekarang →
                    </button>
                </form>

                <p class="text-center text-xs text-slate-500 mt-5">
                    Belum punya akun PEKA?
                    <button type="button" onclick="switchAuthTab('register')" class="font-extrabold text-indigo-600 hover:underline">
                        Daftar Akun Baru di sini
                    </button>
                </p>
            </div>

            <!-- FORM 2: REGISTRASI AKUN PENGGUNA BARU -->
            <div id="formRegisterBox" class="hidden">
                <h1 class="text-2xl font-extrabold text-slate-800">Daftar Akun Pengguna ✨</h1>
                <p class="text-xs text-slate-500 mt-1 mb-4">Buat akun baru dan pilih karakter avatar lucu favoritmu!</p>

                <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Panggilan</label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Rina" required
                                class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="rina@email.com" required
                                class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi (Min. 6 karakter)</label>
                            <input type="password" name="password" placeholder="••••••" required
                                class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Ulangi Kata Sandi</label>
                            <input type="password" name="password_confirmation" placeholder="••••••" required
                                class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Pilih Avatar Lucu Saat Registrasi -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Teman Avatar Lucu:</label>
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                            @foreach(\App\Helpers\AvatarHelper::all() as $key => $av)
                            <label class="cursor-pointer">
                                <input type="radio" name="avatar" value="{{ $key }}" class="peer hidden" {{ $loop->first ? 'checked' : '' }}>
                                <div class="p-2 rounded-2xl border-2 border-slate-100 peer-checked:border-indigo-500 peer-checked:bg-indigo-50/70 text-center transition">
                                    <div class="w-10 h-10 mx-auto rounded-full overflow-hidden mb-1">{!! $av['svg'] !!}</div>
                                    <p class="text-[10px] font-extrabold text-slate-700 capitalize">{{ $key }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-3 rounded-2xl bg-gradient-to-r from-pink-500 to-indigo-600 text-white font-extrabold text-xs shadow-md hover:opacity-95 transition">
                        🎉 Daftar & Masuk ke PEKA
                    </button>
                </form>

                <p class="text-center text-xs text-slate-500 mt-4">
                    Sudah punya akun?
                    <button type="button" onclick="switchAuthTab('login')" class="font-extrabold text-indigo-600 hover:underline">
                        Masuk di sini
                    </button>
                </p>
            </div>
        </div>
    </div>

    <script>
        function switchAuthTab(tab) {
            const loginBox = document.getElementById('formLoginBox');
            const regBox = document.getElementById('formRegisterBox');
            const loginBtn = document.getElementById('tabLoginBtn');
            const regBtn = document.getElementById('tabRegisterBtn');

            if (tab === 'register') {
                loginBox.classList.add('hidden');
                regBox.classList.remove('hidden');
                regBtn.className = 'py-2.5 rounded-xl text-xs font-extrabold bg-white text-indigo-600 shadow-sm transition';
                loginBtn.className = 'py-2.5 rounded-xl text-xs font-extrabold text-slate-500 hover:text-slate-700 transition';
            } else {
                regBox.classList.add('hidden');
                loginBox.classList.remove('hidden');
                loginBtn.className = 'py-2.5 rounded-xl text-xs font-extrabold bg-white text-indigo-600 shadow-sm transition';
                regBtn.className = 'py-2.5 rounded-xl text-xs font-extrabold text-slate-500 hover:text-slate-700 transition';
            }
        }

        function togglePass(inputId) {
            const el = document.getElementById(inputId);
            el.type = el.type === 'password' ? 'text' : 'password';
        }

        @if($errors->has('name') || $errors->has('password_confirmation'))
            switchAuthTab('register');
        @endif
    </script>
</body>
</html>