<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Absensi Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-6 rounded-lg shadow-md w-96 relative">
    
    <!-- Tombol kembali ke dashboard -->
    <a href="{{ route('dashboard') }}" 
       class="absolute top-3 right-3 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 text-sm rounded">
       ⬅ Dashboard
    </a>

    <h2 class="text-xl font-bold mb-4">📌 Scan Absensi</h2>

    <form id="formAbsensi">
        <input type="text" id="id_karyawan" name="id_karyawan" 
               placeholder="Scan ID Barcode..." 
               class="w-full border p-2 rounded mb-3" autofocus>
        <input type="hidden" id="nama" name="nama">
    </form>

    <div id="result" class="text-sm mt-2"></div>
</div>

<script>
$(document).ready(function(){
    $('#id_karyawan').on('keypress', function(e){
        if(e.which == 13){ // Enter ditekan setelah scan
            e.preventDefault();
            let id = $('#id_karyawan').val();

            // ambil nama dari tabel (API / JS)
            let row = $('#karyawan tbody tr').filter(function(){
                return $(this).find('td:first').text() == id;
            });

            let nama = row.find('td:eq(1)').text();
            $('#nama').val(nama);

            $.ajax({
                url: "{{ route('absensi.store') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id_karyawan: id,
                    nama: nama
                },
                success: function(res){
                    if(res.status == 'success'){
                        $('#result').html('<p class="text-green-600">'+res.message+'</p>');
                    } else {
                        $('#result').html('<p class="text-red-600">'+res.message+'</p>');
                    }
                    $('#id_karyawan').val('').focus();
                }
            });
        }
    });
});
</script>

</body>
</html>
