# Praktikum 11 — Autentikasi dan Manajemen Sesi PHP (`Lab10Web`)

- **Nama:** Guntur Cahyadewangga
- **NIM:** 312510265
- **Kelas:** I251C

Pengembangan fitur autentikasi (registrasi, login, logout), manajemen session, serta pembatasan hak akses berbasis *role* di atas *base project* **Praktikum 10 (PHP OOP & Framework Modular)** menggunakan PHP, MySQL/MariaDB, dan URL rewrite.

## Struktur Direktori

    Lab10Web/
    ├── .htaccess
    ├── config.php
    ├── index.php
    ├── img/
    │   ├── php.PNG
    │   ├── s1.PNG
    │   ├── s2.PNG
    │   ├── s3.PNG
    │   ├── s4.PNG
    │   ├── s5.PNG
    │   ├── s6.PNG
    │   ├── s7.PNG
    │   ├── s8.PNG
    │   └── s9.PNG
    ├── class/
    │   ├── Auth.php
    │   ├── Database.php
    │   └── Form.php
    ├── module/
    │   ├── admin/
    │   │   └── kelola.php
    │   ├── artikel/
    │   │   ├── index.php
    │   │   ├── tambah.php
    │   │   └── ubah.php
    │   ├── auth/
    │   │   ├── login.php
    │   │   ├── logout.php
    │   │   └── register.php
    │   └── dashboard/
    │       └── index.php
    └── template/
        ├── footer.php
        ├── header.php
        └── sidebar.php

## Konfigurasi Database & Skema Tabel `users`

1. Sesuaikan kredensial koneksi database pada `config.php` dan `class/Database.php` sesuai lingkungan lokal (database yang digunakan pada pengujian: `latihan_oop`).
2. Pastikan tabel `users` memiliki kolom `password_hash` dan `role` (dengan nilai *default* `user` dan indeks `UNIQUE` pada `email`):
   `ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NOT NULL, ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';`

> *Catatan:* Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`; password asli tidak disimpan maupun ditampilkan di dokumentasi.

## Daftar Route Utama

| Route | Akses | Keterangan |
| :--- | :--- | :--- |
| `/auth/register` | Publik | Form pendaftaran akun baru & validasi duplikasi email |
| `/auth/login` | Publik | Form login & pembuatan session setelah verifikasi password |
| `/auth/logout` | Terautentikasi | Menghapus data session serta cookie session dan mengarahkan ke login |
| `/dashboard/index` | Login (`user` / `admin`) | Halaman dashboard pengguna setelah login |
| `/artikel/index` | Sesuai konfigurasi | Daftar artikel dari modul Praktikum 10 |
| `/artikel/tambah` | Login | Tambah data artikel (terproteksi autentikasi) |
| `/artikel/ubah` | Login | Ubah data artikel (terproteksi autentikasi) |
| `/admin/kelola` | Khusus `admin` | Halaman pengelolaan khusus admin (mengembalikan HTTP `403` jika bukan `admin`) |

## Akun Uji

| Nama Lengkap | Email | Role Awal | Role Setelah Uji Akses Admin | Password |
| :--- | :--- | :--- | :--- | :--- |
| Guntur Cahyadewangga | `guntur@gmail.com` | `user` | `admin` | *(tidak dicantumkan)* |

## Langkah Menjalankan Aplikasi

1. Letakkan folder proyek di direktori web server lokal (misalnya `htdocs/Lab10Web`) dan pastikan `mod_rewrite` aktif serta `RewriteBase` pada `.htaccess` sesuai dengan nama folder proyek.
2. Jalankan layanan Apache dan MySQL/MariaDB, lalu siapkan database `latihan_oop` beserta tabel `users` dan tabel lain dari Praktikum 10.
3. Akses aplikasi melalui browser di `http://localhost/Lab10Web/auth/register` atau `http://localhost/Lab10Web/auth/login`.
4. Untuk menguji halaman `/Lab10Web/admin/kelola` dengan peran `admin`, ubah kolom `role` pada tabel `users` melalui phpMyAdmin (`UPDATE users SET role = 'admin' WHERE email = 'guntur@gmail.com';`).

## Pertanyaan Pemahaman

1. **Perbedaan autentikasi dan otorisasi:** Autentikasi memverifikasi identitas pengguna (siapa dia, misalnya lewat email dan password saat login), sedangkan otorisasi menentukan hak akses pengguna tersebut (boleh mengakses fitur atau route apa saja, misalnya `user` vs `admin`).
2. **Mengapa password tidak boleh disimpan sebagai teks biasa:** Jika database bocor atau terekspos, password asli pengguna langsung terbaca dan berisiko dipakai menyerang akun lain jika pengguna memakai password yang sama.
3. **Perbedaan `password_hash()` dan `password_verify()`:** `password_hash()` berfungsi mengacak/meng-hash password (dengan *salt* dan algoritma aman) saat registrasi/simpan ke database, sedangkan `password_verify()` berfungsi mencocokkan password inputan saat login dengan hash yang tersimpan di database.
4. **Fungsi `session_start()` dan mengapa dipanggil sebelum output:** `session_start()` memulai atau melanjutkan sesi PHP agar `$_SESSION` bisa dipakai. Dipanggil sebelum output HTML/teks agar header HTTP (seperti `Set-Cookie` untuk session ID) tidak gagal dikirim akibat *headers already sent*.
5. **Mengapa `session_regenerate_id(true)` dipanggil setelah login:** Untuk mengganti ID session lama menjadi ID baru setelah status autentikasi berubah (dari tamu menjadi terlogin) serta menghapus session lama, sehingga mencegah serangan *session fixation*.
6. **Data apa yang layak disimpan ke session:** Data identitas/status sesi yang ringan dan aman, seperti `user_id`, `nama`, `email`, dan `role` (serta status login). Jangan simpan password atau data sensitif berlebih.
7. **Mengapa route dashboard harus diperiksa di sisi server:** Karena tampilan *frontend*/URL/cookie bisa dimanipulasi atau diakses langsung oleh pengguna; pengecekan di server memastikan akses benar-benar ditolak sebelum halaman/data sensitif dirender.
8. **Perbedaan menyembunyikan menu dan membatasi akses route:** Menyembunyikan menu hanya mengatur tampilan navigasi di UI agar rapi/relevan, sedangkan membatasi akses route adalah perlindungan keamanan di backend/router yang benar-benar memblokir permintaan langsung ke URL tersebut jika belum login atau tidak berhak.
9. **Mengapa role tidak boleh dipilih bebas saat registrasi publik:** Agar pengguna umum tidak bisa mendaftarkan diri langsung sebagai `admin` dan mengambil alih hak akses pengelolaan sistem.
10. **Alur login hingga dashboard ditampilkan:** Pengguna mengirim email dan password di `/auth/login` -> server memverifikasi kredensial dan mencocokkan password dengan `password_verify()` -> jika valid, `session_regenerate_id(true)` dijalankan dan data user disimpan ke `$_SESSION` -> redirect ke `/dashboard/index` -> router memeriksa session login di server -> halaman dashboard ditampilkan sesuai data user.

## Dokumentasi Pengujian (`img/`)

### 1. Pengisian Form Registrasi Akun Baru (`/Lab10Web/auth/register`)
![Form Registrasi](img/s1.PNG)

### 2. Penolakan Registrasi Email Duplikat (`Email sudah terdaftar.`)
![Registrasi Gagal](img/s2.PNG)

### 3. Data Tersimpan di Tabel `users` Database `latihan_oop`
![Database phpMyAdmin](img/php.PNG)

### 4. Tampilan Halaman Login (`/Lab10Web/auth/login`)
![Halaman Login](img/s3.PNG)

### 5. Validasi Login Gagal (`Email atau password tidak sesuai.`)
![Login Gagal](img/s4.PNG)

### 6. Dashboard Berhasil Terbuka sebagai `user`
![Dashboard User](img/s5.PNG)

### 7. Kembali ke Halaman Login (`/Lab10Web/auth/login`)
![Login Kembali](img/s6.PNG)

### 8. Penolakan Akses `/Lab10Web/admin/kelola` (`403 - Anda tidak memiliki hak akses.`)
![Akses Ditolak 403](img/s7.PNG)

### 9. Dashboard Setelah Role Diperbarui Menjadi `admin`
![Dashboard Admin](img/s8.PNG)

### 10. Halaman `Kelola (Khusus Admin)` Berhasil Dibuka
![Halaman Kelola Admin](img/s9.PNG)