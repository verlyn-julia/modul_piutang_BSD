<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        DB::table('users')->insert([
            [
                'name'       => 'Administrator',
                'username'   => 'admin',
                'password'   => Hash::make('admin123'),
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Kasir Utama',
                'username'   => 'kasir',
                'password'   => Hash::make('kasir123'),
                'role'       => 'kasir',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Konsumen
        $konsumenIds = [];
        $konsumenData = [
            ['nama' => 'PT Maju Jaya', 'no_telp' => '021-5551234', 'alamat' => 'Jl. Raya Bogor No. 45, Jakarta Timur', 'email' => 'majujaya@email.com'],
            ['nama' => 'CV Sentosa', 'no_telp' => '022-3334455', 'alamat' => 'Jl. Sudirman No. 12, Bandung', 'email' => 'sentosa@email.com'],
            ['nama' => 'UD Berkah', 'no_telp' => '031-7778899', 'alamat' => 'Jl. Pemuda No. 88, Surabaya', 'email' => null],
            ['nama' => 'Toko Mulia', 'no_telp' => '0812-3456789', 'alamat' => 'Jl. Pasar Baru No. 3, Depok', 'email' => 'tokomulia@gmail.com'],
            ['nama' => 'Warung Pak Budi', 'no_telp' => '0856-7890123', 'alamat' => 'Jl. Ciawi Rt 02/03, Bogor', 'email' => null],
        ];

        foreach ($konsumenData as $k) {
            $id = DB::table('konsumen')->insertGetId(array_merge($k, [
                'created_at' => now()->subDays(rand(1, 90)),
                'updated_at' => now(),
            ]));
            $konsumenIds[] = $id;
        }

        // Piutang
        $piutangData = [
            ['id_konsumen' => $konsumenIds[0], 'no_faktur' => 'PIU-2026-001', 'total' => 12500000, 'sisa' => 12500000, 'jatuh_tempo' => now()->subDays(18), 'status' => 'belum_bayar'],
            ['id_konsumen' => $konsumenIds[1], 'no_faktur' => 'PIU-2026-002', 'total' => 8200000,  'sisa' => 8200000,  'jatuh_tempo' => now(),            'status' => 'belum_bayar'],
            ['id_konsumen' => $konsumenIds[2], 'no_faktur' => 'PIU-2026-003', 'total' => 5700000,  'sisa' => 5700000,  'jatuh_tempo' => now()->addDays(3), 'status' => 'belum_bayar'],
            ['id_konsumen' => $konsumenIds[3], 'no_faktur' => 'PIU-2026-004', 'total' => 15000000, 'sisa' => 7500000,  'jatuh_tempo' => now()->addDays(10), 'status' => 'sebagian'],
            ['id_konsumen' => $konsumenIds[4], 'no_faktur' => 'PIU-2026-005', 'total' => 3200000,  'sisa' => 0,        'jatuh_tempo' => now()->addDays(5),  'status' => 'lunas'],
            ['id_konsumen' => $konsumenIds[0], 'no_faktur' => 'PIU-2026-006', 'total' => 9800000,  'sisa' => 9800000,  'jatuh_tempo' => now()->addDays(15), 'status' => 'belum_bayar'],
        ];

        $piutangIds = [];
        foreach ($piutangData as $p) {
            $id = DB::table('piutang')->insertGetId([
                'id_konsumen'   => $p['id_konsumen'],
                'no_faktur'     => $p['no_faktur'],
                'total_piutang' => $p['total'],
                'sisa_piutang'  => $p['sisa'],
                'jatuh_tempo'   => $p['jatuh_tempo'],
                'status'        => $p['status'],
                'keterangan'    => null,
                'created_at'    => now()->subDays(rand(1, 30)),
                'updated_at'    => now(),
            ]);
            $piutangIds[] = $id;
        }

        // Pembayaran - untuk piutang sebagian (index 3) dan lunas (index 4)
        DB::table('pembayaran_piutang')->insert([
            [
                'id_piutang'    => $piutangIds[3],
                'jumlah_bayar'  => 7500000,
                'tanggal_bayar' => now()->subDays(5),
                'metode_bayar'  => 'transfer',
                'catatan'       => 'Pembayaran cicilan pertama',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'id_piutang'    => $piutangIds[4],
                'jumlah_bayar'  => 3200000,
                'tanggal_bayar' => now()->subDays(2),
                'metode_bayar'  => 'tunai',
                'catatan'       => 'Pelunasan',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}
