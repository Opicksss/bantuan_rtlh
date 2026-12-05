<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlternatifSeeder extends Seeder
{
    public function run(): void
    {
        // 30 warga usulan RTLH Desa Gedungan (Skripsi Tabel 3.1).
        // NIK, alamat, dan nomor HP adalah DATA CONTOH, ganti dengan data asli bila ada.
        $nama = [
            'A1'  => 'Suhaini',
            'A2'  => 'Suratun',
            'A3'  => 'Suyono',
            'A4'  => 'Rukmaniyah',
            'A5'  => 'Santoso',
            'A6'  => 'Miatun',
            'A7'  => 'Samsuri',
            'A8'  => 'Hariani',
            'A9'  => 'Rukaiyah',
            'A10' => 'Slamet',
            'A11' => 'Mastuki',
            'A12' => 'Ersyat',
            'A13' => 'Windayani',
            'A14' => 'Siti Amna',
            'A15' => 'Mattahi',
            'A16' => 'Juha',
            'A17' => 'Amir Hasan',
            'A18' => 'Fathorrahman',
            'A19' => 'Samsyuri',
            'A20' => 'Ahmad Hadi',
            'A21' => 'Musarrap',
            'A22' => 'Suwarni',
            'A23' => 'Sa’ih',
            'A24' => 'Hariri',
            'A25' => 'Siddiq',
            'A26' => 'Haryono',
            'A27' => 'Kusmiyati',
            'A28' => 'Elvi Suqaesih',
            'A29' => 'Sunarmi',
            'A30' => 'Subiya',
        ];

        $dusun = ['Barat', 'Timur', 'Selatan', 'Utara', 'Tengah'];

        $i = 0;
        foreach ($nama as $kode => $name) {
            $i++;

            $item = [
                'kode'   => $kode,
                'NIK'    => '99999999999900' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'name'   => $name,
                'alamat' => 'Dusun ' . $dusun[($i - 1) % count($dusun)] . ', Desa Contoh, Sumenep',
                'nomor'  => '0812345678' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'status' => 'Pending',
            ];

            DB::table('alternatifs')->updateOrInsert(
                ['kode' => $kode],
                array_merge($item, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}