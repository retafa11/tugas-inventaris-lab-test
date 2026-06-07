<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $budi = User::query()->updateOrCreate(
            ['email' => 'budi@lab.test'],
            ['name' => 'Budi Santoso', 'password' => 'password123']
        );

        $siti = User::query()->updateOrCreate(
            ['email' => 'siti@lab.test'],
            ['name' => 'Siti Aminah', 'password' => 'password123']
        );

        $items = [
            [$budi->id, 'Laptop Praktik RPL', 'RPL-LTP-001', 'Komputer', 10, 'Baik', 'Lab RPL 1', '2026-06-01'],
            [$budi->id, 'Router Mikrotik', 'RPL-RT-002', 'Jaringan', 4, 'Perlu Perbaikan', 'Lemari Jaringan', '2026-06-02'],
            [$budi->id, 'Kabel LAN 5 Meter', 'RPL-KBL-003', 'Jaringan', 25, 'Baik', 'Gudang Lab', '2026-06-03'],
            [$siti->id, 'Proyektor Epson', 'RPL-PRY-001', 'Multimedia', 2, 'Baik', 'Lab RPL 2', '2026-06-01'],
            [$siti->id, 'Switch 24 Port', 'RPL-SW-002', 'Jaringan', 3, 'Rusak', 'Rak Server Mini', '2026-06-04'],
        ];

        foreach ($items as [$userId, $nama, $kode, $kategori, $jumlah, $kondisi, $lokasi, $tanggal]) {
            Barang::query()->updateOrCreate(
                ['kode_barang' => $kode],
                [
                    'user_id' => $userId,
                    'nama_barang' => $nama,
                    'kategori' => $kategori,
                    'jumlah' => $jumlah,
                    'kondisi' => $kondisi,
                    'lokasi' => $lokasi,
                    'tanggal_input' => $tanggal,
                ]
            );
        }
    }
}
