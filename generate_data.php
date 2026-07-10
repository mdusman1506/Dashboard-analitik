<?php
$csvPath = 'd:/xampp/htdocs/dashboard-analitik/public/Data_Penjualan_Cleaned.csv';
$csvFile = fopen($csvPath, 'w');

// Write Headers
fputcsv($csvFile, ['id', 'tanggal', 'produk', 'kategori', 'jumlah', 'harga', 'total', 'kota', 'metode_pembayaran']);

$products = [
    'Buku' => ['kategori' => 'Edukasi', 'harga' => 75000],
    'Tas' => ['kategori' => 'Aksesoris', 'harga' => 200000],
    'Pulpen' => ['kategori' => 'Atk', 'harga' => 5000],
    'Mouse' => ['kategori' => 'Elektronik', 'harga' => 100000],
    'Keyboard' => ['kategori' => 'Elektronik', 'harga' => 250000],
    'Headset' => ['kategori' => 'Elektronik', 'harga' => 300000],
    'Laptop' => ['kategori' => 'Elektronik', 'harga' => 8000000],
    'Lainnya' => ['kategori' => 'Lainnya', 'harga' => 100000]
];

$productKeys = array_keys($products);
$list_kategori = ['Elektronik', 'Pakaian', 'ATK', 'Aksesoris'];
$list_kota = ['Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Makassar'];
$list_pembayaran = ['QRIS', 'Transfer Bank', 'Kartu Kredit', 'Cash'];

// Generate 1200 rows!
for ($i = 1; $i <= 1200; $i++) {
    $randomProductKey = $productKeys[array_rand($productKeys)];
    $produk = ['nama' => $randomProductKey, 'harga' => $products[$randomProductKey]['harga']];
    $kategori = $list_kategori[array_rand($list_kategori)];
    $kota = $list_kota[array_rand($list_kota)];
    
    // Bias towards QRIS
    $pay_rand = rand(1, 10);
    if ($pay_rand <= 5) $pembayaran = 'QRIS';
    elseif ($pay_rand <= 7) $pembayaran = 'Transfer Bank';
    elseif ($pay_rand <= 9) $pembayaran = 'Cash';
    else $pembayaran = 'Kartu Kredit';

    $jumlah = rand(1, 15);
    $total = $jumlah * $produk['harga'];
    $tanggal = date('Y-m-d', strtotime('2024-01-01 +' . rand(0, 180) . ' days'));

    fputcsv($csvFile, [$i, $tanggal, $produk['nama'], $kategori, $jumlah, $produk['harga'], $total, $kota, $pembayaran]);
}

fclose($csvFile);
echo "Generated 1200 rows with massive data structure.";
?>
