<div class="w-64 bg-blue-800 text-white flex flex-col min-h-screen">
    <div class="p-6 text-2xl font-bold border-b border-blue-700">
        Admin Panel
    </div>

    <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}" 
           class="block px-4 py-2 rounded hover:bg-blue-700">
            Dashboard
        </a>

        @if(Auth::guard('petugas')->user()->level == 'admin')
        <a href="{{ route('petugas.index') }}" 
           class="block px-4 py-2 rounded hover:bg-blue-700">
            Kelola Petugas
        </a>
        @endif

        <a href="{{ route('admin.pengaduan') }}" 
        class="block px-4 py-2 rounded hover:bg-blue-700">
            Verifikasi & Tanggapan
        </a>

        <a href="{{ route('admin.laporan') }}" 
         class="block px-4 py-2 rounded hover:bg-blue-700">
            Laporan
        </a>
    </nav>
</div>
