import pandas as pd
import matplotlib.pyplot as plt
import seaborn as sns
import numpy as np

print("="*50)
print(" PROSES DATA CLEANING & EDA ")
print("="*50)

# 1. LOAD DATA (Simulasi Data Mentah)
# Asumsikan kita meload data mentah yang belum dibersihkan. 
# Untuk kebutuhan project ini, kita akan membaca data yang ada dan mensimulasikan prosesnya.
df = pd.read_csv('public/Data_Penjualan_Cleaned.csv')

print("\n[INFO] 5 Data Teratas:")
print(df.head())

# 2. DATA CLEANING
print("\n--- TAHAP 1: DATA CLEANING ---")
# Cek Missing Values
print("\n[INFO] Mengecek Missing Value (Before):")
print(df.isnull().sum())

# Menghapus duplikat (jika ada)
before_drop = len(df)
df = df.drop_duplicates()
after_drop = len(df)
print(f"\n[INFO] Menghapus Duplikat: Ditemukan {before_drop - after_drop} data duplikat.")

# Transformasi Tipe Data
# Memastikan kolom tanggal berbentuk datetime
df['tanggal'] = pd.to_datetime(df['tanggal'])
print("\n[INFO] Tipe data setelah transformasi:")
print(df.dtypes)

# Menangani Data Tidak Konsisten (Misal: Kategori dengan huruf kecil/besar)
df['kategori'] = df['kategori'].str.title()
df['produk'] = df['produk'].str.title()

# 3. EXPLORATORY DATA ANALYSIS (EDA)
print("\n--- TAHAP 2: EXPLORATORY DATA ANALYSIS (EDA) ---")

# Statistik Deskriptif
print("\n[INFO] Statistik Deskriptif (Harga, Jumlah, Total):")
print(df[['harga', 'jumlah', 'total']].describe())

# Identifikasi Outlier (Menggunakan IQR pada Total Penjualan)
Q1 = df['total'].quantile(0.25)
Q3 = df['total'].quantile(0.75)
IQR = Q3 - Q1
lower_bound = Q1 - 1.5 * IQR
upper_bound = Q3 + 1.5 * IQR

outliers = df[(df['total'] < lower_bound) | (df['total'] > upper_bound)]
print(f"\n[INFO] Identifikasi Outlier: Ditemukan {len(outliers)} data transaksi dengan nilai total tidak normal (terlalu tinggi/rendah).")

# Tren Waktu Sederhana
tren_waktu = df.groupby(df['tanggal'].dt.to_period('M'))['total'].sum()
print("\n[INFO] Tren Penjualan per Bulan:")
print(tren_waktu)

print("\n[INFO] Proses Analisis Selesai. Data siap digunakan untuk Dashboard Visualisasi.")
