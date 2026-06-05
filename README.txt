SMART Laptop - PHP Native + Tailwind CSS
=======================================

Login default:
Username: admin
Password: admin123

Cara instalasi XAMPP/Laragon:
1. Copy folder smart_laptop_native_php ke htdocs, misalnya:
   C:/xampp/htdocs/smart_laptop_native_php
2. Buka phpMyAdmin.
3. Import file database/smart_laptop.sql.
4. Sesuaikan koneksi database di config/database.php jika username/password MySQL berbeda.
5. Jalankan di browser:
   http://localhost/smart_laptop_native_php/login.php

Menu yang tersedia:
- Dashboard
- CRUD Data Kriteria
- CRUD Data Subkriteria
- CRUD Data Laptop / Alternatif
- Perhitungan SMART
- Simpan Hasil Perhitungan ke Database
- Laporan Ranking dan Cetak

Catatan metode:
- Kriteria disusun konsisten:
  C1 = User
  C2 = Budget
  C3 = Ukuran Layar
  C4 = Penggunaan
- Budget diset sebagai benefit karena pada data nilai 5 berarti paling terjangkau/terbaik.
- Rumus utility:
  Benefit = (Cout - Cmin) / (Cmax - Cmin)
  Cost    = (Cmax - Cout) / (Cmax - Cmin)
- Nilai akhir = SUM(normalisasi_bobot * utility)

Data awal:
- Menggunakan 50 data laptop dari BAB IV.
- Nilai parameter C1-C4 mengikuti tabel nilai parameter alternatif dari BAB IV dengan urutan kriteria yang disesuaikan agar konsisten.
