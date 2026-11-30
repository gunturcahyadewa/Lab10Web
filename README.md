# Praktikum 10: PHP OOP dan Framework Modular (`Lab10Web`)

* **Nama:** Guntur Cahyadewangga
* **NIM:** 312510265
* **Kelas:** I251C
* **Mata Kuliah:** Pemrograman Web

---

## Deskripsi Project

Repository ini berisi hasil pengerjaan **Praktikum 10: PHP OOP dan Framework Modular** pada mata kuliah Pemrograman Web. Aplikasi disusun bertahap mulai dari konsep dasar *Object-Oriented Programming* (OOP) menggunakan class dan object, pembuatan class library (`Form`, `Database`, dan `Upload`), pengelolaan koneksi dan operasi CRUD berbasis *prepared statement*, hingga penerapan arsitektur aplikasi modular dengan *front controller*, *whitelist routing*, template terpusat, dan *URL rewrite* melalui `.htaccess`.

---

## Kebutuhan Perangkat dan Prasyarat

* **Web Server & PHP:** Apache (XAMPP / Laragon) dengan PHP serta ekstensi `mysqli` aktif dan `mod_rewrite` menyala.
* **Database:** MySQL / MariaDB (termasuk phpMyAdmin untuk manajemen dan pengecekan tabel).
* **Editor & Browser:** Visual Studio Code dan browser modern (Microsoft Edge / Chrome).
* **Pengetahuan Prasyarat:** Dasar PHP, HTML form, array, percabangan, perulangan, operasi SQL dasar, serta project CRUD dari praktikum sebelumnya.

---

## Instalasi dan Menjalankan Aplikasi

1. Clone atau salin project ke folder `lab10_php_oop` di dalam *document root* web server (misalnya `htdocs/lab10_php_oop`).
2. Pastikan modul Apache `mod_rewrite` aktif dan direktori mengizinkan penggunaan file `.htaccess` (`AllowOverride All`).
3. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP / Laragon.
4. Impor skema database dari `database.sql` atau buat database serta tabel yang dibutuhkan (`latihan1` dengan tabel `data_barang` dan `users`, serta `latihan_oop`).
5. Sesuaikan kredensial koneksi database pada file `config.php`.
6. Akses aplikasi melalui browser:
   * Halaman utama aplikasi modular: `http://localhost/lab10_php_oop/barang/index`
   * Latihan & pengujian awal: `mobil.php`, `latihan1_mahasiswa.php`, `form_input.php`, `tes_db.php`, dan `tambah_user.php`.

---

## Konfigurasi Database

Konfigurasi koneksi disimpan terpisah di `config.php` agar mudah disesuaikan antar *environment* dan tidak menggabungkan kredensial secara langsung ke dalam class `Database`.

* **Database utama CRUD modular (`latihan1`):**
  * `data_barang`: menyimpan data barang (`id_barang`, `nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`, `gambar`).
  * `users`: menyimpan data pengguna (`id`, `nama`, `email`).
* **Database latihan tambahan (`latihan_oop`):** digunakan untuk pengujian latihan awal (`artikel` dan `users`).
* **Keamanan query:** seluruh operasi yang menerima input pengguna pada `Database.php` menggunakan *prepared statement* (`prepare`, `bind_param`, `execute`) untuk mencegah risiko *SQL injection*, sedangkan `htmlspecialchars()` digunakan saat menampilkan output ke browser.

---

## Struktur Folder

* `lab10_php_oop/`
  * `assets/` — File stylesheet dan aset tampilan
  * `class/`
    * `Database.php` — Class koneksi MySQLi dan operasi database dengan *prepared statement*
    * `Form.php` — Class generator form dinamis beserta validasi dan *repopulate* input
    * `Upload.php` — Class bantuan untuk unggah file gambar
  * `gambar/`
    * `.htaccess` — Pengamanan direktori penyimpanan gambar unggahan
  * `image/` — Direktori gambar statis dan screenshot dokumentasi praktikum (`s1.PNG` – `s33.PNG`)
  * `module/`
    * `barang/`
      * `hapus.php` — Proses hapus data barang
      * `index.php` — Halaman daftar data barang
      * `tambah.php` — Halaman dan proses tambah data barang
      * `ubah.php` — Halaman dan proses ubah data barang
  * `template/`
    * `footer.php` — Bagian penutup layout HTML
    * `header.php` — Bagian pembuka layout HTML dan notifikasi *flash message*
    * `sidebar.php` — Menu navigasi samping aplikasi modular
  * `.htaccess` — Aturan *URL rewrite* Apache menuju `index.php`
  * `config.php` — Konfigurasi kredensial koneksi database
  * `database.sql` — File ekspor struktur/data database
  * `form_input.php` — Halaman pengujian class `Form` dinamis (Latihan 2)
  * `index.php` — *Front controller* dan *whitelist router* utama
  * `install.cmd` — Skrip bantu instalasi lokal
  * `latihan1_mahasiswa.php` — Halaman pengujian class `Mahasiswa` (Latihan 1)
  * `mobil.php` — Halaman praktik dasar class `Mobil`
  * `README.md` — Dokumentasi laporan praktikum
  * `tambah_user.php` — Halaman pengujian integrasi `Form` dan `Database` (Latihan 3)
  * `tes_db.php` — Halaman pengujian koneksi ke database

---

## Daftar Route

URL *rewrite* pada `.htaccess` meneruskan *request* ke `index.php` sebagai *front controller* menggunakan `PATH_INFO` dan pencocokan *whitelist* pada array `$routes`:

| Route / URL | File Modul / Penanganan | Keterangan |
| :--- | :--- | :--- |
| `/lab10_php_oop/` atau `/lab10_php_oop/barang/index` | `module/barang/index.php` | Menampilkan daftar data barang (`barang/index` sebagai default) |
| `/lab10_php_oop/barang/tambah` | `module/barang/tambah.php` | Form dan proses tambah data barang baru |
| `/lab10_php_oop/barang/ubah` | `module/barang/ubah.php` | Form dan proses ubah data barang berdasarkan `id` |
| `/lab10_php_oop/barang/hapus` | `module/barang/hapus.php` | Proses hapus data barang berdasarkan `id` |
| Route tidak terdaftar (contoh: `/lab10_php_oop/admin/rahasia`) | Penanganan `404` di `index.php` | Mengembalikan status HTTP `404` dan menampilkan halaman not found |

---

## Langkah Pengujian dan Penjelasan Hasil

### 1. Class dan Object (`Mobil` & `Mahasiswa`)

Pada gambar di bawah ini terlihat kode `mobil.php` yang mendefinisikan class `Mobil` dengan property `private` (`$warna`, `$merk`, `$harga`), constructor, method `gantiWarna()`, dan `tampilkanInfo()`.

![Kode class Mobil](image/s1.PNG)

Pada gambar di bawah ini terlihat hasil tampilannya di browser: object pertama diubah warnanya menjadi `Merah`, sedangkan object kedua tetap `Hijau`. Hal ini membuktikan enkapsulasi property dan independensi antar object.

![Hasil tampilan class Mobil di browser](image/s2.PNG)

Pada gambar di bawah ini terlihat hasil pengujian Latihan 1 pada `latihan1_mahasiswa.php` dengan 3 object mahasiswa independen; perubahan program studi pada object pertama menjadi `Data Science` tidak memengaruhi object mahasiswa kedua dan ketiga.

![Hasil pengujian class Mahasiswa](image/s3.PNG)

### 2. Class Library `Form` dan Pengujian Form Dinamis

Pada gambar-gambar di bawah ini terlihat implementasi `class/Form.php` yang mendukung tipe field `text`, `textarea`, `select`, `radio`, `checkbox`, `password`, `date`, `number`, dan `file`, dilengkapi `setValues()`, `setErrors()`, escaping HTML, serta otomatis `multipart/form-data` jika ada field `file`.

![Implementasi class Form bagian 1](image/s4.PNG)
![Implementasi class Form bagian 2](image/s5.PNG)
![Implementasi class Form bagian 3](image/s6.PNG)
![Implementasi class Form bagian 4](image/s7.PNG)

Pada gambar-gambar di bawah ini terlihat implementasi dan pengujian `form_input.php`, mulai dari definisi field, pengisian data lengkap termasuk multi-checkbox `hobi`, tampilan rekap data `$_POST` dengan masking password, hingga nilai form yang terisi ulang saat submit.

![Kode form_input.php bagian 1](image/s8.PNG)
![Kode form_input.php bagian 2](image/s9.PNG)
![Tampilan awal form_input.php](image/s10.PNG)
![Pengisian data pada form_input.php](image/s11.PNG)
![Hasil data POST yang diterima](image/s12.PNG)
![Nilai form terisi ulang setelah submit](image/s13.PNG)

### 3. Class `Database`, Koneksi, dan Integrasi Form + Database

Pada gambar-gambar di bawah ini terlihat implementasi `class/Database.php` berbasis MySQLi dengan *prepared statement* untuk operasi `users` dan CRUD `data_barang` (`getAllBarang`, `getBarang`, `insertBarang`, `updateBarang`, `deleteBarang`).

![Kode class Database bagian 1](image/s14.PNG)
![Kode class Database bagian 2](image/s15.PNG)
![Kode class Database bagian 3](image/s16.PNG)

Pada gambar di bawah ini terlihat hasil pengujian koneksi melalui `tes_db.php` yang menampilkan pesan koneksi berhasil, serta struktur database dan tabel di phpMyAdmin (`latihan1` dengan tabel `data_barang` dan `users`, serta `latihan_oop`).

![Hasil pengujian tes_db.php](image/s17.PNG)
![Struktur database di phpMyAdmin](image/s18.PNG)

Pada gambar-gambar di bawah ini terlihat pengujian integrasi form dan database pada `tambah_user.php`, mulai dari validasi input kosong dan format email tidak valid, penyimpanan data sukses, hingga pengecekan isi tabel `users` di phpMyAdmin.

![Validasi input pada tambah_user.php](image/s19.PNG)
![Penyimpanan data user berhasil](image/s20.PNG)
![Data tersimpan di tabel users phpMyAdmin](image/s21.PNG)

### 4. Struktur Direktori, Template, Routing, dan CRUD Modular

Pada gambar-gambar di bawah ini terlihat struktur direktori `lab10_php_oop` di VS Code serta isi file template bersama (`footer.php`, `header.php`, dan `sidebar.php`).

![Struktur folder lab10_php_oop](image/s22.PNG)
![Isi file template footer.php, header.php, dan sidebar.php](image/s23.PNG)

Pada gambar-gambar di bawah ini terlihat implementasi *front controller* dan *whitelist router* pada `index.php` serta aturan *URL rewrite* pada `.htaccess` yang meneruskan request ke `index.php`.

![Kode front controller dan router index.php](image/s24.PNG)
![Konfigurasi URL rewrite pada .htaccess](image/s25.PNG)

Pada gambar-gambar di bawah ini terlihat tampilan daftar barang pada route `/lab10_php_oop/barang/index` dan form tambah barang pada route `/lab10_php_oop/barang/tambah` saat menginput `HP Vivo Android`.

![Halaman daftar barang /barang/index](image/s26.PNG)
![Form tambah barang /barang/tambah](image/s27.PNG)

Pada gambar-gambar di bawah ini terlihat hasil setelah data barang baru tersimpan, halaman ubah barang pada route `/lab10_php_oop/barang/ubah?id=6` dengan pembaruan gambar `vivo.png`, serta tampilan daftar barang setelah perubahan disimpan.

![Data barang baru tersimpan di /barang/index](image/s28.PNG)
![Form ubah barang /barang/ubah?id=6](image/s29.PNG)
![Daftar barang setelah data diubah](image/s30.PNG)

Pada gambar di bawah ini terlihat pengujian route yang tidak terdaftar (`/lab10_php_oop/admin/rahasia`) yang mengembalikan status dan tampilan halaman `404: halaman tidak ditemukan`.

![Pengujian halaman 404 pada route tidak terdaftar](image/s31.PNG)

Pada gambar-gambar di bawah ini terlihat pengujian penghapusan data melalui dialog konfirmasi hapus hingga muncul notifikasi `Barang berhasil dihapus.` di halaman `/lab10_php_oop/barang/index`.

![Dialog konfirmasi hapus data barang](image/s32.PNG)
![Notifikasi barang berhasil dihapus](image/s33.PNG)

---

## Kendala dan Solusi

* **Potensi SQL Injection pada penggabungan string query:** Ditangani dengan menggunakan *prepared statement* (`prepare` dan `bind_param`) pada method yang menerima parameter input di `class/Database.php`.
* **Pengisian ulang nilai form dan pesan error setelah submit:** Ditangani melalui method `setValues()` dan `setErrors()` pada `class/Form.php` agar nilai input (termasuk `select`, `radio`, dan `checkbox`) tetap terjaga dan aman dari XSS dengan `htmlspecialchars()`.
* **Akses URL bersih tanpa `index.php` serta pembatasan route:** Ditangani dengan mengonfigurasi `.htaccess` (`RewriteBase /lab10_php_oop/` dan `RewriteRule ^(.*)$ index.php/$1 [QSA,L]`) serta mendaftarkan route yang diizinkan pada array `$routes` di `index.php` sehingga route di luar daftar menghasilkan `404`.

---

## Pertanyaan Pemahaman

1. **Jelaskan perbedaan class dan object dengan contoh.**
   * **Class** adalah cetak biru (*blueprint*) yang mendefinisikan struktur property (data) dan method (perilaku) yang akan dimiliki suatu entitas, misalnya class `Mobil`.
   * **Object** adalah *instance* atau wujud nyata yang dibuat dari class menggunakan operator `new` dan memiliki nilai data tersendiri, misalnya `$mobilA = new Mobil()` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000)`.

2. **Apa fungsi constructor dan kapan `__construct()` dijalankan?**
   * Fungsi constructor adalah menginisialisasi nilai awal property atau menyiapkan resource (seperti koneksi database) saat object dibuat.
   * Method `__construct()` dijalankan secara otomatis tepat ketika sebuah object diinstansiasi menggunakan kata kunci `new`.

3. **Jelaskan perbedaan `public`, `private`, dan `protected`.**
   * **`public`**: dapat diakses dari mana saja, baik dari dalam class, class turunan, maupun dari luar class.
   * **`private`**: hanya dapat diakses dari dalam class yang mendeklarasikannya.
   * **`protected`**: dapat diakses dari dalam class itu sendiri serta class turunannya (*subclass*).

4. **Apa fungsi `$this` di dalam method class?**
   * `$this` berfungsi sebagai referensi ke *object* yang sedang aktif/memanggil method tersebut, sehingga property dan method milik object tersebut dapat dibedakan dan diakses secara tepat.

5. **Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**
   * Karena file class library (`Form.php`, `Database.php`, `Upload.php`) dirancang untuk mendefinisikan class yang dapat digunakan ulang (*reusable*) oleh berbagai halaman/modul, bukan untuk menampilkan halaman secara langsung. Output HTML atau logika aplikasi baru berjalan ketika class tersebut di-`require_once`, diinstansiasi, dan method-nya dipanggil sesuai kebutuhan.

6. **Jelaskan alur penggunaan class `Form` dari membuat object hingga menampilkan form.**
   * Memuat file class dengan `require_once __DIR__ . '/class/Form.php';`.
   * Membuat object `$form = new Form($action, $submit);`.
   * Menambahkan field menggunakan `$form->addField(...)` sesuai nama, label, tipe input, opsi, dan status wajib (`$required`).
   * (Opsional) Mengisi nilai awal/ulang dan pesan error melalui `setValues()` serta `setErrors()`.
   * Memanggil `$form->displayForm()` untuk merender elemen form HTML.

7. **Apa tanggung jawab class `Database`?**
   * Class `Database` bertanggung jawab mengelola koneksi ke database (menggunakan MySQLi dan charset yang sesuai) serta menyediakan method operasi data (query, baca, tambah, ubah, hapus, dan menutup koneksi) secara terpusat.

8. **Mengapa konfigurasi koneksi dipisahkan dari class `Database`?**
   * Agar kredensial database (`host`, `username`, `password`, `db_name`) lebih mudah diubah sesuai lingkungan (*local*, *testing*, atau *production*) tanpa mengedit kode inti class, menjaga keterpisahan tanggung jawab, serta mempermudah pengelolaan keamanan agar kredensial sensitif tidak ikut terekspos di kode/repository publik.

9. **Apa perbedaan `module` dan `template`?**
   * **`module`** berisi halaman dan logika fitur spesifik aplikasi yang dikelompokkan berdasarkan domain/fitur (misalnya `module/barang/` untuk `index.php`, `tambah.php`, `ubah.php`, `hapus.php`).
   * **`template`** berisi komponen tata letak/layout bersama yang dipakai lintas halaman agar tampilan konsisten (misalnya `header.php`, `sidebar.php`, dan `footer.php`).

10. **Apa fungsi `index.php` sebagai *front controller*?**
    * `index.php` berfungsi sebagai pintu masuk tunggal (*single entry point*) untuk setiap request aplikasi, memulai sesi/buffer, memuat class library, membaca path URL, mencocokkan route dengan whitelist, membungkus konten dengan template, serta menangani halaman `404` jika route tidak ditemukan.

11. **Bagaimana `.htaccess` meneruskan URL ke `index.php`?**
    * Dengan mengaktifkan `RewriteEngine On`, mengatur `RewriteBase /lab10_php_oop/`, memeriksa bahwa request bukan file (`!-f`) maupun direktori (`!-d`) yang ada secara fisik, lalu mengalihkan path menggunakan `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` sehingga segmen URL dapat dibaca melalui `$_SERVER["PATH_INFO"]` di `index.php`.

12. **Mengapa router perlu *whitelist route*?**
    * Untuk membatasi akses hanya pada route yang memang terdaftar dan valid, mencegah pemanggilan file sembarangan (*arbitrary file inclusion* / *path traversal*) dari input URL, serta memastikan route yang tidak dikenal diarahkan secara terkontrol ke halaman `404`.

13. **Apa risiko *SQL injection* dan bagaimana *prepared statement* membantu menguranginya?**
    * *SQL injection* terjadi ketika input pengguna digabungkan langsung ke dalam string query SQL, sehingga penyerang dapat menyisipkan perintah SQL berbahaya untuk mengubah logika query, membaca data sensitif, atau merusak/menghapus data.
    * *Prepared statement* memisahkan struktur query SQL dari data input menggunakan *placeholder* (`?`) dan pengikatan tipe data (`bind_param`), sehingga input diperlakukan murni sebagai nilai literal/parameter dan bukan bagian dari perintah SQL.

14. **Jelaskan alur request browser hingga konten modul ditampilkan.**
    * Browser mengirim request URL (misalnya `/lab10_php_oop/barang/index`).
    * Apache memproses aturan `.htaccess` dan meneruskan request ke `index.php`.
    * `index.php` memuat class library (`Database`, `Form`, `Upload`), memecah segmen route dari `PATH_INFO`, dan mengeceknya pada array whitelist `$routes`.
    * Jika valid, `index.php` memuat `template/header.php` (yang menyertakan `sidebar.php`), menjalankan file modul yang sesuai (yang memanfaatkan class library untuk berinteraksi dengan database/form), lalu menutup dengan `template/footer.php` dan mengirimkan respons HTML ke browser. (Jika tidak ada di whitelist, status `404` dan pesan not found ditampilkan).