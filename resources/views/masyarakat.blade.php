<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Pengaduan Masyarakat</title>
    <link rel="stylesheet" href="{{ asset('css/masyarakat.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #d3d3d3 ;
        }

        /* Header */
        .header {
            background: #04bbdf;
            padding: 15px 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 20px;
            font-weight: bold;
        }
        .user-box {
            background: #34495e;
            padding: 10px 15px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-details {
            display: flex;
            flex-direction: column;
        }
        .user-name {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }
        .user-nik {
            font-size: 12px;
            margin: 0;
            color: #ddd;
        }
        .btn-logout {
            background: #e74c3c;
            border: none;
            padding: 8px 15px;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-logout:hover {
            background: #c0392b;
            transition: 0.3s;
        }

        /* Container & Box */
        .container {
            padding: 20px;
        }
        .box {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: 0.2s;
        }
        .box:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .box h3 {
            margin-bottom: 15px;
            color: #333;
        }

        /* Form Pengaduan */
        textarea, input[type="file"] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
            font-size: 14px;
        }
        textarea:focus, input[type="file"]:focus {
            border-color: #2c3e50;
            outline: none;
        }
        .btn-submit {
            background: #3498db;
            border: none;
            padding: 10px 20px;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background: #2980b9;
            transition: 0.3s;
        }

        /* Riwayat Laporan */
        .box ul {
            list-style: none;
            padding: 0;
        }
        .box li {
            background: #f9f9f9;
            border: 1px solid #ddd;
            margin-bottom: 8px;
            padding: 10px;
            border-radius: 5px;
        }
        .status-gray { color: gray; }
        .status-orange { color: orange; }
        .status-green { color: green; }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <div class="logo">Pengaduan Masyarakat</div>
        <div class="user-box">
            <div class="user-details">
                <p class="user-name">👤 {{ Auth::guard('masyarakat')->user()->nama }}</p>
                <p class="user-nik">NIK: {{ Auth::guard('masyarakat')->user()->nik }}</p>
            </div>
            <form action="{{ route('masyarakat.logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <div class="container">
        <!-- Penjelasan -->
        <div class="box">
            <h3>Penjelasan</h3>
            <p>Sistem Pengaduan Masyarakat ini digunakan untuk melaporkan keluhan atau masalah secara online. 
            Laporan akan diverifikasi dan diproses oleh petugas terkait.</p>
        </div>

        <!-- FAQ -->
        <div class="box">
            <h3>Pertanyaan Umum</h3>
            <p><strong>1. Bagaimana cara membuat laporan?</strong><br>
            Isi form pengaduan dengan lengkap, sertakan foto bila perlu, lalu klik tombol <i>Kirim Laporan</i>.</p>

            <p><strong>2. Apa saja status laporan?</strong><br>
            - <span class="status-gray">Belum ditanggapi</span>: laporan baru masuk.<br>
            - <span class="status-orange">Sedang diproses</span>: laporan sudah ditangani.<br>
            - <span class="status-green">Selesai</span>: laporan sudah selesai diproses.</p>
        </div>

        <!-- Form Pengaduan -->
        <div class="box">
            <h3>Form Pengaduan</h3>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <textarea name="isi_laporan" rows="4" placeholder="Tulis laporan Anda..." required></textarea><br>
                <input type="file" name="foto"><br>
                <button type="submit" class="btn-submit">Kirim Laporan</button>
            </form>
        </div>

        <!-- Riwayat Laporan -->
        <div class="box">
            <h3>Riwayat Laporan</h3>
            @if($pengaduan->isEmpty())
                <p>Belum ada laporan yang Anda kirim.</p>
            @else
                <ul>
                    @foreach($pengaduan as $p)
                        <li>
                            <strong>{{ $p->tgl_pengaduan }}</strong><br>
                            {{ $p->isi_laporan }}
                            <p class="status">
                                Status: 
                                @if($p->status == '0')
                                    <span class="status-gray">Belum ditanggapi</span>
                                @elseif($p->status == 'proses')
                                    <span class="status-orange">Sedang diproses</span>
                                @else
                                    <span class="status-green">Selesai</span>
                                @endif
                            </p>
                            @if($p->foto)
                                <img src="{{ asset('storage/'.$p->foto) }}" width="150">
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</body>
</html>
