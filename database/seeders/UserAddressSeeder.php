<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserAddressSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        // Daftar alamat utama untuk masing-masing customer (dengan nomor telepon)
        $addr = function ($email, $recipient, $address, $city, $province, $postal, $phone) use ($now) {
            $uid = DB::table('users')->where('email', $email)->value('id');
            if ($uid) {
                DB::table('user_addresses')->updateOrInsert(
                    ['user_id' => $uid, 'is_primary' => true],
                    [
                        'recipient_name' => $recipient,
                        'full_address' => $address,
                        'city' => $city,
                        'province' => $province,
                        'postal_code' => $postal,
                        'phone' => $phone,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }
        };

        $addr('customer@cv-sinalsal.test', 'Customer Demo', 'Jl. Contoh No. 123, Kec. Demo', 'Bandung', 'Jawa Barat', '40100', '0812-3456-7890');
        $addr('budi.santoso@example.com', 'Budi Santoso', 'Jl. Melati No. 45', 'Jakarta Selatan', 'DKI Jakarta', '12190', '0812-1111-2222');
        $addr('siti.rahma@example.com', 'Siti Rahma', 'Gg. Mawar No. 10', 'Surabaya', 'Jawa Timur', '60234', '0813-3333-4444');
        $addr('andi.wijaya@example.com', 'Andi Wijaya', 'Jl. Pahlawan No. 7', 'Semarang', 'Jawa Tengah', '50135', '0852-5555-6666');
        $addr('dewi.lestari@example.com', 'Dewi Lestari', 'Perum Griya Indah Blok B2', 'Bandung', 'Jawa Barat', '40289', '0812-7777-8888');
        $addr('rudi.hartono@example.com', 'Rudi Hartono', 'Jl. Diponegoro No. 22', 'Yogyakarta', 'DI Yogyakarta', '55222', '0812-9999-0001');
        $addr('ani.pratiwi@example.com', 'Ani Pratiwi', 'Komplek Anggrek Lestari Blok C3', 'Bekasi', 'Jawa Barat', '17114', '0813-0002-0003');
        $addr('fajar.maulana@example.com', 'Fajar Maulana', 'Jl. Ahmad Yani No. 18', 'Makassar', 'Sulawesi Selatan', '90134', '0853-0004-0005');
        $addr('lina.kurnia@example.com', 'Lina Kurnia', 'Jl. Kenanga No. 9', 'Bogor', 'Jawa Barat', '16114', '0812-0006-0007');
        $addr('agus.saputra@example.com', 'Agus Saputra', 'Perum Permata Hijau 2 Blok D1', 'Depok', 'Jawa Barat', '16423', '0812-0008-0009');
        $addr('rina.marlina@example.com', 'Rina Marlina', 'Jl. Raden Saleh No. 3', 'Tangsel', 'Banten', '15310', '0812-0010-0011');
        $addr('yoga.prabowo@example.com', 'Yoga Prabowo', 'Jl. Jendral Sudirman No. 88', 'Palembang', 'Sumatera Selatan', '30121', '0812-0012-0013');
        $addr('nia.kartika@example.com', 'Nia Kartika', 'Jl. Perintis Kemerdekaan No. 5', 'Padang', 'Sumatera Barat', '25115', '0851-0014-0015');
        $addr('hendra.gunawan@example.com', 'Hendra Gunawan', 'Perum Bumi Asri Blok A7', 'Malang', 'Jawa Timur', '65141', '0812-0016-0017');
        $addr('mega.sari@example.com', 'Mega Sari', 'Jl. Imam Bonjol No. 12', 'Denpasar', 'Bali', '80233', '0812-0018-0019');
        $addr('dodi.firmansyah@example.com', 'Dodi Firmansyah', 'Jl. Sisingamangaraja No. 14', 'Medan', 'Sumatera Utara', '20152', '0812-0020-0021');
        $addr('putri.ananda@example.com', 'Putri Ananda', 'Jl. Gajah Mada No. 16', 'Pontianak', 'Kalimantan Barat', '78113', '0812-0022-0023');
        $addr('rizky.ramadhan@example.com', 'Rizky Ramadhan', 'Jl. Ahmad Yani No. 17', 'Banjarmasin', 'Kalimantan Selatan', '70124', '0812-0024-0025');
        $addr('silvia.wulandari@example.com', 'Silvia Wulandari', 'Komplek Puri Indah Blok F9', 'Pekanbaru', 'Riau', '28121', '0812-0026-0027');
        $addr('bayu.setiawan@example.com', 'Bayu Setiawan', 'Jl. Kartini No. 20', 'Balikpapan', 'Kalimantan Timur', '76124', '0812-0028-0029');
    }
}
