@extends('layouts.app')

@section('content')
@php $currentAv = \App\Helpers\AvatarHelper::get($admin->avatar ?? 'kiko'); @endphp

<div class="max-w-3xl mx-auto space-y-6">
    <!-- Kartu Header Profil -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-sm bg-gradient-to-r from-indigo-50 via-white to-amber-50 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4 text-center sm:text-left">
            <div class="relative">
                <div class="w-20 h-20 rounded-full border-4 border-white shadow-md overflow-hidden">
                    {!! $currentAv['svg'] !!}
                </div>
                <button type="button" onclick="document.getElementById('avatarModal')?.classList.remove('hidden')"
                    class="absolute -bottom-1 -right-1 bg-indigo-600 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow hover:bg-indigo-700">
                    Avatar ✨
                </button>
            </div>
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">
                    Akun Administrator / Pakar
                </span>
                <h1 class="text-xl font-extrabold text-slate-800 mt-1">{{ $admin->name }}</h1>
                <p class="text-xs text-slate-500">{{ $admin->email }}</p>
            </div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-2xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50 transition">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- Form Ubah Nama, Email, dan Password -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-sm">
        <h2 class="text-lg font-extrabold text-slate-800">🔐 Pengaturan Akun Admin</h2>
        <p class="text-xs text-slate-500 mt-0.5 mb-5">Ubah nama tampilan pakar/admin, alamat email login, maupun kata sandi akunmu.</p>

        @if($errors->any())
            <div class="mb-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 text-xs font-bold space-y-1">
                @foreach($errors->all() as $err)
                    <p>⚠️ {{ $err }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap / Gelar Pakar</label>
                    <input type="text" name="name" value="{{ old('name', $admin->name) }}" required
                        placeholder="Masukkan nama admin..."
                        class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Login Admin</label>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}" required
                        placeholder="admin@peka.id"
                        class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100">
                <p class="text-xs font-extrabold text-slate-700 mb-1">Ganti Password (Opsional)</p>
                <p class="text-[11px] text-slate-400 mb-3">Kosongkan kedua kolom di bawah ini jika tidak ingin mengganti password saat ini.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru (Minimal 6 karakter)</label>
                        <input type="password" name="password" placeholder="••••••••"
                            class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••"
                            class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit"
                    class="px-6 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-500 text-white font-extrabold text-xs shadow-md hover:opacity-95 transition">
                    💾 Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection