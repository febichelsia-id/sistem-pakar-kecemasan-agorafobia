@extends('layouts.app')

@section('content')
<div class="glass-card rounded-3xl p-6 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800">🧩 CRUD Master Gangguan (Hipotesis Semesta Θ)</h1>
            <p class="text-xs text-slate-500">Tambah, ubah, atau hapus kategori gangguan dalam sistem pakar PEKA</p>
        </div>
        <button type="button" onclick="bukaModalGangguan('create')"
            class="px-4 py-2.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-500 text-white text-xs font-bold shadow-sm hover:opacity-95 transition">
            + Tambah Gangguan
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-indigo-50/80 text-indigo-900">
                    <th class="p-3 rounded-tl-2xl font-extrabold">Kode</th>
                    <th class="p-3 font-extrabold">Nama Gangguan</th>
                    <th class="p-3 font-extrabold">Keterangan Klinis</th>
                    <th class="p-3 font-extrabold">Solusi / Rekomendasi</th>
                    <th class="p-3 rounded-tr-2xl font-extrabold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($gangguans as $g)
                <tr class="hover:bg-slate-50">
                    <td class="p-3 font-extrabold text-indigo-600">{{ $g->kode_gangguan }}</td>
                    <td class="p-3 font-bold text-slate-800">{{ $g->nama_gangguan }}</td>
                    <td class="p-3 text-slate-600">{{ $g->keterangan_klinis }}</td>
                    <td class="p-3 text-slate-500 max-w-xs">{{ $g->solusi }}</td>
                    <td class="p-3 text-right whitespace-nowrap space-x-1">
                        <button type="button"
                            onclick='bukaModalGangguan("edit", @json($g))'
                            class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold">
                            Edit
                        </button>
                        <form action="{{ route('admin.gangguan.destroy', $g->id) }}" method="POST" class="inline">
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
                    <td colspan="5" class="p-6 text-center text-slate-400">Belum ada data gangguan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit Gangguan -->
<div id="modalGangguan" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <h3 id="judulModalGangguan" class="text-lg font-extrabold text-slate-800">Tambah Data Gangguan</h3>
            <button type="button" onclick="document.getElementById('modalGangguan').classList.add('hidden')"
                class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">✕</button>
        </div>
        <form id="formGangguan" action="{{ route('admin.gangguan.store') }}" method="POST" class="space-y-3">
            @csrf
            <div id="methodGangguan"></div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Gangguan (misal: P03)</label>
                <input type="text" name="kode_gangguan" id="inpKodeGangguan" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Gangguan</label>
                <input type="text" name="nama_gangguan" id="inpNamaGangguan" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Klinis</label>
                <input type="text" name="keterangan_klinis" id="inpKetGangguan" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Solusi / Rekomendasi Penanganan</label>
                <textarea name="solusi" id="inpSolusiGangguan" rows="3" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs"></textarea>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalGangguan').classList.add('hidden')"
                    class="flex-1 py-2.5 rounded-2xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
                <button type="submit"
                    class="flex-1 py-2.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-500 text-white font-bold text-xs shadow-md">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalGangguan(mode, data = null) {
    const form = document.getElementById('formGangguan');
    const methodDiv = document.getElementById('methodGangguan');
    if (mode === 'create') {
        document.getElementById('judulModalGangguan').textContent = 'Tambah Data Gangguan';
        form.action = "{{ route('admin.gangguan.store') }}";
        methodDiv.innerHTML = '';
        document.getElementById('inpKodeGangguan').value = '';
        document.getElementById('inpNamaGangguan').value = '';
        document.getElementById('inpKetGangguan').value = '';
        document.getElementById('inpSolusiGangguan').value = '';
    } else {
        document.getElementById('judulModalGangguan').textContent = 'Edit Data Gangguan';
        form.action = `/admin/gangguan/${data.id}`;
        methodDiv.innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('inpKodeGangguan').value = data.kode_gangguan;
        document.getElementById('inpNamaGangguan').value = data.nama_gangguan;
        document.getElementById('inpKetGangguan').value = data.keterangan_klinis;
        document.getElementById('inpSolusiGangguan').value = data.solusi;
    }
    document.getElementById('modalGangguan').classList.remove('hidden');
}
</script>
@endsection