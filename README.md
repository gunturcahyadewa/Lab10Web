# Praktikum 12: Integrasi API dan Web Dinamis (REST API, JSON & Fetch/AJAX)

**Identitas Mahasiswa:**

* **Nama:** Guntur Cahyadewangga
* **NIM:** 312510265
* **Kelas:** I251C
* **Mata Kuliah:** Pemrograman Web
* **Program Studi:** S1 Teknik Informatika

---

## Deskripsi Project

Project ini merupakan pengembangan lanjutan dari aplikasi PHP OOP Modular (Praktikum 10) dan Autentikasi/Manajemen Sesi (Praktikum 11). Pada Praktikum 12 ini, aplikasi diintegrasikan dengan **REST API** yang menghasilkan pertukaran data berformat **JSON**, serta menggunakan **Fetch API (AJAX)** pada sisi frontend untuk mengambil (`GET`) dan menambahkan (`POST`) data barang secara asynchronous tanpa memuat ulang halaman.

---

## Struktur Direktori Project

Penambahan direktori dan file baru pada base project (`Lab12Web`):

> **Lab12Web/**
> * **api/**
> * `artikel.php` *(Endpoint REST API GET & POST data barang dalam format JSON)*
> 
> 
> * **assets/**
> * **css/** → `style.css`
> * **js/** → `artikel-api.js` *(Script Fetch API untuk load data & submit form tanpa reload)*
> 
> 
> * **class/**
> * `Auth.php`, `Database.php`, `Form.php`
> 
> 
> * **module/**
> * **auth/**
> * **barang/** → `index.php`, `tambah.php`
> * **dashboard/**
> 
> 
> * **template/**, `config.php`, `index.php`, `.htaccess`
> * **image/**
> * `s1.PNG`, `s2.PNG`, `s3.PNG`, `s4.PNG`
> 
> 
> 
> 

---

## Cara Menjalankan Aplikasi

1. Pastikan **Apache** dan **MySQL/MariaDB** berjalan pada XAMPP/Laragon.
2. Letakkan folder project `Lab12Web` di dalam direktori web server (`htdocs/` atau `www/`).
3. Pastikan database dan tabel `barang` (beserta tabel `users` dari Praktikum 11) sudah tersedia dan sesuai dengan konfigurasi di `config.php`.
4. Buka browser dan akses aplikasi melalui URL: `http://localhost/Lab12Web/`
5. Lakukan **Login** terlebih dahulu agar sesi (`$_SESSION['user']`) aktif sebelum mengakses halaman **Data Barang** dan melakukan penambahan data melalui API.

---

## Dokumentasi Endpoint API

**Base URL Endpoint:** `http://localhost/Lab12Web/api/artikel.php`

### 1. Mengambil Daftar Barang (`GET`)

* **Method:** `GET`
* **Autentikasi:** Tidak wajib (Publik)
* **Header:** `Accept: application/json`
* **Response Sukses (`200 OK`):**

> `{"success":true,"data":[{"id_barang":"3","nama":"Laptop","kategori":"Komputer","harga_jual":"8000000.00","harga_beli":"9000000.00","stok":"10","gambar":null}]}`

### 2. Menambahkan Barang Baru (`POST`)

* **Method:** `POST`
* **Autentikasi:** Wajib Login (Menggunakan Session Cookie PHP `$_SESSION['user']`)
* **Header:** `Content-Type: application/json`
* **Request Body (JSON Payload):**

> `{"nama":"Laptop","kategori":"Komputer","harga_jual":8000000,"harga_beli":9000000,"stok":10}`

* **Response Sukses (`201 Created`):**

> `{"success":true,"message":"Barang berhasil ditambahkan","id":3}`

* **Response Error Validasi (`400 Bad Request`):**

> `{"success":false,"message":"Data tidak lengkap atau tidak valid"}`

* **Response Belum Login (`401 Unauthorized`):**

> `{"success":false,"message":"Silakan login terlebih dahulu"}`

---

## Keamanan Dasar API yang Diterapkan

1. **Autentikasi Endpoint Tulis (`POST`):** Mengecek ketersediaan `$_SESSION['user']` sebelum memproses penyimpanan data. Jika belum login, server mengembalikan status `401 Unauthorized` dalam format JSON (bukan redirect HTML).
2. **Validasi Input Sisi Server:** Memastikan field wajib (`nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`) terisi dan valid sebelum dijalankan ke query database (`400 Bad Request`).
3. **Prepared Statement:** Menggunakan MySQLi `prepare()` dan `bind_param()` untuk mencegah serangan SQL Injection.
4. **Content-Type & Error Handling:** Menetapkan header `Content-Type: application/json; charset=utf-8` dan menyembunyikan pesan error internal database dengan status `500 Internal Server Error` yang aman.

---

## Hasil Pengujian & Screenshot

### 1. Tampilan Awal & Pengisian Form Tambah Barang via API (`GET 200 OK`)

![Pengisian Form API](image/s1.PNG)

Halaman memuat state awal ("Belum ada barang.") menggunakan Fetch API saat halaman dibuka (`artikel.php` status `200`), lalu form diisi dengan data barang baru (`Laptop`, kategori `Komputer`, harga jual `8000000`, harga beli `9000000`, stok `10`).

### 2. Proses Simpan Data Tanpa Reload Halaman (`POST 201 Created`)

![Hasil Simpan POST 201](image/s2.PNG)

Setelah tombol **Simpan** ditekan, Fetch mengirim request `POST` dengan status **`201 Created`**, menampilkan pesan *"Barang berhasil ditambahkan"*, dan langsung memuat ulang daftar barang secara dinamis (`GET 200 OK`) tanpa me-refresh halaman.

### 3. Output JSON Murni dari Endpoint API

![Output JSON Endpoint](image/s3.PNG)

Akses langsung ke `http://localhost/Lab12Web/api/artikel.php` menampilkan response JSON yang valid dan bersih tanpa campuran tag HTML template.

### 4. Pengujian Validasi Input Tidak Valid (`POST 400 Bad Request`)

![Uji Validasi 400 Bad Request](image/s4.PNG)

Ketika tombol **Simpan** ditekan dalam keadaan input kosong/tidak lengkap, server menolak request dengan status **`400 Bad Request`** dan frontend menampilkan pesan error *"Gagal: Data tidak lengkap atau tidak valid"*.

---
## Pertanyaan Pemahaman

1. **Apa perbedaan API dan REST API?**
   * **API (Application Programming Interface)** adalah antarmuka komunikasi antarperangkat lunak secara umum agar dua aplikasi bisa bertukar data atau fungsi.
   * **REST API** adalah gaya perancangan (*architectural style*) spesifik dari API yang berbasis resource dan memanfaatkan protokol HTTP standar (`GET`, `POST`, `PUT`/`PATCH`, `DELETE`) dengan format data ringan seperti JSON.

2. **Apa fungsi endpoint?**
   * Endpoint berfungsi sebagai alamat URL spesifik yang mewakili suatu *resource* di server untuk menerima, memproses, dan mengembalikan respons atas *request* dari *client* (contoh: `/api/artikel.php`).

3. **Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.**
   * **GET:** Mengambil atau membaca data dari server tanpa mengubah data.
   * **POST:** Mengirim data baru ke server untuk membuat *resource* baru.
   * **PUT:** Memperbarui atau mengganti seluruh data dari suatu *resource* yang sudah ada.
   * **PATCH:** Memperbarui sebagian atribut/field tertentu saja dari suatu *resource*.
   * **DELETE:** Menghapus data atau *resource* tertentu dari server.

4. **Mengapa API sering menggunakan JSON?**
   * Karena JSON (*JavaScript Object Notation*) ringan, mudah dibaca oleh manusia maupun mesin, berukuran kecil (hemat *bandwidth*), serta didukung secara bawaan (*native*) oleh JavaScript di browser dan berbagai bahasa pemrograman *backend* seperti PHP.

5. **Apa perbedaan request body JSON dengan form-urlencoded?**
   * **JSON (`application/json`):** Mengirim data dalam struktur objek/array bersarang yang mempertahankan tipe data asli (angka, boolean, string, null) dan dibaca di PHP melalui `file_get_contents('php://input')`.
   * **Form-urlencoded (`application/x-www-form-urlencoded`):** Mengirim data sebagai pasangan *key-value* datar yang dipisahkan tanda `&` (seperti query string URL) dan otomatis diparsing oleh PHP ke dalam array `$_POST`.

6. **Mengapa `response.ok` perlu diperiksa sebelum memproses Fetch?**
   * Karena `fetch()` hanya melempar *error* (`reject`) jika terjadi kegagalan jaringan (misalnya server mati atau offline), bukan saat server membalas dengan kode status HTTP error seperti `400`, `401`, `404`, atau `500`. Pemeriksaan `response.ok` memastikan kode hanya memproses data jika status HTTP berada di rentang sukses (`200–299`).

7. **Apa fungsi `JSON.stringify()` dan `response.json()`?**
   * **`JSON.stringify()`:** Mengubah objek atau array JavaScript menjadi teks string berformat JSON agar dapat dikirim di dalam *body request* HTTP.
   * **`response.json()`:** Membaca aliran *body response* HTTP berformat teks JSON dari server dan menguraikannya (*parse*) kembali menjadi objek JavaScript yang siap dipakai di kode frontend.

8. **Mengapa POST harus divalidasi di server?**
   * Karena validasi di sisi *client* (HTML/JavaScript) sangat mudah dilewati atau dimanipulasi menggunakan DevTools, Postman, atau cURL. Validasi server menjamin integritas data, mencegah data kosong/rusak masuk ke database, dan menjaga keamanan aplikasi.

9. **Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?**
   * Karena browser secara otomatis mengirimkan *cookie* sesi pada setiap *request* ke domain tujuan, termasuk jika *request* tersebut dipicu diam-diam oleh situs berbahaya lain saat pengguna sedang login. Tanpa perlindungan CSRF (seperti token CSRF atau atribut `SameSite` cookie), penyerang dapat memalsukan aksi perubahan data atas nama pengguna.

10. **Apa perbedaan status 401, 403, 404, dan 500?**
    * **401 Unauthorized:** *Client* belum terautentikasi (belum login atau sesi/token tidak valid).
    * **403 Forbidden:** *Client* sudah terautentikasi, tetapi tidak memiliki hak akses (*otorisasi*) untuk mengakses resource tersebut.
    * **404 Not Found:** URL endpoint atau data/resource yang diminta tidak ditemukan di server.
    * **500 Internal Server Error:** Terjadi kesalahan tak terduga di sisi server (misalnya error kode PHP atau koneksi database gagal).

---
## Kendala & Langkah Debugging

1. **Penyesuaian Struktur Tabel Database:**

* **Kendala:** Contoh pada modul menggunakan tabel `artikel` (`judul`, `isi`), sedangkan base project menggunakan tabel `barang` (`nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`).
* **Solusi:** Menyesuaikan query `SELECT` dan `INSERT` di `api/artikel.php`, payload JSON di `artikel-api.js`, serta elemen input form di `module/barang/index.php` agar sesuai dengan kolom tabel `barang`.

2. **Asset CSS 404 pada Sub-route:**

* **Kendala:** Terlihat pada tab Network terdapat request `style.css` yang berstatus `404` karena pemanggilan path relatif pada URL routing `/barang/index`.
* **Solusi:** Memastikan pemanggilan aset statis (`.css` dan `.js`) menggunakan absolute path dari root project (`/Lab12Web/assets/...`).