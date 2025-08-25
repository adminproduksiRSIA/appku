<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.3.2/css/fixedHeader.dataTables.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js"></script>

    <style>
        /* Pastikan header dan body sejajar */
        table.dataTable {
            table-layout: fixed;
            width: 100% !important;
        }
        table.dataTable th, 
        table.dataTable td {
            white-space: nowrap; 
            padding: 8px 16px; /* konsisten */
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Header -->
    <div class="sticky top-0 z-50 bg-white shadow flex items-center justify-between px-6 py-4">
        <h2 class="text-2xl font-bold text-gray-700 flex items-center gap-2">📊 Data Karyawan</h2>
        <a href="{{ route('dashboard') }}" 
           class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow text-sm font-medium transition">
            ⬅️ Kembali ke Dashboard
        </a>
    </div>

    <!-- Container -->
    <div class="p-6">
        <div class="bg-white shadow-md rounded-xl p-4 overflow-x-auto">
            <table id="karyawan" class="stripe hover row-border order-column w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        @foreach($header as $col)
                            <th class="text-left font-semibold text-gray-600 px-4 py-2">
                                {{ $col }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        <tr class="hover:bg-gray-50">
                            @foreach($header as $i => $col)
                                <td class="px-4 py-2 text-gray-700">
                                    {{ $row[$i] ?? '' }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- DataTable init -->
    <script>
    $(document).ready(function() {
        $('#karyawan').DataTable({
            scrollX: true,
            autoWidth: false,   // ✅ pastikan kolom konsisten
            pageLength: 25,
            fixedHeader: true,
            language: {
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Tidak ada data ditemukan",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Data tidak tersedia",
                search: "🔍 Cari:",
                paginate: {
                    first: "⏮️",
                    last: "⏭️",
                    next: "➡️",
                    previous: "⬅️"
                }
            }
        });
    });
    </script>

</body>
</html>
