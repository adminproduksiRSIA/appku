<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <div class="max-w-5xl mx-auto bg-white shadow-lg rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-4">Rekap Absensi</h1>

        <!-- Tombol kembali -->
        <a href="{{ route('dashboard') }}" 
           class="inline-block mb-4 bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            ⬅ Kembali ke Dashboard
        </a>

        <table class="min-w-full table-auto border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="px-4 py-2 border">No</th>
                    <th class="px-4 py-2 border">ID Karyawan</th>
                    <th class="px-4 py-2 border">Nama</th>
                    <th class="px-4 py-2 border">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekap as $index => $r)
                    <tr class="hover:bg-gray-100">
                        <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 border">{{ $r->id_karyawan }}</td>
                        <td class="px-4 py-2 border">{{ $r->nama }}</td>
                        <td class="px-4 py-2 border">
                            {{ \Carbon\Carbon::parse($r->waktu_masuk ?? $r->created_at)
                                ->timezone('Asia/Jakarta')
                                ->format('d-m-Y H:i') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
