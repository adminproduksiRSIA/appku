<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;

class GoogleSheetService
{
    protected $client;
    protected $service;
    protected $spreadsheetId;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setAuthConfig(storage_path('app/google/credentials.json'));
        $this->client->setScopes([Sheets::SPREADSHEETS]);

        $this->service = new Sheets($this->client);

        // Ganti sesuai Spreadsheet ID Anda
        $this->spreadsheetId = '1w9tjkbJWgQ0HxhajD4pZFpI9Pt9oUqjHM27ULJFXqnE';
    }

    /**
     * Baca range dari spreadsheet
     */
    public function readSheet($range)
    {
        $response = $this->service->spreadsheets_values->get($this->spreadsheetId, $range);
        return $response->getValues();
    }

    /**
     * Cari karyawan berdasarkan ID di sheet DATABASE KARYAWAN
     * hanya ambil yang statusnya "Aktif"
     */
    public function findKaryawanById($id)
    {
        $data = $this->readSheet('DATABASE KARYAWAN!A3:AE');

        if (empty($data)) {
            return null;
        }

        $header = $data[0];
        $rows   = array_slice($data, 1);

        $indexID   = 23; // kolom X = ID
        $indexNama = 24; // kolom Y = Nama
        $indexAE   = 30; // kolom AE = Status

        foreach ($rows as $row) {
            if (
                isset($row[$indexID]) &&
                $row[$indexID] == $id &&
                isset($row[$indexAE]) &&
                strtolower($row[$indexAE]) === 'aktif'
            ) {
                return [
                    'id'   => $row[$indexID],
                    'nama' => $row[$indexNama],
                ];
            }
        }

        return null;
    }
}
