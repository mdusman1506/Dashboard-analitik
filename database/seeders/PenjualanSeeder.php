<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penjualan;

class PenjualanSeeder extends Seeder
{
    public function run()
    {
        // Membaca file CSV yang ada di folder public
        $csvFile = fopen(public_path("Data_Penjualan_Cleaned.csv"), "r");

        $firstline = true;

        // Melakukan looping untuk membaca 300 data baris per baris
        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {
            if (!$firstline) {
                // Memasukkan data ke tabel MySQL
                Penjualan::create([
                    'tanggal'           => $data[1],
                    'produk'            => $data[2],
                    'kategori'          => $data[3],
                    'jumlah'            => $data[4],
                    'harga'             => $data[5],
                    'total'             => $data[6],
                    'kota'              => $data[7],
                    'metode_pembayaran' => $data[8]
                ]);
            }
            $firstline = false;
        }

        fclose($csvFile);
    }
}
