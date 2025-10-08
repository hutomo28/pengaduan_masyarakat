<div class="w-64 bg-blue-800 text-white flex flex-col min-h-screen">
    <div class="p-6 text-2xl font-bold border-b border-blue-700">
        Petugas Panel
    </div>

    <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('petugas.dashboard') }}" 
           class="block px-4 py-2 rounded hover:bg-blue-700">
            Dashboard
        </a>

        <a href="{{ route('petugas.pengaduan') }}" 
           class="block px-4 py-2 rounded hover:bg-blue-700">
            Verifikasi & Tanggapan
        </a>
    </nav>
</div>
