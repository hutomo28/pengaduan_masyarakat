<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengaduan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .status-0 {
            background-color: #ccc;
            color: #000;
            padding: 2px 4px;
            border-radius: 3px;
        }
        .status-proses {
            background-color: #f1c40f;
            color: #000;
            padding: 2px 4px;
            border-radius: 3px;
        }
        .status-selesai {
            background-color: #2ecc71;
            color: #fff;
            padding: 2px 4px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <h1>Laporan Pengaduan Masyarakat</h1>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Pelapor</th>
                <th>Isi Laporan</th>
                <th>Status</th>
                <th>Tanggapan</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($laporan as $row)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $row->tgl_pengaduan }}</td>
                    <td>{{ $row->masyarakat->nama ?? '-' }}</td>
                    <td>{{ $row->isi_laporan }}</td>
                    <td>
                        @if($row->status == '0')
                            <span class="status-0">Belum</span>
                        @elseif($row->status == 'proses')
                            <span class="status-proses">Proses</span>
                        @else
                            <span class="status-selesai">Selesai</span>
                        @endif
                    </td>
                    <td>{{ $row->tanggapan->tanggapan ?? '-' }}</td>
                    <td>{{ $row->tanggapan->petugas->nama_petugas ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada laporan</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align:right;">Dicetak pada: {{ date('d-m-Y H:i') }}</p>
</body>
</html>
