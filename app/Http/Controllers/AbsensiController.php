<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Carbon\Carbon;
use App\Services\GoogleSheetService;
use Illuminate\Database\QueryException;

class AbsensiController extends Controller
{
    // Halaman utama absensi (scan)
    public function index()
    {
        return view('absensi.index'); // resources/views/absensi/index.blade.php
    }

    // Proses scan barcode / ID karyawan
    public function scan(Request $request, GoogleSheetService $sheet)
    {
        $id = $request->id_karyawan;

        if (!$id) {
            return response()->json(['status' => 'error', 'message' => 'ID tidak boleh kosong']);
        }

        // 🔎 Validasi ID ke Google Sheet
        $karyawan = $sheet->findKaryawanById($id);
        if (!$karyawan) {
            return response()->json(['status' => 'error', 'message' => 'ID tidak ditemukan atau tidak aktif']);
        }

        try {
            // Simpan absensi baru (biarkan DB yang handle duplikat)
            $absen = Absensi::create([
                'id_karyawan' => $karyawan['id'],
                'nama'        => $karyawan['nama'],
                'tanggal'     => now()->toDateString(),
                'waktu_masuk' => now(),
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Absen berhasil',
                'data'    => $absen
            ]);
        } catch (QueryException $e) {
            // Jika gagal karena unique constraint
            if ($e->getCode() == 23000) { // MySQL duplicate entry
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Sudah absen hari ini'
                ]);
            }

            throw $e; // Error lain tetap dilempar
        }
    }

    // Rekap absensi (admin)
    public function rekap()
    {
        $rekap = Absensi::orderBy('waktu_masuk', 'desc')->get();
        return view('rekap', compact('rekap')); // resources/views/rekap.blade.php
    }

    // Form absensi manual karyawan
    public function form()
    {
        return view('absensi.form');
    }

    // Simpan absensi manual
    public function store(Request $request, GoogleSheetService $sheet)
    {
        $id = $request->id_karyawan;

        if (!$id) {
            return response()->json(['status' => 'error', 'message' => 'ID tidak boleh kosong']);
        }

        // 🔎 Validasi ID ke Google Sheet
        $karyawan = $sheet->findKaryawanById($id);
        if (!$karyawan) {
            return response()->json(['status' => 'error', 'message' => 'ID tidak ditemukan atau tidak aktif']);
        }

        try {
            $absen = Absensi::create([
                'id_karyawan' => $karyawan['id'],
                'nama'        => $karyawan['nama'],
                'tanggal'     => now()->toDateString(),
                'waktu_masuk' => now(),
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Absensi berhasil disimpan',
                'data'    => $absen
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() == 23000) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Sudah absen hari ini'
                ]);
            }

            throw $e;
        }
    }
}
