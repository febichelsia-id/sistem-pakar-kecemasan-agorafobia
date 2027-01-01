@extends('layouts.app')

@section('content')
<div class="glass-card rounded-3xl p-6 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800">📬 Kotak Masuk Saran & Pesan Pengguna</h1>
            <p class="text-xs text-slate-500">Baca masukan pengguna dan kirimkan balasan yang langsung tampil di akun pengguna</p>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($sarans as $s)
        @php $uAv = \App\Helpers\AvatarHelper::get($s->user->avatar ?? 'mochi'); @endphp
        <div class="p-5 rounded-2xl border {{ $s->balasan_admin ? 'border-slate-200 bg-white' : 'border-amber-300 bg-amber-50/40' }}">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full overflow-hidden bg-white shadow-sm">{!! $uAv['svg'] !!}</div>
                    <div>
                        <p class="text-xs font-extrabold text-slate-800">
                            {{ $s->user->name ?? 'Pengguna' }}
                            <span class="text-amber-500 ml-1">{{ str_repeat('⭐', $s->rating) }}</span>
                        </p>
                        <p class="text-[10px] text-slate-400">{{ $s->kategori }} • {{ $s->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div>
                    @if($s->balasan_admin)
                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">Sudah Dibalas ✓</span>
                    @else
                        <span class="text-[11px] font-bold text-amber-700 bg-amber-100 px-2.5 py-1 rounded-full">Perlu Tanggapan</span>
                    @endif
                </div>
            </div>

            <p class="text-xs text-slate-700 bg-slate-50 p-3.5 rounded-xl border border-slate-100">{{ $s->pesan }}</p>

            <form action="{{ route('admin.saran.balas', $s->id) }}" method="POST" class="mt-3 flex flex-col sm:flex-row gap-2">
                @csrf
                <input type="text" name="balasan_admin" value="{{ $s->balasan_admin }}" required
                    placeholder="Tulis balasan pakar untuk {{ $s->user->name ?? 'pengguna' }}..."
                    class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-indigo-500">
                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shrink-0">
                    {{ $s->balasan_admin ? 'Perbarui Balasan' : 'Kirim Balasan' }}
                </button>
            </form>
        </div>
        @empty
        <p class="text-xs text-slate-400 text-center py-8">Belum ada saran atau masukan dari pengguna.</p>
        @endforelse
    </div>
</div>
@endsection