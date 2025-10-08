<?php
namespace App\Exports;

use App\Models\Pengaduan;
use Maatwebsite\Excel\Concerns\FromCollection;  // pastikan ini ada
use Maatwebsite\Excel\Concerns\WithHeadings;

class PengaduanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Pengaduan::with(['masyarakat', 'tanggapan.petugas'])
            ->get()
            ->map(function($item){
                return [
                    'Tanggal' => $item->tgl_pengaduan,
                    'Pelapor' => $item->masyarakat->nama ?? '-',
                    'Isi Laporan' => $item->isi_laporan,
                    'Status' => $item->status,
                    'Tanggapan' => $item->tanggapan->tanggapan ?? '-',
                    'Petugas' => $item->tanggapan->petugas->nama_petugas ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return ['Tanggal', 'Pelapor', 'Isi Laporan', 'Status', 'Tanggapan', 'Petugas'];
    }
}
