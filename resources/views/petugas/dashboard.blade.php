@extends('petugas.app')

@section('content')
<div class="p-8 space-y-8">
    <!-- Header -->
    <h1 class="text-2xl font-bold">Selamat datang, {{ Auth::guard('petugas')->user()->nama_petugas }}</h1>
    <p class="mt-2">Level: {{ Auth::guard('petugas')->user()->level }}</p>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <h2 class="text-lg font-bold">Total Masyarakat</h2>
            <p class="text-3xl mt-2">{{ $totalMasyarakat }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <h2 class="text-lg font-bold">Laporan Masuk</h2>
            <p class="text-3xl mt-2">{{ $totalLaporanMasuk }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <h2 class="text-lg font-bold">Diproses</h2>
            <p class="text-3xl mt-2">{{ $totalProses }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <h2 class="text-lg font-bold">Selesai</h2>
            <p class="text-3xl mt-2">{{ $totalSelesai }}</p>
        </div>
    </div>

    <!-- Tabel Laporan Terbaru -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Daftar Laporan Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2 text-left">Nama Pelapor</th>
                        <th class="border px-4 py-2 text-left">Isi Laporan</th>
                        <th class="border px-4 py-2 text-left">Tanggal</th>
                        <th class="border px-4 py-2 text-left">Status</th>
                        <th class="border px-4 py-2 text-left">Tanggapan</th>
                        <th class="border px-4 py-2 text-left">Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2">{{ $row->masyarakat->nama ?? '-' }}</td>
                            <td class="border px-4 py-2">{{ Str::limit($row->isi_laporan, 50) }}</td>
                            <td class="border px-4 py-2">{{ $row->tgl_pengaduan }}</td>
                            <td class="border px-4 py-2">
                                @if($row->status == '0')
                                    <span class="px-2 py-1 text-sm bg-gray-300 rounded">Belum</span>
                                @elseif($row->status == 'proses')
                                    <span class="px-2 py-1 text-sm bg-yellow-400 rounded">Proses</span>
                                @else
                                    <span class="px-2 py-1 text-sm bg-green-400 rounded">Selesai</span>
                                @endif
                            </td>
                            <td class="border px-4 py-2">{{ $row->tanggapan->tanggapan ?? '-' }}</td>
                            <td class="border px-4 py-2">{{ $row->tanggapan->petugas->nama_petugas ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center border px-4 py-2">Belum ada laporan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
