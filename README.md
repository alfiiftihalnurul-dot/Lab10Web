# PRAKTIKUM 10: PHP OOP DAN FRAMEWORK MODULAR
**Nama:** Alfi Iftihal Nurul Afiat
**Nim:** 312510041
**Kelas:** I251D
**Mata Kuliah:** Pemrograman Web  
**Materi:** Class, Object, Class Library, Form, Database, dan Routing

---

## 1. Deskripsi Praktikum

Praktikum 10 membahas penerapan konsep Object-Oriented Programming (OOP) menggunakan PHP serta pembuatan aplikasi dengan struktur modular.

Kegiatan praktikum dimulai dengan memahami class dan object, membuat class library Form dan Database, mengelola koneksi database, memproses data formulir, serta mengintegrasikan aplikasi CRUD ke dalam struktur modular.

Proyek ini menggunakan PHP, MySQL, Apache, dan XAMPP sebagai lingkungan pengembangan.

## 2. Tujuan Praktikum

1. Memahami konsep dasar OOP pada PHP.
2. Memahami hubungan class, object, property, method, constructor, dan visibility.
3. Membuat class dan object menggunakan operator `new`.
4. Membuat class library yang dapat digunakan kembali.
5. Menggunakan class Form untuk menghasilkan berbagai jenis input.
6. Mengelola koneksi dan operasi database melalui class Database.
7. Menyusun aplikasi menggunakan direktori `class`, `module`, dan `template`.
8. Menerapkan front controller, routing, halaman 404, dan URL rewrite.
9. Mengintegrasikan sistem CRUD dari praktikum sebelumnya ke dalam aplikasi modular.

## 3. Alat dan Bahan

Perangkat lunak yang digunakan:

- Sistem operasi Windows.
- XAMPP.
- PHP.
- Apache.
- MySQL.
- Visual Studio Code.
- Web browser.
- Proyek CRUD dari praktikum sebelumnya.

## 4. Persiapan Praktikum

Langkah persiapan:

1. Membuka aplikasi XAMPP Control Panel.
2. Mengaktifkan Apache dan MySQL dengan menekan tombol Start.
3. Membuat folder proyek bernama `lab10_php_oop`.
4. Menempatkan folder proyek di dalam direktori `C:\xampp\htdocs\`.
5. Membuka folder proyek menggunakan Visual Studio Code.
6. Menjalankan aplikasi melalui browser dengan alamat:

   `http://localhost/lab10_php_oop/`

## 5. Langkah Kerja Praktikum

### 5.1 Praktik Class dan Object Mobil

Pada tahap ini dilakukan pembuatan class Mobil untuk memahami konsep dasar OOP pada PHP.

Langkah kerja:

1. Membuat file `mobil.php`.
2. Membuat class dengan nama `Mobil`.
3. Mendefinisikan property warna, merk, dan harga.
4. Mengatur property menggunakan visibility `private`.
5. Membuat constructor `__construct()` untuk memberikan nilai awal pada object.
6. Membuat method `gantiWarna()` untuk mengubah warna mobil.
7. Membuat method `tampilkanInfo()` untuk menampilkan informasi mobil.
8. Membuat dua object Mobil menggunakan operator `new`.
9. Menampilkan informasi setiap object melalui browser.

**Hasil Output:**

![SS01 - Hasil Class dan Object Mobil](foto/SS01.png)

**Keterangan:** Tampilan menunjukkan hasil pembuatan dua object dari class Mobil. Setiap object memiliki informasi merk, warna, dan harga. Object pertama juga mengalami perubahan warna melalui method `gantiWarna()`.

### 5.2 Latihan Class dan Object Mahasiswa

Pada tahap ini dibuat class Mahasiswa untuk memahami penggunaan constructor dan method dalam sebuah class.

Langkah kerja:

1. Membuat file `mahasiswa.php`.
2. Membuat class `Mahasiswa`.
3. Menambahkan property NIM, nama, dan program studi.
4. Membuat constructor untuk mengisi nilai property.
5. Membuat method `tampilkanData()` untuk menampilkan informasi mahasiswa.
6. Membuat method `ubahProgramStudi()` untuk mengubah program studi.
7. Membuat tiga object mahasiswa dengan data berbeda.
8. Menampilkan seluruh data mahasiswa melalui browser.

**Hasil Output:**

![SS02 - Hasil Object Mahasiswa](foto/SS02.png)

**Keterangan:** Tampilan menunjukkan tiga object mahasiswa dengan data yang berbeda. Perubahan data pada salah satu object tidak memengaruhi object lainnya.

### 5.3 Membuat Class Library Form

Pada tahap ini dibuat class Form yang berfungsi untuk menghasilkan elemen formulir HTML secara dinamis.

Langkah kerja:

1. Membuat folder `class`.
2. Membuat file `Form.php` di dalam folder tersebut.
3. Membuat class `Form`.
4. Menambahkan property untuk menyimpan daftar field, action, dan tombol submit.
5. Membuat constructor untuk menentukan action dan teks tombol.
6. Membuat method `addField()` untuk menambahkan field formulir.
7. Menentukan tipe input yang didukung, yaitu text, textarea, select, radio, checkbox, dan password.
8. Membuat method `displayForm()` untuk menampilkan formulir.
9. Menggunakan `htmlspecialchars()` untuk melakukan escaping pada nilai yang ditampilkan.

### 5.4 Menggunakan Class Form

Class Form digunakan untuk membangun formulir input data mahasiswa.

Langkah kerja:

1. Membuat file `form_input.php`.
2. Memanggil class Form menggunakan `require_once`.
3. Membuat object dari class Form.
4. Menambahkan field nama, email, password, jenis kelamin, agama, hobi, dan alamat.
5. Memanggil method `displayForm()`.
6. Membuka halaman formulir melalui browser.

**Hasil Output:**

![SS03 - Form Input Mahasiswa](foto/SS03.png)

**Keterangan:** Tampilan menunjukkan formulir input mahasiswa yang dibuat menggunakan class Form. Formulir terdiri atas beberapa jenis input, seperti text, password, radio, select, checkbox, dan textarea.

### 5.5 Pemrosesan Form Menggunakan POST

Pada tahap ini dilakukan pengiriman dan pemrosesan data formulir menggunakan metode POST.

Langkah kerja:

1. Membuat halaman penerima data formulir.
2. Mengambil data menggunakan variabel `$_POST`.
3. Memeriksa data yang dikirim oleh pengguna.
4. Melakukan validasi terhadap field yang wajib diisi.
5. Mengolah data checkbox yang dapat menghasilkan beberapa pilihan.
6. Menampilkan kembali data yang diterima menggunakan `htmlspecialchars()`.
7. Menguji pengiriman formulir melalui browser.

**Hasil Output:**

![SS04 - Hasil Pemrosesan POST](foto/SS04.png)

**Keterangan:** Tampilan menunjukkan hasil pemrosesan data yang dikirim melalui metode POST. Data yang dimasukkan pada formulir diterima dan ditampilkan kembali pada halaman proses.

### 5.6 Pengujian Validasi Form

Pengujian dilakukan untuk memastikan sistem dapat memeriksa data yang dimasukkan pengguna.

Langkah kerja:

1. Membuka halaman formulir.
2. Mengosongkan salah satu field yang wajib diisi atau memasukkan data yang tidak sesuai.
3. Menekan tombol submit.
4. Memeriksa pesan validasi yang muncul.

**Hasil Output:**

![SS05 - Hasil Validasi Form](foto/SS05.png)

**Keterangan:** Tampilan menunjukkan hasil pengujian validasi formulir. Sistem memberikan pesan ketika data yang dimasukkan belum memenuhi ketentuan.

### 5.7 Membuat Database dan Tabel Users

Pada tahap ini dibuat database `latihan_oop` menggunakan phpMyAdmin.

Langkah kerja:

1. Membuka browser.
2. Mengakses `http://localhost/phpmyadmin`.
3. Membuat database dengan nama `latihan_oop`.
4. Membuat tabel bernama `users`.
5. Menambahkan kolom `id`, `nama`, dan `email`.
6. Mengatur kolom `id` sebagai primary key dan auto increment.
7. Memastikan tabel berhasil dibuat.

**Hasil Output:**

![SS06 - Database dan Tabel Users](foto/SS06.png)

**Keterangan:** Tampilan phpMyAdmin menunjukkan database `latihan_oop` dan tabel `users` yang digunakan untuk latihan pengelolaan data pengguna.

### 5.8 Konfigurasi dan Koneksi Database

Pada tahap ini dibuat konfigurasi database dan class Database untuk mengelola koneksi MySQL.

Langkah kerja:

1. Membuat file `config.php` pada folder utama proyek.
2. Mengisi konfigurasi host, username, password, dan nama database.
3. Membuat file `Database.php` di dalam folder `class`.
4. Membuat class `Database`.
5. Membuat constructor untuk menghubungkan PHP dengan MySQL menggunakan MySQLi.
6. Memeriksa status koneksi database.
7. Mengatur charset menjadi `utf8mb4`.
8. Membuat file pengujian koneksi database.
9. Membuka halaman pengujian melalui browser.

**Hasil Output:**

![SS07 - Koneksi Database Berhasil](foto/SS07.png)

**Keterangan:** Tampilan menunjukkan pesan bahwa koneksi database berhasil dilakukan. Hal ini menandakan aplikasi PHP dapat terhubung dengan database MySQL yang telah dikonfigurasi.

### 5.9 Menambahkan Data Users

Tahap berikutnya adalah melakukan penyimpanan data pengguna ke dalam tabel users.

Langkah kerja:

1. Membuat file `tambah_user.php`.
2. Memanggil class Database menggunakan `require_once`.
3. Membuat object Database.
4. Mengambil data nama dan email dari formulir.
5. Melakukan validasi data.
6. Menjalankan proses penyimpanan menggunakan method insert.
7. Memeriksa hasil penyimpanan melalui phpMyAdmin.

**Hasil Output:**

![SS08 - Data Users](foto/SS08.png)

**Keterangan:** Tampilan menunjukkan data pengguna yang berhasil tersimpan pada tabel `users` di database `latihan_oop`.

### 5.10 Membuat Aplikasi Modular

Pada tahap ini proyek disusun menggunakan struktur modular agar setiap bagian aplikasi memiliki fungsi yang terpisah.

Struktur utama terdiri atas:

- `class`: menyimpan class library.
- `module`: menyimpan halaman dan fitur aplikasi.
- `template`: menyimpan komponen tampilan bersama.
- `config.php`: menyimpan konfigurasi database.
- `index.php`: menjadi front controller.
- `.htaccess`: mengatur URL rewrite.

### 5.11 Membuat Modul Artikel

Modul artikel dibuat sebagai contoh penerapan struktur modular.

Langkah kerja:

1. Membuat folder `module/artikel`.
2. Membuat file `index.php` untuk halaman daftar artikel.
3. Membuat file `tambah.php` untuk halaman tambah artikel.
4. Membuat file `ubah.php` untuk halaman ubah artikel.
5. Menghubungkan halaman modul dengan template aplikasi.
6. Menguji halaman melalui browser.

**Hasil Output Daftar Artikel:**

![SS09 - Daftar Artikel](foto/SS09.png)

**Keterangan:** Tampilan menunjukkan halaman daftar artikel yang berada di dalam modul artikel.

**Hasil Output Tambah Artikel:**

![SS10 - Tambah Artikel](foto/SS10.png)

**Keterangan:** Tampilan menunjukkan halaman tambah artikel yang dapat diakses melalui struktur aplikasi modular.

### 5.12 Pengujian Halaman 404

Pengujian dilakukan untuk memastikan router dapat menangani alamat halaman yang tidak tersedia.

Langkah kerja:

1. Membuka aplikasi melalui browser.
2. Memasukkan alamat route yang tidak terdaftar.
3. Memeriksa respons aplikasi.
4. Memastikan sistem menampilkan pesan halaman tidak ditemukan.

**Hasil Output:**

![SS11 - Halaman 404](foto/SS11.png)

**Keterangan:** Tampilan menunjukkan pesan 404 ketika pengguna mengakses modul atau halaman yang tidak terdaftar pada router.

### 5.13 Integrasi Database Barang

Pada tahap ini proyek CRUD dari praktikum sebelumnya diintegrasikan ke dalam struktur modular.

Database yang digunakan untuk pengelolaan barang adalah `latihan1`.

Langkah kerja:

1. Memindahkan halaman CRUD ke dalam folder `module/barang`.
2. Membuat file `koneksi.php` pada folder barang.
3. Memanggil class Database menggunakan `require_once`.
4. Membuat object Database dengan nama database `latihan1`.
5. Menyiapkan method untuk membaca, menambah, mengubah, dan menghapus data barang.
6. Menguji koneksi database melalui halaman aplikasi.

**Hasil Output:**

![SS12 - Koneksi Database Barang](foto/SS12.png)

**Keterangan:** Tampilan menunjukkan hasil pengujian koneksi database pada modul barang. Modul ini menggunakan database `latihan1` yang berbeda dari database latihan users.

### 5.14 Menampilkan Data Barang

Pada tahap ini data barang ditampilkan menggunakan class Database.

Langkah kerja:

1. Membuka file `list.php` pada folder `module/barang`.
2. Memanggil file koneksi database.
3. Mengambil seluruh data barang menggunakan method `getAllBarang()`.
4. Menampilkan data dalam bentuk tabel.
5. Menampilkan informasi nama barang, kategori, harga beli, harga jual, dan stok.
6. Menyediakan tautan untuk menambah, mengubah, dan menghapus data.

**Hasil Output:**

![SS13 - Daftar Data Barang](foto/SS13.png)

**Keterangan:** Tampilan menunjukkan daftar barang yang diambil dari tabel `data_barang`. Data ditampilkan dalam bentuk tabel beserta informasi dan aksi pengelolaan barang.

### 5.15 Menambahkan Data Barang

Pada tahap ini dilakukan penambahan data barang ke dalam database.

Langkah kerja:

1. Membuka halaman tambah barang.
2. Mengisi nama barang.
3. Mengisi kategori barang.
4. Mengisi harga beli.
5. Mengisi harga jual.
6. Mengisi jumlah stok.
7. Mengunggah gambar jika diperlukan.
8. Menekan tombol simpan.
9. Memeriksa pesan keberhasilan penyimpanan.

**Hasil Output:**

![SS14 - Tambah Barang](foto/SS14.png)

**Keterangan:** Tampilan menunjukkan proses penambahan data barang dan pesan bahwa data berhasil disimpan ke database.

**Hasil Output Daftar Barang Setelah Penambahan:**

![SS15 - Daftar Barang Setelah Ditambahkan](foto/SS15.png)

**Keterangan:** Tampilan menunjukkan data barang yang telah ditambahkan muncul pada halaman daftar barang.

### 5.16 Mengubah Data Barang

Pada tahap ini dilakukan perubahan terhadap data barang yang sudah tersimpan.

Langkah kerja:

1. Membuka halaman daftar barang.
2. Memilih salah satu data barang.
3. Menekan tombol ubah.
4. Memeriksa data yang ditampilkan pada formulir.
5. Mengubah informasi barang yang diperlukan.
6. Menekan tombol simpan perubahan.
7. Memeriksa pesan keberhasilan pembaruan data.

**Hasil Output:**

![SS16 - Edit Data Barang](foto/SS16.png)

**Keterangan:** Tampilan menunjukkan proses perubahan data barang. Sistem menampilkan pesan bahwa data barang berhasil diperbarui.

### 5.17 Menghapus Data Barang

Pada tahap ini dilakukan penghapusan data barang dari database.

Langkah kerja:

1. Membuka halaman daftar barang.
2. Memilih barang yang akan dihapus.
3. Menekan tombol hapus.
4. Memeriksa halaman konfirmasi.
5. Mengonfirmasi penghapusan data.
6. Memeriksa pesan keberhasilan penghapusan.

**Hasil Output:**

![SS17 - Hapus Data Barang](foto/SS17.png)

**Keterangan:** Tampilan menunjukkan pesan bahwa data barang berhasil dihapus dari database.

### 5.18 Navigasi dan Routing Aplikasi

Pada tahap akhir dilakukan pengujian navigasi dan route aplikasi.

Langkah kerja:

1. Membuka halaman utama aplikasi.
2. Memeriksa menu Daftar Artikel.
3. Memeriksa menu Tambah Artikel.
4. Memeriksa menu Daftar Barang.
5. Memeriksa menu Tambah Barang.
6. Menguji route yang tidak terdaftar.
7. Memastikan aplikasi menampilkan halaman 404 untuk route yang tidak valid.

**Hasil Output:**

![SS18 - Navigasi dan Routing](foto/SS18.png)

**Keterangan:** Tampilan menunjukkan menu navigasi aplikasi yang memuat akses ke modul artikel dan barang serta hasil pengujian route yang tidak ditemukan.

## 6. Struktur Direktori Proyek

```text
lab10_php_oop/
│
├── .htaccess
├── index.php
├── config.php
│
├── class/
│   ├── Database.php
│   └── Form.php
│
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   │
│   └── barang/
│       ├── add.php
│       ├── cek_koneksi.php
│       ├── koneksi.php
│       ├── delete.php
│       ├── edit.php
│       └── list.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── foto/
│   ├── SS01.png
│   ├── SS02.png
│   ├── SS03.png
│   ├── SS04.png
│   ├── SS05.png
│   ├── SS06.png
│   ├── SS07.png
│   ├── SS08.png
│   ├── SS09.png
│   ├── SS10.png
│   ├── SS11.png
│   ├── SS12.png
│   ├── SS13.png
│   ├── SS14.png
│   ├── SS15.png
│   ├── SS16.png
│   ├── SS17.png
│   └── SS18.png
│
├── mobil.php
├── mahasiswa.php
├── form_input.php
├── proses_form.php
├── cek_database.php
└── tambah_user.php
```

## 7. Konfigurasi Database

### 7.1 Database latihan_oop

Database `latihan_oop` digunakan untuk latihan koneksi dan pengelolaan data pengguna.

Tabel yang digunakan adalah `users` dengan struktur:

| Nama Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT | Primary key, auto increment |
| nama | VARCHAR(100) | Nama pengguna |
| email | VARCHAR(120) | Email pengguna |

### 7.2 Database latihan1

Database `latihan1` digunakan untuk aplikasi CRUD barang dari praktikum sebelumnya.

Tabel yang digunakan adalah `data_barang`, dengan kolom:

- id_barang
- kategori
- nama
- gambar
- harga_beli
- harga_jual
- stok

## 8. Daftar Route Aplikasi

| Route | Fungsi |
|---|---|
| `/lab10_php_oop/barang/list` | Menampilkan daftar barang |
| `/lab10_php_oop/barang/add` | Menambahkan barang |
| `/lab10_php_oop/barang/edit?id=ID` | Mengubah barang |
| `/lab10_php_oop/barang/delete?id=ID` | Menghapus barang |
| `/lab10_php_oop/barang/cek_koneksi` | Menguji koneksi database barang |

**Catatan:** Pada file `index.php` dalam arsip proyek yang diperiksa, whitelist route barang sudah terdaftar. Route artikel belum tercantum pada whitelist versi tersebut meskipun tautan artikel terdapat pada sidebar dan dokumentasi screenshot.

## 9. Kendala dan Solusi

1. **Class tidak ditemukan**

   Penyebab: file class belum dimuat atau path tidak sesuai.

   Solusi: menggunakan `require_once` dan `__DIR__` untuk memastikan lokasi file benar.

2. **Koneksi database gagal**

   Penyebab: konfigurasi database tidak sesuai atau service MySQL belum aktif.

   Solusi: memeriksa XAMPP dan konfigurasi pada `config.php`.

3. **Tabel atau kolom tidak ditemukan**

   Penyebab: nama tabel atau kolom pada query tidak sesuai dengan database.

   Solusi: memeriksa struktur tabel melalui phpMyAdmin.

4. **Data tidak tersimpan**

   Penyebab: validasi gagal atau query tidak berhasil dijalankan.

   Solusi: memeriksa data POST dan proses penyimpanan.

5. **Route tidak ditemukan**

   Penyebab: route belum dimasukkan ke dalam whitelist.

   Solusi: memeriksa daftar route pada `index.php`.

6. **CSS tidak tampil**

   Penyebab: file CSS tidak tersedia pada arsip proyek atau path aset tidak sesuai.

   Solusi: menyesuaikan path stylesheet atau menjalankan aplikasi tanpa styling tambahan.

## 10. Kesimpulan

Praktikum 10 memberikan pemahaman mengenai penerapan konsep Object-Oriented Programming pada PHP, mulai dari class dan object hingga pembuatan class library Form dan Database.

Praktikum juga menghasilkan aplikasi dengan struktur modular yang memisahkan class, module, template, dan konfigurasi. Selain itu, integrasi CRUD barang menunjukkan penerapan class Database dalam proses menampilkan, menambah, mengubah, dan menghapus data.

Melalui kegiatan ini, konsep OOP, pengelolaan database, modularisasi, dan routing dapat diterapkan dalam pengembangan aplikasi web menggunakan PHP.

## 11. Pertanyaan Pemahaman

### 1. Jelaskan perbedaan class dan object dengan contoh.

Class merupakan cetak biru yang digunakan untuk membuat object. Object merupakan hasil instansiasi dari sebuah class. Contohnya, Mobil merupakan class, sedangkan `$mobilA = new Mobil()` merupakan object.

### 2. Apa fungsi constructor dan kapan __construct() dijalankan?

Constructor berfungsi untuk menginisialisasi object, seperti memberikan nilai awal pada property. Method `__construct()` dijalankan secara otomatis ketika object dibuat menggunakan operator `new`.

### 3. Jelaskan perbedaan public, private, dan protected.

- Public dapat diakses dari luar maupun dalam class.
- Private hanya dapat diakses dari dalam class yang mendefinisikannya.
- Protected dapat diakses oleh class itu sendiri dan class turunannya.

### 4. Apa fungsi $this di dalam method class?

`$this` digunakan untuk merujuk pada object yang sedang menjalankan method. Variabel ini memungkinkan method mengakses property dan method milik object tersebut.

### 5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?

Class library hanya berisi definisi class dan method. Untuk menggunakannya, file harus dimuat menggunakan `include` atau `require`, kemudian dibuat object dan method dipanggil.

### 6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.

File Form.php dimuat menggunakan `require_once`, kemudian object dibuat melalui constructor. Field ditambahkan menggunakan method `addField()`. Setelah seluruh field ditentukan, method `displayForm()` dipanggil untuk menghasilkan elemen HTML form.

### 7. Apa tanggung jawab class Database?

Class Database bertanggung jawab mengelola koneksi ke database serta menyediakan method untuk menjalankan query dan operasi data seperti membaca, menambah, mengubah, dan menghapus data.

### 8. Mengapa konfigurasi koneksi dipisahkan dari class Database?

Pemisahan konfigurasi membuat pengaturan koneksi lebih mudah diubah tanpa harus mengubah logika class Database. Cara ini juga memudahkan penggunaan class pada beberapa modul.

### 9. Apa perbedaan module dan template?

Module berisi halaman atau fitur aplikasi, seperti daftar barang dan tambah barang. Template berisi komponen tampilan yang digunakan bersama, seperti header, sidebar, dan footer.

### 10. Apa fungsi index.php sebagai front controller?

`index.php` menjadi pintu masuk utama aplikasi. File ini membaca URL, menentukan route, memeriksa whitelist, dan memuat halaman modul yang sesuai.

### 11. Bagaimana .htaccess meneruskan URL ke index.php?

`.htaccess` menggunakan mod_rewrite untuk memeriksa URL. Jika URL bukan file atau direktori yang sudah tersedia, aturan RewriteRule meneruskan request ke `index.php` dengan menyertakan path URL.

### 12. Mengapa router perlu whitelist route?

Whitelist membatasi route yang boleh diakses melalui router. Dengan demikian, router tidak memuat file secara sembarangan berdasarkan input URL.

### 13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?

SQL injection merupakan serangan yang memanfaatkan input pengguna untuk memanipulasi query SQL. Prepared statement membantu mengurangi risiko tersebut dengan memisahkan perintah SQL dan nilai input melalui parameter terikat.

### 14. Jelaskan alur request browser hingga konten modul ditampilkan.

Browser mengirim request ke Apache. Jika URL perlu diproses oleh router, `.htaccess` meneruskannya ke `index.php`. Router membaca path dan memeriksa whitelist. Setelah route ditemukan, aplikasi memuat template header, menjalankan halaman modul, lalu memuat template footer. Hasil akhirnya dikirim kembali ke browser dalam bentuk HTML.

---

**Catatan Pemeriksaan Proyek:** README ini disusun berdasarkan struktur dan file proyek yang dikumpulkan. Pada ZIP yang diperiksa, route artikel belum terdaftar dalam whitelist `index.php`, file CSS belum disertakan, dan form CRUD barang masih menggunakan HTML langsung. Ketiga hal tersebut perlu disesuaikan apabila diwajibkan dalam penilaian integrasi utama.
