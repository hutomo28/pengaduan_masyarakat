@extends('petugas.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Verifikasi & Tanggapan</h1>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 p-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Pelapor</th>
                <th class="border px-4 py-2">Isi Laporan</th>
                <th class="border px-4 py-2">Tanggal</th>
                <th class="border px-4 py-2">Foto</th> <!-- ✅ Tambah kolom Foto -->
                <th class="border px-4 py-2">Status</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengaduan as $p)
            <tr>
                <td class="border px-4 py-2">{{ $p->id_pengaduan }}</td>
                <td class="border px-4 py-2">{{ $p->masyarakat->nama }}</td>
                <td class="border px-4 py-2">{{ $p->isi_laporan }}</td>
                <td class="border px-4 py-2">{{ $p->tgl_pengaduan }}</td>
                <td class="border px-4 py-2 text-center">
    @if($p->foto)
        <a href="{{ asset('storage/'.$p->foto) }}" target="_blank">
            <img src="{{ asset('storage/'.$p->foto) }}" 
                 alt="Bukti" class="mx-auto border rounded" width="80">
        </a>
    @else
        <span class="text-gray-500">-</span>
    @endif
</td>

                <td class="border px-4 py-2">
                    @if($p->status == '0')
                        <span class="bg-gray-300 px-2 py-1 rounded">Belum</span>
                    @elseif($p->status == 'proses')
                        <span class="bg-yellow-400 px-2 py-1 rounded">Proses</span>
                    @else
                        <span class="bg-green-500 text-white px-2 py-1 rounded">Selesai</span>
                    @endif
                </td>
                <td class="border px-4 py-2 space-x-2">
                    <!-- Verifikasi -->
                    <form action="{{ route('petugas.pengaduan.verifikasi', $p->id_pengaduan) }}" 
                          method="POST" class="inline">
                        @csrf
                        @method('PUT')
                        <select name="status" onchange="this.form.submit()" class="border px-2 py-1">
                            <option value="0" {{ $p->status=='0'?'selected':'' }}>Belum</option>
                            <option value="proses" {{ $p->status=='proses'?'selected':'' }}>Proses</option>
                            <option value="selesai" {{ $p->status=='selesai'?'selected':'' }}>Selesai</option>
                        </select>
                    </form>

                    <!-- Tanggapan -->
                    <button onclick="openModal('modalTanggapan{{ $p->id_pengaduan }}')" 
                            class="bg-blue-600 text-white px-3 py-1 rounded">Tanggapi</button>
                </td>
            </tr>

            <!-- Modal Tanggapan -->
            <div id="modalTanggapan{{ $p->id_pengaduan }}" 
                 class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
                <div class="bg-white p-6 rounded shadow w-96">
                    <h2 class="text-xl font-bold mb-4">Beri Tanggapan</h2>
                    <form action="{{ route('petugas.pengaduan.tanggapan', $p->id_pengaduan) }}" method="POST">
                        @csrf
                        <textarea name="tanggapan" class="w-full border p-2 mb-2" rows="4" required></textarea>
                        <div class="flex justify-end space-x-2">
                            <button type="button" 
                                    onclick="closeModal('modalTanggapan{{ $p->id_pengaduan }}')" 
                                    class="px-4 py-2 border rounded">Batal</button>
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Script Modal -->
<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
</script>
@endsection
