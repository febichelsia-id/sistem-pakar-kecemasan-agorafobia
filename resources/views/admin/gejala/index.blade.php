@extends('layouts.app')

@section('content')
<div class="glass-card rounded-3xl p-6 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800">🩺 CRUD Master Gejala Klinis</h1>
            <p class="text-xs text-slate-500">Tambah, ubah, atau hapus indikator gejala yang tampil pada halaman cek gejala pengguna</p>
        </div>
        <button type="button" onclick="bukaModalGejala('create')"
            class="px-4 py-2.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-500 text-white text-xs font-bold shadow-sm hover:opacity-95 transition">
            + Tambah Gejala
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-indigo-50/80 text-indigo-900">
                    <th class="p-3 rounded-tl-2xl font-extrabold">Kode Gejala</th>
                    <th class="p-3 font-extrabold">Kode Sumber</th>
                    <th class="p-3 font-extrabold">Deskripsi Gejala</th>
                    <th class="p-3 rounded-tr-2xl font-extrabold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($gejalas as $g)
                <tr class="hover:bg-slate-50">
                    <td class="p-3 font-extrabold text-indigo-600">{{ $g->kode_gejala }}</td>
                    <td class="p-3 font-mono text-slate-400">{{ $g->kode_sumber ?? '-' }}</td>
                    <td class="p-3 text-slate-700">{{ $g->nama_gejala }}</td>
                    <td class="p-3 text-right whitespace-nowrap space-x-1">
                        <button type="button"
                            onclick='bukaModalGejala("edit", @json($g))'
                            class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold">
                            Edit
                        </button>
                        <form action="{{ route('admin.gejala.destroy', $g->id) }}" method="POST" class="inline">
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
                    <td colspan="4" class="p-6 text-center text-slate-400">Belum ada data gejala.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit Gejala -->
<div id="modalGejala" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <h3 id="judulModalGejala" class="text-lg font-extrabold text-slate-800">Tambah Data Gejala</h3>
            <button type="button" onclick="document.getElementById('modalGejala').classList.add('hidden')"
                class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">✕</button>
        </div>
        <form id="formGejala" action="{{ route('admin.gejala.store') }}" method="POST" class="space-y-3">
            @csrf
            <div id="methodGejala"></div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Gejala (misal: G12)</label>
                    <input type="text" name="kode_gejala" id="inpKodeGejala" required
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Sumber (Opsional)</label>
                    <input type="text" name="kode_sumber" id="inpSumberGejala" placeholder="misal: G23"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Gejala</label>
                <textarea name="nama_gejala" id="inpNamaGejala" rows="3" required
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs"></textarea>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalGejala').classList.add('hidden')"
                    class="flex-1 py-2.5 rounded-2xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
                <button type="submit"
                    class="flex-1 py-2.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-pink-500 text-white font-bold text-xs shadow-md">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalGejala(mode, data = null) {
    const form = document.getElementById('formGejala');
    const methodDiv = document.getElementById('methodGejala');
    if (mode === 'create') {
        document.getElementById('judulModalGejala').textContent = 'Tambah Data Gejala';
        form.action = "{{ route('admin.gejala.store') }}";
        methodDiv.innerHTML = '';
        document.getElementById('inpKodeGejala').value = '';
        document.getElementById('inpSumberGejala').value = '';
        document.getElementById('inpNamaGejala').value = '';
    } else {
        document.getElementById('judulModalGejala').textContent = 'Edit Data Gejala';
        form.action = `/admin/gejala/${data.id}`;
        methodDiv.innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('inpKodeGejala').value = data.kode_gejala;
        document.getElementById('inpSumberGejala').value = data.kode_sumber ?? '';
        document.getElementById('inpNamaGejala').value = data.nama_gejala;
    }
    document.getElementById('modalGejala').classList.remove('hidden');
}
</script>
@endsection