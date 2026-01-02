<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        DB::table('admins')->insert([
            'nama' => 'Administrator',
            'email' => 'admin@suryarental.com',
            'password' => Hash::make('password123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->command->info('✓ Admin created');

        // USERS (Customer accounts)
        DB::table('users')->insert([
            ['name' => 'John Doe', 'email' => 'john@email.com', 'no_hp' => '082111222333', 'password' => Hash::make('password123'), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Jane Smith', 'email' => 'jane@email.com', 'no_hp' => '082111222334', 'password' => Hash::make('password123'), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad@email.com', 'no_hp' => '082111222335', 'password' => Hash::make('password123'), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Budi Santoso', 'email' => 'budi@email.com', 'no_hp' => '081234567890', 'password' => Hash::make('password123'), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Siti Rahmawati', 'email' => 'siti@email.com', 'no_hp' => '081234567891', 'password' => Hash::make('password123'), 'created_at' => now(), 'updated_at' => now()],
        ]);
        $this->command->info('✓ 5 Users created');

        // MOBIL
        DB::table('mobil')->insert([
            ['no_polisi' => 'B 1234 ABC', 'merk_mobil' => 'Toyota Avanza', 'harga_sewa' => 350000, 'created_at' => now(), 'updated_at' => now()],
            ['no_polisi' => 'B 5678 DEF', 'merk_mobil' => 'Honda Jazz', 'harga_sewa' => 400000, 'created_at' => now(), 'updated_at' => now()],
            ['no_polisi' => 'B 9012 GHI', 'merk_mobil' => 'Suzuki Ertiga', 'harga_sewa' => 375000, 'created_at' => now(), 'updated_at' => now()],
            ['no_polisi' => 'B 3456 JKL', 'merk_mobil' => 'Daihatsu Xenia', 'harga_sewa' => 325000, 'created_at' => now(), 'updated_at' => now()],
            ['no_polisi' => 'B 7890 MNO', 'merk_mobil' => 'Toyota Innova', 'harga_sewa' => 500000, 'created_at' => now(), 'updated_at' => now()],
            ['no_polisi' => 'B 2468 PQR', 'merk_mobil' => 'Mitsubishi Pajero', 'harga_sewa' => 750000, 'created_at' => now(), 'updated_at' => now()],
        ]);
        $this->command->info('✓ 6 Mobil created');

        // SEWA
        DB::table('sewa')->insert([
            ['no_kwitansi' => 'KW-0001', 'user_id' => 1, 'tanggal_transaksi' => '2024-12-01', 'keterangan' => 'Penyewaan Mobil', 'status' => 'selesai', 'created_at' => now(), 'updated_at' => now()],
            ['no_kwitansi' => 'KW-0002', 'user_id' => 2, 'tanggal_transaksi' => '2024-12-05', 'keterangan' => 'Penyewaan Mobil', 'status' => 'selesai', 'created_at' => now(), 'updated_at' => now()],
            ['no_kwitansi' => 'KW-0003', 'user_id' => 1, 'tanggal_transaksi' => '2024-12-10', 'keterangan' => 'Penyewaan Mobil', 'status' => 'dikonfirmasi', 'created_at' => now(), 'updated_at' => now()],
            ['no_kwitansi' => 'KW-0004', 'user_id' => 3, 'tanggal_transaksi' => '2024-12-12', 'keterangan' => 'Penyewaan Mobil', 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
        ]);
        $this->command->info('✓ 4 Sewa created');

        // DETAIL PENYEWAAN
        DB::table('detail_penyewaan')->insert([
            ['no_kwitansi' => 'KW-0001', 'no_polisi' => 'B 1234 ABC', 'waktu_sewa' => 3, 'tanggal_pinjam' => '2024-12-01', 'tanggal_kembali' => '2024-12-04', 'jam_sewa' => '08:00', 'jam_kembali' => '08:00', 'jumlah' => 1050000, 'created_at' => now(), 'updated_at' => now()],
            ['no_kwitansi' => 'KW-0002', 'no_polisi' => 'B 5678 DEF', 'waktu_sewa' => 2, 'tanggal_pinjam' => '2024-12-05', 'tanggal_kembali' => '2024-12-07', 'jam_sewa' => '09:00', 'jam_kembali' => '09:00', 'jumlah' => 800000, 'created_at' => now(), 'updated_at' => now()],
            ['no_kwitansi' => 'KW-0003', 'no_polisi' => 'B 7890 MNO', 'waktu_sewa' => 5, 'tanggal_pinjam' => '2024-12-10', 'tanggal_kembali' => '2024-12-15', 'jam_sewa' => '10:00', 'jam_kembali' => '10:00', 'jumlah' => 2500000, 'created_at' => now(), 'updated_at' => now()],
            ['no_kwitansi' => 'KW-0004', 'no_polisi' => 'B 9012 GHI', 'waktu_sewa' => 1, 'tanggal_pinjam' => '2024-12-12', 'tanggal_kembali' => '2024-12-13', 'jam_sewa' => '08:00', 'jam_kembali' => '08:00', 'jumlah' => 375000, 'created_at' => now(), 'updated_at' => now()],
        ]);
        $this->command->info('✓ 4 Detail Penyewaan created');

        $this->command->info('');
        $this->command->info('========================================');
        $this->command->info('  DUMMY DATA SEEDING COMPLETE!');
        $this->command->info('========================================');
        $this->command->info('Admin: admin@suryarental.com / password123');
        $this->command->info('Customer: john@email.com / password123');
    }
}
