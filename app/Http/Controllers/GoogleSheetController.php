<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetService;

class GoogleSheetController extends Controller
{
    public function index(GoogleSheetService $sheet)
    {
        // Ambil semua data dari kolom A sampai AE (supaya status kebawa)
        $data = $sheet->readSheet('DATABASE KARYAWAN!A3:AE');

        // Kalau kosong
        if (empty($data)) {
            return view('karyawan.index', [
                'header' => [],
                'rows' => []
            ]);
        }

        // Baris pertama jadi header
        $header = $data[0];
        $rows = array_slice($data, 1);

        // 🔎 Ambil index kolom yang kita butuhkan
        $indexX  = 23; // kolom X
        $indexY  = 24; // kolom Y
        $indexZ  = 25; // kolom Z
        $indexAA = 26; // kolom AA
        $indexAB = 27; // kolom AB
        $indexAC = 28; // kolom AC
        $indexAE = 30; // kolom AE (status)

        // Header baru hanya X–AC
        $header = [
            $header[$indexX],
            $header[$indexY],
            $header[$indexZ],
            $header[$indexAA],
            $header[$indexAB],
            $header[$indexAC],
        ];

        // Filter rows: hanya yang statusnya "Aktif"
        $rows = array_filter($rows, function ($row) use ($indexAE) {
            return isset($row[$indexAE]) && strtolower($row[$indexAE]) === 'aktif';
        });

        // Ambil hanya kolom X–AC
        $rows = array_map(function ($row) use ($indexX, $indexY, $indexZ, $indexAA, $indexAB, $indexAC) {
            return [
                $row[$indexX]  ?? '',
                $row[$indexY]  ?? '',
                $row[$indexZ]  ?? '',
                $row[$indexAA] ?? '',
                $row[$indexAB] ?? '',
                $row[$indexAC] ?? '',
            ];
        }, $rows);

        // Kirim ke view
        return view('karyawan.index', compact('header', 'rows'));
    }
}
