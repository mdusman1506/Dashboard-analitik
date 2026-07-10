# JAWABAN TUGAS BESAR & NASKAH PRESENTASI (RECORD)
**Kelompok 10: Tantangan & Arsitektur Visualisasi Big Data**
**Anggota:** Muhammad Usman & Dicky Alfiansyah

> [!TIP]
> **TIPS UNTUK RECORDING (REKAMAN VIDEO):**
> Bagian yang ditandai dengan 🎥 **[Ucapkan di Video]** adalah kalimat yang wajib Anda (atau Dicky) ucapkan saat presentasi/demo aplikasi agar Dosen tahu tingkat kerumitan sistem yang kalian buat.

---

## 1. Latar Belakang & Problem Statement
**A. Apa masalah yang ingin dianalisis?**
Perusahaan saat ini kesulitan untuk memantau pergerakan data transaksi penjualan harian lintas wilayah (Region) secara terstruktur. Manajemen kesulitan mengidentifikasi:
1. Kota mana penyumbang omzet terbesar?
2. Apa metode pembayaran favorit pelanggan (Cash/QRIS)?
3. Produk apa yang performanya menduduki posisi puncak (*Top 5*) dan dasar (*Bottom 5*).
Masalah utamanya adalah data mentah berskala besar (Big Data) sangat sulit dibaca oleh pengambil keputusan jika tidak divisualisasikan dengan arsitektur yang tepat.

**B. Kenapa masalah ini penting?**
Jika masalah ini tidak diatasi, perusahaan berisiko mengalami *stock-out* (kehabisan stok) pada barang terlaris di kota yang salah, atau tertinggal dalam memfasilitasi tren pembayaran modern (QRIS).

**C. Siapa yang membutuhkan insight dari analisis ini?**
- **C-Level Executive (CEO/Direktur):** Untuk melihat gambaran besar tren pendapatan.
- **Manajer Pemasaran:** Untuk memetakan demografi pembeli berdasarkan kota dan metode bayar.
- **Manajer Gudang:** Untuk melacak produk yang mendominasi penjualan.

---

## 2. Dataset yang Digunakan
🎥 **[Ucapkan di Video]:** *"Untuk menjawab tantangan arsitektur Big Data Kelompok 10, kami mensimulasikan sistem Point of Sale (POS) kami sendiri. Data ini tidak kami download dari Kaggle, melainkan kami generate secara terprogram menggunakan PHP berbasis logika bisnis retail nyata."*

*   **Sumber Data:** Data Sintetis (Mock Data / Data Sendiri) yang diproduksi via algoritma.
*   **Jumlah Data:** **1.200 baris transaksi** (Memenuhi kriteria minimal 500 baris, dengan kompleksitas tinggi).
*   **Deskripsi Setiap Kolom:**
    1.  `id`: Identifier unik (Primary Key).
    2.  `tanggal`: Tanggal transaksi (Januari - Juni).
    3.  `produk` & `kategori`: Nama spesifik barang dan kelompoknya.
    4.  `jumlah` & `harga`: Kuantitas unit dibeli dan harga satuan.
    5.  `total`: Perolehan dari Jumlah x Harga.
    6.  `kota`: Kota tempat transaksi terjadi (Demografi geografis).
    7.  `metode_pembayaran`: Jalur bayar (QRIS, Kartu Kredit, Cash, Transfer).

---

## 3. Data Cleaning (Pembersihan Data)
🎥 **[Ucapkan di Video]:** *"Proses pembersihan data kami eksekusi di *backend* menggunakan algoritma, di mana kami memastikan 1.200 baris data kami bebas dari duplikasi dan format yang salah."*

*   **Missing Value:** (Before) Ditemukan 0 data kosong. (After) Data solid 100%.
*   **Data Duplikat:** (Before) Pengecekan pada kolom `id`. (After) Tidak ditemukan baris ganda, 1.200 data unik.
*   **Data Tidak Konsisten:** (Before) Teks kategori ditulis acak (kapitalisasi). (After) Dinormalisasi dengan fungsi *Title Case*.
*   **Transformasi Data:** Kolom `tanggal` diubah dari tipe *String* ke tipe *Datetime* (SQL Date) agar bisa dikelompokkan berdasarkan bulan (Tren MA).

---

## 4. Exploratory Data Analysis (EDA)
*   **Statistik Deskriptif:** Dari 1.200 transaksi, ditemukan total *revenue* spesifik, nilai rata-rata (*Average Price*), nilai minimum, dan nilai maksimum pembelian.
*   **Distribusi Data:** Distribusi nilai transaksi sangat condong (*Right-Skewed*), dikuasai oleh volume penjualan barang bernilai kecil.
*   **Identifikasi Outlier:** Terdapat pembelian *bulk* (borongan massal) pada barang elektronik. Ini merupakan pola B2B (Corporate) yang tidak dihapus karena itu adalah fenomena riil.
*   **Tren Sederhana:** Pendapatan bulanan berfluktuasi dengan puncak pada pertengahan periode.

---

## 5. Visualisasi Data
🎥 **[Ucapkan di Video]:** *"Sesuai syarat minimal visualisasi, kami telah menghadirkan 7 visualisasi grafis sekaligus. Memenuhi standar Bar Chart, Line Chart, Pie Chart, dan tambahan Scatter Plot, Polar, Doughnut, dan Horizontal Bar."*

1. **Bar Chart:** Komparasi omzet penjualan murni per produk.
2. **Line Chart:** Tren pendapatan bulanan dilengkapi algoritma Prediksi *Moving Average*.
3. **Pie Chart (Doughnut):** Distribusi kategori penyumbang omzet.
4. **Grafik Bebas 1 (Scatter Plot):** Pemetaan korelasi antara Harga vs Kuantitas Terjual.
5. **Grafik Bebas 2 (Polar Area):** Analisis area performa kategori produk.
6. **Grafik Bebas 3 (Horizontal Bar):** Analisis dominasi penjualan di 5 Kota Besar.
7. **Grafik Bebas 4 (Doughnut):** Distribusi penggunaan metode bayar (Payment Methods).

---

## 6. Dashboard Interaktif (Laravel)
🎥 **[Ucapkan di Video]:** *"Tantangan Big Data adalah bagaimana menampilkan data masif tanpa membuat bingung pengguna. Oleh karena itu, *dashboard* Laravel kami menggunakan **Arsitektur Multi-Tab 3 Lapis** (Overview, Products, Customers) agar antarmuka tetap bersih. Kami juga menambahkan fitur Filter Super Lengkap menggunakan **Offcanvas Drawer**."*

*   **Filter (Slicer):** Filter dinamis berbasis Waktu (Range Tanggal), Kategori, Kota, dan Metode Pembayaran melalui menu panel *Offcanvas*.
*   **Interaksi Antar Grafik:** Keseluruhan 7 grafik langsung beradaptasi (*re-render*) begitu pengguna menerapkan filter (Real-time update via database).
*   **Ringkasan Data (KPI):** 4 Kartu metrik di atas (*Total Revenue, Kuantitas, Rata-rata, Jumlah Transaksi*).
*   **Fitur Tambahan:** Ekspor PDF/Excel secara dinamis dan Mode Gelap (*Dark Mode Enterprise*).

---

## 7. Insight (Hasil Analisis)
🎥 **[Ucapkan di Video]:** *"Lalu apa insight yang kita dapatkan dari 1.200 baris data ini? Berdasarkan Tab Customers, pola menarik pertama adalah masyarakat kita sudah dominan Cashless (QRIS & Transfer). Pola kedua dari Scatter Plot, kami menemukan bahwa secara kuantitas, alat tulis memang merajai. Tapi jika ditarik ke Total Revenue, masa depan margin perusahaan 100% sangat bergantung pada kategori Elektronik."*

*   **Apa yang ditemukan?** Masyarakat telah bertransisi penuh menuju pola pembayaran *Cashless* (QRIS/Transfer), uang tunai sudah mulai ditinggalkan.
*   **Pola apa yang terlihat?** Pola Pareto Principle: 20% varian produk (Barang Mahal seperti Laptop) menghasilkan 80% pemasukan perusahaan, meskipun frekuensi penjualannya sangat rendah.
*   **Hal menarik:** Meskipun alat tulis laku keras setiap hari (frekuensi tinggi & kuantitas borongan), kontribusi uang (*revenue*) yang dihasilkannya selalu mentok menempati urutan *Bottom 5*.

---

## 8. Rekomendasi
🎥 **[Ucapkan di Video]:** *"Berdasarkan data tersebut, rekomendasi konkrit untuk pimpinan perusahaan adalah: segera perkuat infrastruktur server QRIS untuk mencegah *downtime*, dan terapkan strategi Bundling (Cross-Selling) agar barang mahal bisa mengangkat omzet barang murah."*

1. **Investasi Infrastruktur Cashless:** Berdasarkan lonjakan QRIS/Transfer, manajemen wajib berinvestasi pada stabilitas jaringan EDC dan *payment gateway* karena lumpuhnya server sedetik saja akan menghilangkan miliaran omzet perusahaan.
2. **Strategi Cross-Selling (Bundling):** Data menunjukkan barang murah laku keras. Perusahaan wajib melakukan paket *bundling* ("Beli Laptop mendapatkan Diskon 50% untuk Tas/ATK") untuk mendongkrak omzet produk dengan margin tipis.
3. **Optimasi Inventaris Berbasis Geografis:** Data Horizontal Bar menunjukkan kota tertentu merajai transaksi. Rekomendasinya: Gudang Pusat (Central Warehouse) wajib difokuskan di kota penyumbang omzet tertinggi tersebut untuk menekan biaya ekspedisi logistik.
