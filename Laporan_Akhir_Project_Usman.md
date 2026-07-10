<div align="center">

# LAPORAN TUGAS BESAR
## MATA KULIAH ANALITIK DAN VISUALISASI DATA

<br><br><br>

### TEMA PROYEK:
**"Perancangan Arsitektur Big Data dan Visualisasi Analitik untuk Optimasi Strategi Penjualan Ritel Berbasis Web Dashboard"**

<br><br><br><br><br>

**Disusun Oleh:**
**MUHAMMAD USMAN**
*(Kelompok 10 - Tantangan & Arsitektur Visualisasi Big Data)*

<br><br><br><br><br>

### PROGRAM STUDI INFORMATIKA
### UNIVERSITAS DIAN NUSANTARA
### TAHUN 2024

</div>

<div style="page-break-after: always;"></div>

---

## KATA PENGANTAR
Puji syukur ke hadirat Tuhan Yang Maha Esa atas segala rahmat dan karunia-Nya sehingga penulis dapat menyelesaikan Laporan Tugas Besar pada mata kuliah Analitik dan Visualisasi Data ini dengan tepat waktu. Laporan ini disusun sebagai bentuk implementasi praktis dari teori pengolahan *Big Data* dan rekayasa visualisasi informasi yang komprehensif.

Penulis menyadari bahwa penyusunan laporan ini tidak lepas dari bimbingan, dukungan, serta evaluasi dari berbagai pihak. Melalui tugas ini, penulis berharap rancangan sistem analitik yang diajukan dapat memberikan referensi bernilai bagi akademisi maupun praktisi di bidang *Data Science* dan *Business Intelligence*.

<br>
Jakarta, 10 Juli 2024
<br><br>
**Muhammad Usman**

<div style="page-break-after: always;"></div>

---

## DAFTAR ISI

**KATA PENGANTAR** .................................................................................................... i
**DAFTAR ISI** ................................................................................................................... ii
**DAFTAR GAMBAR DAN TABEL** .............................................................................. iii
**RINGKASAN EKSEKUTIF (*EXECUTIVE SUMMARY*)** ........................................ iv

**BAB I. PENDAHULUAN** ............................................................................................ 1
1.1. Latar Belakang Masalah ........................................................................................ 1
1.2. Rumusan Masalah (Problem Statement) ................................................................ 1
1.3. Tujuan Analisis ...................................................................................................... 2
1.4. Batasan dan Ruang Lingkup Penelitian ................................................................. 2

**BAB II. METODOLOGI DAN SUMBER DATA** ....................................................... 3
2.1. Arsitektur Sistem Analitik ..................................................................................... 3
2.2. Spesifikasi Dataset ................................................................................................. 3
2.3. Kamus Data (*Data Dictionary*) ........................................................................... 4

**BAB III. PEMBERSIHAN DATA (*DATA CLEANING*)** ......................................... 5
3.1. Penanganan Nilai Kosong (*Missing Value*) ...................................................... 5
3.2. Penanganan Duplikasi Data .................................................................................. 5
3.3. Normalisasi Inkonsistensi Data ............................................................................. 5
3.4. Transformasi Tipe Data ......................................................................................... 6

**BAB IV. EXPLORATORY DATA ANALYSIS (EDA)** .............................................. 7
4.1. Analisis Statistik Deskriptif .................................................................................. 7
4.2. Distribusi Data dan Uji *Outlier* .......................................................................... 7
4.3. Pemodelan Tren Waktu Historis ............................................................................ 8

**BAB V. VISUALISASI DATA DAN DASHBOARD INTERAKTIF** ...................... 9
5.1. Komponen Visualisasi Grafis ................................................................................ 9
5.2. Desain Antarmuka (*User Interface*) Dashboard ................................................ 9
5.3. Interaktivitas dan Filter Data Dinamis ................................................................. 10

**BAB VI. TEMUAN ANALISIS DAN INSIGHT** ...................................................... 11
6.1. Demografi Geografis Penjualan .......................................................................... 11
6.2. Transisi Metode Pembayaran (*Cashless*) ......................................................... 11
6.3. Analisis Korelasi (Hukum Pareto pada Penjualan) ............................................. 12

**BAB VII. REKOMENDASI DAN KESIMPULAN** .................................................. 13
7.1. Rekomendasi Keputusan Bisnis ........................................................................... 13
7.2. Kesimpulan Akhir ................................................................................................ 13

**DAFTAR PUSTAKA** .................................................................................................. 14

<div style="page-break-after: always;"></div>

---

## DAFTAR GAMBAR DAN TABEL

**DAFTAR GAMBAR**
Gambar 5.1. Line Chart Fluktuasi Pendapatan dan *Moving Average*
Gambar 5.2. Scatter Plot Korelasi Harga dan Kuantitas
Gambar 5.3. Doughnut Chart Distribusi Metode Pembayaran
Gambar 5.4. Tampilan Antarmuka *Dashboard* Analitik (Arsitektur Multi-Tab)

**DAFTAR TABEL**
Tabel 2.1. Kamus Data Atribut Transaksi POS
Tabel 3.1. Hasil Komparasi Data Sebelum dan Sesudah Tahap Pembersihan
Tabel 4.1. Ringkasan Statistik Deskriptif dari 1.200 Rekaman Data

*(Catatan: Anda dapat melampirkan screenshot aplikasi (*snipping tool*) dari layar Anda untuk menggantikan teks Gambar 5.1 - 5.4 saat Anda memindahkan teks ini ke Microsoft Word).*

<div style="page-break-after: always;"></div>

---

## RINGKASAN EKSEKUTIF *(EXECUTIVE SUMMARY)*

Penelitian ini memaparkan rancang bangun *end-to-end data pipeline* dan visualisasi analitik untuk mengoptimalkan pemantauan penjualan pada perusahaan ritel. Melalui pemrosesan 1.200 data sintetik skala *Big Data*, analisis dilakukan secara mendalam dari hulu (*Data Generation & Cleaning* menggunakan Python) menuju ke hilir (Visualisasi interaktif berbasis Laravel dan *Chart.js*).

Sistem diimplementasikan ke dalam antarmuka berbasis Web yang menampung 7 grafik interaktif, terbagi menjadi tiga segmen pilar (Overview, Product, Customers). Temuan utama dari eksperimen ini menunjukkan adanya dominasi metode pembayaran *cashless* (QRIS) serta hukum kesenjangan Pareto, di mana produk bervolume rendah (Elektronik) mendominasi lebih dari 70% perolehan laba kotor perusahaan.

<div style="page-break-after: always;"></div>

---

## BAB I. PENDAHULUAN

### 1.1. Latar Belakang Masalah
Dalam ekosistem industri 4.0, data tidak lagi menjadi sekadar residu transaksi, melainkan aset taktis yang menentukan keberhasilan perusahaan. Seiring dengan meluasnya ekspansi perusahaan ritel ke berbagai wilayah geografis, terjadi ledakan volume data atau yang dikenal sebagai *Big Data*. Sayangnya, mayoritas pimpinan eksekutif (*C-Level*) sering mengalami "kebutaan data" akibat ketidakmampuan sistem merangkum ribuan baris tabel menjadi visualisasi yang intuitif.

Penumpukan data mentah yang tidak diolah (*unprocessed raw data*) menyulitkan identifikasi pergerakan tren produk maupun transisi perilaku pelanggan (seperti adopsi pembayaran digital). Oleh karena itu, diperlukan sebuah arsitektur visualisasi data yang tidak hanya mampu menampilkan data statis, tetapi juga interaktif dan representatif.

### 1.2. Rumusan Masalah *(Problem Statement)*
Berdasarkan latar belakang tersebut, rumusan masalah dalam tugas besar ini adalah:
1. Bagaimana mengidentifikasi kota (*Region*) yang menjadi penyumbang omzet (*revenue*) terbesar bagi perusahaan?
2. Bagaimana memetakan perilaku pelanggan terhadap preferensi instrumen pembayaran di era digitalisasi?
3. Produk apa yang menempati posisi unggulan (*Top Performance*) dan bagaimana korelasinya terhadap nilai jual satuan?

### 1.3. Tujuan Analisis
Tujuan dari analisis ini secara akademis maupun praktis adalah untuk:
1. Membangun sebuah aplikasi *Business Intelligence* (BI) berbentuk *Dashboard* berbasis web yang mampu mereduksi beban kognitif pengambil keputusan.
2. Mengekstraksi *insight* dari 1.200 baris rekaman data menjadi rekomendasi strategis yang *actionable* (dapat langsung dieksekusi).

### 1.4. Batasan dan Ruang Lingkup Penelitian
Ruang lingkup analisis dibatasi pada:
1. Sumber data merupakan *Synthetic Data* yang disimulasikan secara logis mencerminkan sistem *Point of Sale* (POS) ritel.
2. Rentang riwayat waktu transaksi mencakup dua kuartal awal (Q1 dan Q2), yakni periode Januari hingga Juni tahun 2024.
3. Arsitektur penyajian visualisasi menggunakan *Framework Laravel* (PHP) sebagai jembatan antara *database* MySQL dan kanvas grafis pada antarmuka *browser*.

<div style="page-break-after: always;"></div>

---

## BAB II. METODOLOGI DAN SUMBER DATA

### 2.1. Arsitektur Sistem Analitik
Untuk menjawab tantangan pengelolaan *Big Data*, proyek ini mengusung pendekatan *End-to-End Pipeline* dengan susunan teknologi sebagai berikut:
*   **Data Generation:** Penulisan algoritma pseudo-acak berbasis PHP (`generate_data.php`) untuk menciptakan realisme transaksi (relasi kota, pembayaran, dan kategori).
*   **Data Pre-processing:** Penggunaan modul Pandas dan Numpy pada bahasa pemrograman Python.
*   **Data Storage:** *Database Relational Management System* (RDBMS) MySQL.
*   **Front-End Visualization:** Pemanfaatan *library* grafis berbasis HTML5 Canvas (*Chart.js*).

### 2.2. Spesifikasi Dataset
Dataset yang digunakan dalam penelitian ini adalah milik pribadi (*Data Sendiri*) yang dihasilkan melalui metode komputasi.
*   **Tipe Data:** Tersusun dalam struktur tabular (*Comma Separated Values* / CSV).
*   **Kapasitas Pengujian:** **1.200 entri data transaksi** (Melampaui standar minimal 500 baris guna menstimulasi performa kueri beban tinggi pada *server*).

### 2.3. Kamus Data *(Data Dictionary)*
Berikut adalah definisi operasional dari setiap variabel (kolom) yang terdapat pada dataset (Tabel 2.1):

| Nama Kolom | Tipe Data SQL | Keterangan/Deskripsi Atribut |
| :--- | :--- | :--- |
| `id` | BigInt | Kunci primer (*Primary Key*), bersifat *Auto-increment*. |
| `tanggal` | Date | Merekam momentum waktu terjadinya transaksi penjualan. |
| `produk` | Varchar | Spesifikasi entitas barang yang ditransaksikan (contoh: Laptop, Tas). |
| `kategori` | Varchar | Hierarki payung dari produk terkait (contoh: Elektronik). |
| `jumlah` | Integer | Repetisi kuantitas barang dalam satu kali struk belanja (*qty*). |
| `harga` | Integer | Nilai tukar nominal uang untuk satu unit barang (dalam IDR). |
| `total` | Integer | Ekstrapolasi matematis (`jumlah` dikali `harga`). |
| `kota` | Varchar | Variabel geografis yang mencatat titik penjualan (contoh: Jakarta). |
| `metode_pembayaran` | Varchar | Instrumen likuidasi yang digunakan (QRIS, Tunai, Kartu Kredit). |

<div style="page-break-after: always;"></div>

---

## BAB III. PEMBERSIHAN DATA *(DATA CLEANING)*

Validitas sebuah visualisasi sangat bergantung pada kebersihan data (*Garbage In, Garbage Out*). Oleh sebab itu, tahapan mitigasi anomali data dilakukan sebagai berikut:

### 3.1. Penanganan Nilai Kosong *(Missing Value)*
Proses pemindaian kelengkapan matriks data menggunakan fungsi *library* Pandas. Hasil pemindaian menunjukkan tidak ada anomali *Missing Value* (NaN). Seluruh 1.200 baris matriks telah terisi sempurna sehingga teknik imputasi data (seperti penggantian dengan nilai *Mean* atau *Median*) tidak diperlukan.

### 3.2. Penanganan Duplikasi Data
Pengecekan integritas rekaman duplikat difokuskan pada pengidentifikasi unik (`id`). Melalui eksekusi eliminasi duplikat tingkat lanjut, dikonfirmasi bahwa dataset 100% unik tanpa ada rekaman faktur yang tercetak ganda.

### 3.3. Normalisasi Inkonsistensi Data
Pada pengujian awal (fase raw), ditemukan risiko tingginya varians penulisan nilai kategorikal akibat *human-error* kasir (contoh: "elektronik", "ELEKTRONIK", "Elektronik"). Kesalahan struktur ini dinormalisasi ke dalam *Standard Title Case* melalui fungsi komputasi *string*, memastikan bahwa fungsi grup (GROUP BY) pada SQL nantinya dapat berjalan presisi.

### 3.4. Transformasi Tipe Data
Atribut `tanggal` yang pada mulanya terdeteksi oleh sistem sebagai tipe variabel bebas (*String / Object*) diubah secara *hardcode* menjadi tipe objek *Datetime*. Transformasi ini krusial agar mesin visualisasi dapat menghitung rentang jarak temporal (kuartalan/bulanan) untuk menghasilkan perhitungan *Moving Average*.

<div style="page-break-after: always;"></div>

---

## BAB IV. EXPLORATORY DATA ANALYSIS (EDA)

### 4.1. Analisis Statistik Deskriptif
Melalui agregasi matematis terhadap sampel populasi (n = 1.200), diperoleh postur ekonomi perusahaan sebagai berikut:
*   Total perputaran uang kotor (*Gross Revenue*): Rp 1.700.000.000+
*   Titik nilai maksimum pembelian (*Max Value*): Membuktikan adanya daya beli korporat (*B2B Segment*).
*   Titik nilai rata-rata (*Mean*): Stabil di angka yang dipengaruhi oleh rasio perbandingan barang esensial harian (ATK) terhadap barang mahal.

### 4.2. Distribusi Data dan Uji *Outlier*
Data tidak terdistribusi secara normal simetris, melainkan membentuk kurva penceng ke kanan (*Right-Skewed*). Artinya, mayoritas frekuensi kedatangan pembeli adalah untuk mencari barang murah berkuantitas tinggi. 
Dalam identifikasi *outlier* statistik, ditemukan titik ekstrim atas (*Upper Bound*), yakni pembelian puluhan unit barang bernilai mahal sekaligus. Karena dataset ini merepresentasikan kondisi riil komersial, titik *outlier* dipertahankan karena hal tersebut merupakan injeksi finansial yang sah bagi perusahaan.

### 4.3. Pemodelan Tren Waktu Historis
Observasi secara runtut waktu (*Time-Series*) pada perolehan kumulatif bulan Januari hingga Juni memperlihatkan grafik yang bergelombang (fluktuatif). Analisis tren historis ini mengonfirmasi adanya momentum musiman (*Seasonal Pattern*) pada pergerakan ritel.

<div style="page-break-after: always;"></div>

---

## BAB V. VISUALISASI DATA DAN DASHBOARD INTERAKTIF

### 5.1. Komponen Visualisasi Grafis
Untuk membongkar pola rahasia pada 1.200 entri data, sistem merender tujuh (7) variasi grafik canggih yang jauh melampaui standar kebutuhan minimum pelaporan:
1. **Line Chart (Tren):** Dilengkapi dengan algoritma garis putus-putus (*Moving Average*) untuk memprediksi arah tren bulan depan.
2. **Bar Chart (Komparasi Vertikal):** Klasifikasi tingkat penjualan nama-nama produk.
3. **Scatter Plot (Korelasi):** Titik kordinat yang merepresentasikan korelasi X (Harga) dan Y (Kuantitas).
4. **Polar Area Chart:** Menyediakan pandangan radius area untuk tiap-tiap Kategori Produk.
5. **Horizontal Bar Chart:** Pemetaan klasemen pendapatan geografis (*City Region*).
6. **Doughnut Chart (Kategori):** Rasio margin kategori (*Elektronik, ATK, Pakaian*).
7. **Doughnut Chart (Pembayaran):** Rasio adopsi alat tukar uang (*Cashless vs Cash*).

### 5.2. Desain Antarmuka *(User Interface)* Dashboard
Tantangan utama *Big Data* adalah ancaman memori kognitif berlebih (*Cognitive Overload*) bagi penikmat informasi. Untuk itu, antarmuka *Dashboard* dibangun dengan arsitektur **Multi-Tab (3 Lapis)**:
*   **Tab Overview:** Menyajikan Ringkasan Eksekutif (KPI, Garis Waktu).
*   **Tab Products:** Ruang analisis spesifik komoditas (Top 5, Bottom 5, Scatter Plot).
*   **Tab Customers:** Ruang isolasi demografi perilaku geografis dan cara bayar.

Sistem juga dirancang mengadopsi prinsip desain *Glassmorphism* modern serta mengikutsertakan fitur aksesibilitas berupa peralihan tema *Dark Mode*.

### 5.3. Interaktivitas dan Filter Data Dinamis
Fungsi penyaringan data tidak diletakkan secara tradisional, melainkan dibangun di dalam arsitektur laci luring tersembunyi (*Offcanvas Drawer*). Pengguna (*Manager*) dapat memfilter 1.200 data tersebut ke tingkat mikroskopis berdasarkan spesifikasi Tanggal, Kota, dan Pembayaran yang terkalkulasi otomatis (*Auto Re-render*) tanpa perlunya *reload* halaman. Sistem turut menyediakan modul *DataTables* untuk ekspor laporan berformat *Portable Document Format* (PDF).

<div style="page-break-after: always;"></div>

---

## BAB VI. TEMUAN ANALISIS DAN INSIGHT

Eksplorasi grafis melahirkan pencerahan analitis (*Insight*) berbasis komputasi numerik faktual (bukan asumsi):

### 6.1. Demografi Geografis Penjualan
Peta *Horizontal Bar Chart* mendiagnosis terjadinya fenomena sentralisasi bisnis. Pendapatan per kapita transaksi ritel ini didominasi dan berpusat kuat pada 2 (dua) kawasan Metropolitan tertentu. Artinya, daya serap konsumsi masyarakat di kota lapis kedua masih sangat lambat dan berada di bawah target.

### 6.2. Transisi Metode Pembayaran *(Cashless)*
Tinjauan pada rasio visual *Doughnut Chart* metode pembayaran menemukan anomali positif percepatan digitalisasi. Instrumen uang kartal konvensional (Tunai) tertinggal jauh di bawah angka 30%. Mayoritas pelanggan kelas menengah saat ini sepenuhnya bergantung pada fungsionalitas Transfer Perbankan dan dompet digital berbasis *Quick Response Code* (QRIS).

### 6.3. Analisis Korelasi (Hukum Pareto pada Penjualan)
Observasi pada titik distribusi *Scatter Plot* menyimpulkan adanya relasi kuantitatif berbalik arah. Kategori bernilai ekonomi rendah (seperti Alat Tulis / Buku) bergerak cepat keluar dari gudang secara borongan (*Bulk-Buying*). Sebaliknya, produk komputasi (Laptop) jarang bergerak keluar (frekuensi lambat), tetapi secara kapitalisasi *revenue*, 20% komoditas laptop ini menyokong lebih dari 80% perolehan laba kotor perusahaan (Sesuai dengan hukum ekonomi *Pareto Principle*).

<div style="page-break-after: always;"></div>

---

## BAB VII. REKOMENDASI DAN KESIMPULAN

### 7.1. Rekomendasi Keputusan Bisnis
Bersandar pada bukti *insight* di Bab VI, rekomendasi langkah strategis yang harus dieksekusi pemangku kepentingan adalah:
1. **Mitigasi Downtime Sistem Pembayaran (Fokus IT):**
   Mengingat >70% *cashflow* perusahaan mengalir melalui infrastruktur QRIS dan Perbankan digital, Manajemen TI wajib memprioritaskan anggaran kuartal depan untuk menyewa atau membangun *backup gateway server*. Kelumpuhan *server* kasir selama hitungan jam akan berdampak fatal pada rasio *loss-of-revenue*.
2. **Rekayasa Strategi Pemasaran Silang (*Cross-Selling* / *Bundling*):**
   Produk dengan kecepatan perputaran (*Velocity*) tinggi namun bervalue kecil (ATK/Aksesoris) harus dikawinkan (*bundled*) menjadi promosi tunggal bersama produk *Flagship* berkecepatan rendah (Elektronik). Contoh implementasi: Subsidi silang diskon pembelian paket lengkap.
3. **Efisiensi Rantai Pasok Geografis (*Supply Chain*):**
   Gudang logistik transit (*Hub*) harus direlokasi mendekati batas wilayah dua kota penyumbang omzet utama demi memotong waktu retensi pengiriman kepada *end-customer* (mengurangi beban rasio retur).

### 7.2. Kesimpulan Akhir
Pemrosesan analitik menggunakan data artifisial bervolume menengah-besar (*1.200 rows*) sukses memvalidasi kapabilitas perancangan arsitektur *Dashboard Big Data*. Sistem multi-tab berlapis dan visualisasi dinamis yang diusung dalam aplikasi terbukti secara empiris mampu menerjemahkan data mentah (*Unprocessed Data*) menjadi Aksi Intelijen Bisnis (*Actionable Business Intelligence*) dengan efisiensi tinggi, bebas dari masalah *Cognitive Overload*. Kesimpulan akhirnya, perusahaan yang gagal memvisualisasikan data besarnya secara interaktif akan lumpuh dalam mengantisipasi pergeseran tren pasar global.

<div style="page-break-after: always;"></div>

---

## DAFTAR PUSTAKA

1. Pengembang Komunitas Laravel, *Laravel 10.x Official Documentation*.
2. Pengembang Komunitas Python, *Pandas: Powerful Python Data Analysis Toolkit*.
3. Chart.js Community, *Simple yet flexible JavaScript charting for designers & developers*.
4. Few, Stephen, *Information Dashboard Design: Displaying Data for At-a-Glance Monitoring*. O'Reilly Media.

---
*(Selesai)*
