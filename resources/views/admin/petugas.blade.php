@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Kelola Petugas</h1>

    <!-- Tombol Modal Tambah -->
    <button onclick="openModal('modalTambah')" 
            class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Petugas</button>

    @if(session('success'))
        <div class="mt-4 bg-green-100 text-green-700 p-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full mt-4 border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Nama</th>
                <th class="border px-4 py-2">Username</th>
                <th class="border px-4 py-2">Telepon</th>
                <th class="border px-4 py-2">Level</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($petugas as $p)
            <tr>
                <td class="border px-4 py-2">{{ $p->id_petugas }}</td>
                <td class="border px-4 py-2">{{ $p->nama_petugas }}</td>
                <td class="border px-4 py-2">{{ $p->username }}</td>
                <td class="border px-4 py-2">{{ $p->telp }}</td>
                <td class="border px-4 py-2">{{ $p->level }}</td>
                <td class="border px-4 py-2 space-x-2">
                    <!-- Tombol Edit -->
                    <button onclick="openModal('modalEdit{{ $p->id_petugas }}')" 
                            class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</button>

                    <!-- Tombol Hapus -->
                    <button onclick="openModal('modalHapus{{ $p->id_petugas }}')" 
                            class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                </td>
            </tr>

            <!-- Modal Edit -->
            <div id="modalEdit{{ $p->id_petugas }}" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
                <div class="bg-white p-6 rounded shadow w-96">
                    <h2 class="text-xl font-bold mb-4">Edit Petugas</h2>
                    <form action="{{ route('petugas.update', $p->id_petugas) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="text" name="nama_petugas" value="{{ $p->nama_petugas }}" class="w-full border p-2 mb-2" required>
                        <input type="text" name="username" value="{{ $p->username }}" class="w-full border p-2 mb-2" required>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full border p-2 mb-2" minlength="6">

                        <input type="text" name="telp" value="{{ $p->telp }}" class="w-full border p-2 mb-2">
                        <select name="level" class="w-full border p-2 mb-2" required>
                            <option value="admin" {{ $p->level=='admin'?'selected':'' }}>Admin</option>
                            <option value="petugas" {{ $p->level=='petugas'?'selected':'' }}>Petugas</option>
                        </select>
                        <div class="flex justify-end space-x-2">
                            <button type="button" onclick="closeModal('modalEdit{{ $p->id_petugas }}')" class="px-4 py-2 border rounded">Batal</button>
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Hapus -->
            <div id="modalHapus{{ $p->id_petugas }}" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
                <div class="bg-white p-6 rounded shadow w-96">
                    <h2 class="text-xl font-bold mb-4">Konfirmasi Hapus</h2>
                    <p>Yakin ingin menghapus <b>{{ $p->nama_petugas }}</b>?</p>
                    <form action="{{ route('petugas.destroy', $p->id_petugas) }}" method="POST" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <div class="flex justify-end space-x-2">
                            <button type="button" onclick="closeModal('modalHapus{{ $p->id_petugas }}')" class="px-4 py-2 border rounded">Batal</button>
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
    <div class="bg-white p-6 rounded shadow w-96">
        <h2 class="text-xl font-bold mb-4">Tambah Petugas</h2>
        <form action="{{ route('petugas.store') }}" method="POST">
            @csrf
            <input type="text" name="nama_petugas" placeholder="Nama Petugas" class="w-full border p-2 mb-2" required>
            <input type="text" name="username" placeholder="Username" class="w-full border p-2 mb-2" required>
            <input type="password" name="password" placeholder="Password" class="w-full border p-2 mb-2" required minlength="6">
            <input type="text" name="telp" placeholder="No. Telp" class="w-full border p-2 mb-2">
            <select name="level" class="w-full border p-2 mb-2" required>
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
            </select>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeModal('modalTambah')" class="px-4 py-2 border rounded">Batal</button>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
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
