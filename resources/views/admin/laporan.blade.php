@extends('layouts.app')

@section('content')
<div class="p-8 space-y-4">
    <h1 class="text-2xl font-bold">Laporan Pengaduan</h1>

    <div class="flex space-x-2 mb-4">
        <!-- <a href="{{ route('admin.laporan.excel') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Download Excel</a> -->
        <a href="{{ route('admin.laporan.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Download PDF</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">Tanggal</th>
                    <th class="border px-4 py-2">Pelapor</th>
                    <th class="border px-4 py-2">Isi Laporan</th>
                    <th class="border px-4 py-2">Status</th>
                    <th class="border px-4 py-2">Tanggapan</th>
                    <th class="border px-4 py-2">Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-2">{{ $row->tgl_pengaduan }}</td>
                        <td class="border px-4 py-2">{{ $row->masyarakat->nama ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ Str::limit($row->isi_laporan, 50) }}</td>
                        <td class="border px-4 py-2">{{ ucfirst($row->status) }}</td>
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
@endsection
