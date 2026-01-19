Project kegiatan ini terdiri dari dua bagian utama:

Backend Web (PHP & MySQL) → dijalankan di localhost

Aplikasi Android (Client) → dijalankan melalui Android Studio

A. Menjalankan Project Web (Folder kegiatan) di Localhost

Persiapan Software
Pastikan sudah terinstal:

XAMPP / Laragon (disarankan Laragon)

Web browser (Chrome/Edge)

Text editor (VS Code)

Menyimpan Folder Project
Salin folder kegiatan

Tempelkan ke:

XAMPP → htdocs/

Laragon → www/

Contoh:

C:\laragon\www\kegiatan

Menyalakan Server
Buka XAMPP / Laragon

Aktifkan:

Apache

MySQL

Pastikan status RUNNING

Import Database
Buka browser → http://localhost/phpmyadmin

Buat database baru (contoh):

db_kegiatan

Klik Import

Pilih file .sql (jika ada)

Klik Go

Konfigurasi Koneksi Database
Buka file:

kegiatan/includes/config.php

atau file koneksi serupa, lalu sesuaikan:

$host = "localhost"; $user = "root"; $pass = ""; $db = "db_kegiatan";

$mysqli = new mysqli($host, $user, $pass, $db);

Mengakses Project
Buka browser:

http://localhost/kegiatan

Atau langsung ke login:

http://localhost/kegiatan/login.php

Jika muncul halaman login / dashboard → project berhasil dijalankan ✅

B. Menjalankan REST API (Folder api)

Folder api digunakan sebagai penghubung antara web dan aplikasi Android.

Contoh akses API:

http://localhost/kegiatan/api/get_kegiatan.php

Jika data tampil dalam format JSON, berarti API berjalan dengan benar.

C. Menjalankan Aplikasi Android (catatan_kegiatanApp)

Buka Android Studio
Pilih Open

Arahkan ke folder:

catatan_kegiatanApp

Sinkronisasi Gradle
Tunggu hingga proses Gradle Sync Finished.

Konfigurasi URL API
Cari file:

ApiConfig / ApiService / Constant

Pastikan base URL mengarah ke localhost:

public static final String BASE_URL = "http://10.0.2.2/kegiatan/api/";

⚠️ 10.0.2.2 digunakan untuk emulator Android agar bisa mengakses localhost PC

Jalankan Aplikasi
Pilih Emulator / Device

Klik tombol Run ▶

Aplikasi akan terhubung ke REST API

D. Struktur Folder Singkat kegiatan/ │── admin-perpustakaan/ │── api/ │── assets/ │── includes/ │── pages/ │── uploads/ │── index.php │── login.php │── logout.php

E. Kesimpulan

Folder kegiatan → backend PHP + REST API

Folder catatan_kegiatanApp → client Android

Apache & MySQL wajib aktif

API diakses melalui 10.0.2.2 pada Android
