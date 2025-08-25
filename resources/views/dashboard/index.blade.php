<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 font-sans">
  
  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow p-4 flex justify-between items-center text-white">
    <div class="text-2xl font-bold tracking-wide">🚀 Admin Dashboard</div>
    <div>
      <form action="{{ route('logout') }}" method="POST" class="inline">
        @csrf
        <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg text-sm font-semibold shadow">
          Logout
        </button>
      </form>
    </div>
  </nav>

  <!-- Content -->
  <div class="p-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    
    <!-- Card Karyawan -->
    <a href="{{ route('karyawan.index') }}" 
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition transform hover:-translate-y-1 flex flex-col items-center">
      <div class="text-4xl mb-3">👤</div>
      <span class="font-semibold text-lg">Database Karyawan</span>
      <p class="text-sm text-gray-500 mt-1">Lihat & kelola data karyawan</p>
    </a>

    <!-- Card Absensi -->
    <a href="{{ route('absensi.index') }}"
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition transform hover:-translate-y-1 flex flex-col items-center">
      <div class="text-4xl mb-3">📅</div>
      <span class="font-semibold text-lg">Absensi</span>
      <p class="text-sm text-gray-500 mt-1">Input & pantau kehadiran</p>
    </a>

    <!-- Card Rekap Absensi -->
   <a href="{{ route('absensi.rekap') }}" 
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition transform hover:-translate-y-1 flex flex-col items-center">
      <div class="text-4xl mb-3">📊</div>
      <span class="font-semibold text-lg">Rekap Absensi</span>
      <p class="text-sm text-gray-500 mt-1">Laporan absensi karyawan</p>
    </a>

    <!-- Card Setoran Produksi -->
    <a href="{{ route('setoran.produksi') }}" 
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition transform hover:-translate-y-1 flex flex-col items-center">
      <div class="text-4xl mb-3">📦</div>
      <span class="font-semibold text-lg">Setoran Produksi</span>
      <p class="text-sm text-gray-500 mt-1">Input hasil produksi per modul</p>
    </a>

    <!-- Card Payroll -->
    <a href="{{ route('payroll') }}" 
       class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition transform hover:-translate-y-1 flex flex-col items-center">
      <div class="text-4xl mb-3">💰</div>
      <span class="font-semibold text-lg">Payroll</span>
      <p class="text-sm text-gray-500 mt-1">Kelola & hitung gaji karyawan</p>
    </a>

  </div>

</body>
</html>
