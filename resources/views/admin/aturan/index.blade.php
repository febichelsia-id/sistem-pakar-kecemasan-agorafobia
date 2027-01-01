@extends('layouts.app')

@section('content')
<div class="glass-card rounded-3xl p-6 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800">⚖️ CRUD Basis Aturan & Densitas Pakar m(X)</h1>
            <p class="text-xs text-slate-500">Hubungkan gejala dengan hipotesis tunggal maupun Semesta Θ beserta bobot densitasnya</p>
        </div>
        <button type="button" onclick="bukaModalAturan('create')"
            class="px-4 py-2.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-500 text-white text-xs font-bold shadow-sm hover:opacity-95 transition">
            + Tambah Aturan
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-indigo-50/80 text-indigo-900">
                    <th class="p-3 rounded-tl-2xl font-extrabold">Aturan</th>
                    <th class="p-3 font-extrabold">Gejala</th>
                    <th class="p-3 font-extrabold">Hipotesis Konklusi</th>
                    <th class="p-3 font-extrabold">m(X)</th>
                    <th class="p-3 font-extrabold">m(Θ)</th>
                    <th class="p-3 rounded-tr-2xl font-extrabold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($aturans as $a)
                @php
                    $mX = (float) $a->densitas_pakar;
                    $mTheta = 1 - $mX;
                @endphp
                <tr class="hover:bg-slate-50">
                    <td class="p-3 font-extrabold text-indigo-600">{{ $a->kode_aturan }}</td>
                    <td class="p-3 text-slate-700">
                        <strong>{{ $a->gejala->kode_gejala ?? '?' }}</strong> — {{ $a->gejala->nama_gejala ?? 'Gejala terhapus' }}
                    </td>
                    <td class="p-3 font-mono font-bold text-pink-600">
                        { {{ is_array($a->hipotesis) ? implode(', ', $a->hipotesis) : $a->hipotesis }} }
                    </td>
                    <td class="p-3 font-extrabold text-emerald-600">{{ number_format($mX, 2) }}</td>
                    <td class="p-3 font-mono text-slate-500">{{ number_format($mTheta, 2) }}</td>
                    <td class="p-3 text-right whitespace-nowrap space-x-1">
                        <button type="button"
                            onclick='bukaModalAturan("edit", @json($a))'
                            class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold">
                            Edit
                        </button>
                        <form action="{{ route('admin.aturan.destroy', $a->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-slate-400">Belum ada basis aturan pakar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit Basis Aturan -->
<div id="modalAturan" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 id="judulModalAturan" class="text-lg font-extrabold text-slate-800">Tambah Basis Aturan Pakar</h3>
            <button type="button" onclick="document.getElementById('modalAturan').classList.add('hidden')"
                class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">✕</button>
        </div>
        <form id="formAturan" action="{{ route('admin.aturan.store') }}" method="POST" class="space-y-3">
            @csrf
            <div id="methodAturan"></div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Aturan (misal: R12)</label>
                <input type="text" name="kode_aturan" id="inpKodeAturan" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Gejala Terkait</label>
                <select name="gejala_id" id="inpGejalaAturan" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs bg-white">
                    @foreach($gejalas as $g)
                        <option value="{{ $g->id }}">{{ $g->kode_gejala }} — {{ \Illuminate\Support\Str::limit($g->nama_gejala, 65) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Hipotesis yang Didukung (Centang semua untuk Semesta Θ)</label>
                <div class="space-y-1.5 p-3 rounded-xl bg-slate-50 border border-slate-200">
                    @foreach($gangguans as $gangguan)
                    <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="hipotesis[]" value="{{ $gangguan->kode_gangguan }}"
                            class="chk-hipotesis rounded text-indigo-600">
                        <span>{{ $gangguan->kode_gangguan }} — {{ $gangguan->nama_gangguan }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nilai Densitas Pakar m(X) [0.10 – 1.00]</label>
                <input type="number" step="0.05" min="0.1" max="1" name="densitas_pakar" id="inpDensitasAturan" value="0.60" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalAturan').classList.add('hidden')"
                    class="flex-1 py-2.5 rounded-2xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
                <button type="submit"
                    class="flex-1 py-2.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-500 text-white font-bold text-xs shadow-md">Simpan Aturan</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalAturan(mode, data = null) {
    const form = document.getElementById('formAturan');
    const methodDiv = document.getElementById('methodAturan');
    const checkboxes = document.querySelectorAll('.chk-hipotesis');

    if (mode === 'create') {
        document.getElementById('judulModalAturan').textContent = 'Tambah Basis Aturan Pakar';
        form.action = "{{ route('admin.aturan.store') }}";
        methodDiv.innerHTML = '';
        document.getElementById('inpKodeAturan').value = '';
        document.getElementById('inpDensitasAturan').value = '0.60';
        checkboxes.forEach((chk, idx) => chk.checked = (idx === 0));
    } else {
        document.getElementById('judulModalAturan').textContent = 'Edit Basis Aturan Pakar';
        form.action = `/admin/aturan/${data.id}`;
        methodDiv.innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('inpKodeAturan').value = data.kode_aturan;
        document.getElementById('inpGejalaAturan').value = data.gejala_id;
        document.getElementById('inpDensitasAturan').value = data.densitas_pakar;
        const hips = Array.isArray(data.hipotesis) ? data.hipotesis : [];
        checkboxes.forEach(chk => chk.checked = hips.includes(chk.value));
    }
    document.getElementById('modalAturan').classList.remove('hidden');
}
</script>
@endsection