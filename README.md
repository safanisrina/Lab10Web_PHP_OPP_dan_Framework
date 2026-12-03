# Lab10Web – PHP OOP dan Framework Modular
Nama : Shafa Nisrina
kelas : I251D
nim : 312510360
mata pelajaran : pemrograman web 

## 1. Deskripsi Project

Lab10Web merupakan project praktikum Pemrograman Web 10 yang membahas penerapan Object-Oriented Programming (OOP) dan framework modular menggunakan PHP.

Project ini dikembangkan dari aplikasi CRUD data barang pada praktikum sebelumnya. Pengembangan dilakukan dengan menerapkan konsep class, object, class library, form dinamis, database, template, dan routing.

Aplikasi ini digunakan untuk mengelola data barang yang tersimpan pada database MySQL/MariaDB.

## 2. Tujuan Project

Tujuan pembuatan project ini adalah:

1. Memahami konsep dasar OOP pada PHP.
2. Membuat class dan object.
3. Menerapkan constructor, property, method, dan visibility.
4. Membuat class library Form dan Database.
5. Mengelola data menggunakan database.
6. Menerapkan template dan routing modular.
7. Mengembangkan aplikasi CRUD data barang.

## 3. Teknologi yang Digunakan

- PHP
- MySQL/MariaDB
- Apache
- XAMPP
- Visual Studio Code
- HTML
- CSS
- Git dan GitHub

## 4. Persyaratan Sistem

Untuk menjalankan project ini diperlukan:

1. Laptop atau komputer.
2. Sistem operasi Windows.
3. XAMPP.
4. PHP yang mendukung MySQLi.
5. MySQL atau MariaDB.
6. Web browser.
7. Visual Studio Code.

## 5. Struktur Folder Project

```text
Lab10Web/
├── .htaccess
├── index.php
├── config.php
├── README.md
├── class/
│   ├── Form.php
│   └── Database.php
├── module/
│   └── barang/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── assets/
│   └── css/
│       └── style.css
├── latihan/
│   ├── mobil.php
│   ├── mahasiswa.php
│   ├── produk.php
│   ├── form_input.php
│   └── test_database.php
├── screenshots/
│   ├── 01-struktur-folder.png
│   ├── 02-database.png
│   ├── 03-class-mobil.png
│   ├── 04-class-mahasiswa.png
│   ├── 05-class-produk.png
│   ├── 06-class-form.png
│   ├── 07-penggunaan-form.png
│   ├── 08-class-database.png
│   ├── 09-template.png
│   ├── 10-routing.png
│   ├── 11-data-barang.png
│   ├── 12-tambah-barang.png
│   ├── 13-ubah-barang.png
│   ├── 14-hapus-barang.png
│   └── 15-halaman-404.png
```

### Bukti Struktur Folder

![Struktur Folder Project](screenshots/struktur_folder.png)

## 6. Konfigurasi Database

Project ini menggunakan database `latihan1` dengan tabel data barang yang dikembangkan dari praktikum sebelumnya.

Tabel tersebut digunakan untuk menyimpan informasi barang, meliputi ID barang, nama, kategori, harga beli, harga jual, stok, dan gambar.

Konfigurasi database disimpan pada file `config.php`.

Pengaturan database lokal menggunakan host `localhost`, username `root`, dan password sesuai konfigurasi MySQL pada komputer.

### Bukti Database

![Database Project](screenshots/database.png)

## 7. Daftar Class dan Function

### A. Class Mobil

Class Mobil digunakan untuk mempelajari konsep property, constructor, method, visibility, dan object pada PHP.

![Latihan Class Mobil](screenshots/class_mobil.png)

### B. Class Mahasiswa

Class Mahasiswa digunakan untuk mengelola data mahasiswa, seperti NIM, nama, dan program studi.

![Latihan Class Mahasiswa 1 ](screenshots/class_mahasiswa1.png)
![Latihan Class Mahasiswa 2 ](screenshots/class_mahasiswa2.png)

### C. Class Produk

Class Produk digunakan untuk mengelola informasi produk, seperti kode produk, nama, harga, dan stok.

![Latihan Class Produk](screenshots/class_mahasiswa_produk.png)

### D. Class Form

Class Form digunakan untuk membuat elemen form secara dinamis, seperti text, password, textarea, select, radio, dan checkbox.

Penggunaan class ini membantu mempermudah pembuatan form tanpa harus menuliskan seluruh elemen HTML secara berulang.

![Class Form](screenshots/class_form.png)

### Bukti Penggunaan Form

![Penggunaan Form](screenshots/penggunaan_form.png)

### E. Class Database

Class Database digunakan untuk mengatur koneksi database dan menjalankan operasi pengelolaan data barang menggunakan MySQLi.

![Class Database](screenshots/class_database.png)

## 8. Template dan Routing

Aplikasi menggunakan sistem template yang terdiri dari header, sidebar, dan footer untuk menyusun tampilan halaman agar lebih terstruktur.

Routing dikelola melalui file `index.php` sebagai front controller. Daftar route menggunakan whitelist untuk membatasi halaman yang dapat diakses.

File `.htaccess` digunakan untuk meneruskan URL ke front controller melalui Apache dengan memanfaatkan fitur mod_rewrite.

### Bukti Template

![Template Aplikasi](screenshots/template.png)

### Bukti Routing

![Routing Aplikasi](screenshots/routing_index.png)

## 9. Daftar Route

| Route | Fungsi |
|---|---|
| `/` | Halaman utama aplikasi |
| `/barang/index` | Menampilkan data barang |
| `/barang/tambah` | Menambahkan data barang |
| `/barang/ubah?id=1` | Mengubah data barang berdasarkan ID |
| `/barang/hapus` | Menghapus data barang melalui POST |

Route yang tidak terdaftar akan menghasilkan halaman 404.

## 10. Hasil Pengujian Aplikasi

Pengujian dilakukan untuk memeriksa fungsi utama aplikasi dalam mengelola data barang.

### A. Pengujian Menampilkan Data

Pengujian dilakukan dengan membuka halaman data barang untuk memastikan data dari database dapat ditampilkan pada aplikasi.

![Halaman Data Barang](screenshots/data_barang.png)

### B. Pengujian Tambah Data

Pengujian dilakukan dengan mengisi form tambah barang dan menyimpan data ke dalam database.

![Halaman Tambah Barang](screenshots/tambah_barang.png)

### C. Pengujian Ubah Data

Pengujian dilakukan dengan mengubah informasi barang yang telah tersimpan pada database.

![Halaman Ubah Barang](screenshots/ubah_barang.png)

### D. Pengujian Hapus Data

Pengujian dilakukan dengan menghapus data barang melalui fitur hapus pada aplikasi.

![Pengujian Hapus Barang](screenshots/hapus_barang.png)

### E. Pengujian Halaman 404

Pengujian dilakukan dengan mengakses route yang tidak terdaftar untuk memastikan aplikasi menampilkan halaman 404.

![Halaman 404](screenshots/halaman_404.png)

## 11. Cara Menjalankan Project

1. Pastikan XAMPP sudah terpasang pada komputer.
2. Salin folder `Lab10Web` ke dalam direktori `htdocs`.
3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
4. Pastikan database dan tabel yang digunakan aplikasi sudah tersedia.
5. Sesuaikan konfigurasi database pada file `config.php`.
6. Pastikan modul Apache `mod_rewrite` aktif.
7. Buka web browser.
8. Akses alamat berikut:

   `http://localhost/Lab10Web/`

## 12. Kendala dan Solusi

Beberapa kendala yang dapat ditemukan selama pengerjaan project antara lain:

1. **Koneksi database gagal.**

   Solusi: Memeriksa konfigurasi host, username, password, nama database, dan memastikan MySQL dalam keadaan aktif.

2. **Class tidak ditemukan.**

   Solusi: Memeriksa lokasi file class dan penggunaan `require_once` pada file PHP.

3. **Halaman routing tidak dapat dibuka.**

   Solusi: Memeriksa daftar route, konfigurasi `.htaccess`, dan pengaturan `mod_rewrite` pada Apache.

4. **Data tidak berhasil disimpan.**

   Solusi: Memeriksa nama tabel, nama kolom, data yang dikirim melalui metode POST, dan query database.

5. **Tampilan CSS tidak muncul.**

   Solusi: Memeriksa lokasi file CSS dan alamat pemanggilan stylesheet pada template header.


## 13.  Pertanyaan Pemahaman

**1. Jelaskan perbedaan class dan object dengan contoh.**

Class merupakan cetak biru atau rancangan untuk membuat object, sedangkan object merupakan hasil dari class yang sudah dibuat. Contohnya, class `Mahasiswa` digunakan sebagai rancangan, kemudian `$mahasiswa1 = new Mahasiswa()` merupakan object yang dibuat dari class tersebut.

**2. Apa fungsi constructor dan kapan `__construct()` dijalankan?**

Constructor berfungsi untuk memberikan nilai awal pada property saat object dibuat. Method `__construct()` akan dijalankan secara otomatis ketika sebuah object dibuat menggunakan keyword `new`.

**3. Jelaskan perbedaan public, private, dan protected.**

- `public`: dapat diakses dari dalam maupun luar class.
- `private`: hanya dapat diakses dari dalam class itu sendiri.
- `protected`: dapat diakses dari class itu sendiri dan class turunannya.

**4. Apa fungsi `$this` di dalam method class?**

`$this` digunakan untuk merujuk pada object yang sedang digunakan. Dengan `$this`, kita dapat mengakses property maupun method milik object tersebut, misalnya `$this->nama`.

**5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**

Karena class library hanya berisi definisi class, property, dan method. Untuk menjalankannya, file class harus dipanggil menggunakan `require_once` atau `include`, kemudian dibuat object dan method-nya dipanggil.

**6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.**

Pertama, file `Form.php` dipanggil menggunakan `require_once`. Setelah itu, dibuat object dari class Form. Kemudian field ditambahkan menggunakan method `addField()`. Terakhir, method `displayForm()` dipanggil untuk menampilkan form pada halaman.

**7. Apa tanggung jawab class Database?**

Class Database bertanggung jawab mengatur koneksi ke database dan menjalankan operasi pengelolaan data, seperti mengambil, menambahkan, mengubah, dan menghapus data barang.

**8. Mengapa konfigurasi koneksi dipisahkan dari class Database?**

Agar pengaturan koneksi database lebih mudah dikelola dan tidak bercampur dengan proses pengolahan data. Jika terdapat perubahan host, username, password, atau nama database, pengaturan cukup diubah melalui file `config.php`.

**9. Apa perbedaan module dan template?**

Module berisi halaman atau fitur aplikasi, seperti daftar barang, tambah barang, ubah barang, dan hapus barang. Sementara itu, template berisi bagian tampilan yang digunakan bersama, seperti header, sidebar, dan footer.

**10. Apa fungsi index.php sebagai front controller?**

`index.php` berfungsi sebagai pintu masuk utama aplikasi. File ini menerima request, membaca URL, menentukan route yang sesuai, kemudian memanggil halaman module yang diminta.

**11. Bagaimana .htaccess meneruskan URL ke index.php?**

`.htaccess` menggunakan aturan URL rewrite dari Apache untuk meneruskan permintaan URL ke `index.php`. Dengan begitu, pengguna dapat mengakses halaman melalui URL yang lebih sederhana tanpa harus menuliskan nama file PHP secara langsung.

**12. Mengapa router perlu whitelist route?**

Whitelist route digunakan untuk membatasi halaman yang boleh diakses melalui router. Dengan demikian, pengguna tidak dapat sembarangan memanggil file atau halaman yang tidak terdaftar dalam aplikasi.

**13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?**

SQL injection merupakan serangan yang memanfaatkan input pengguna untuk memanipulasi perintah SQL. Prepared statement membantu mengurangi risiko tersebut dengan memisahkan perintah SQL dari nilai input yang dikirimkan pengguna.

**14. Jelaskan alur request browser hingga konten modul ditampilkan.**

Alur request dimulai ketika browser mengirim permintaan ke server. Apache memproses aturan `.htaccess`, kemudian meneruskan request ke `index.php`. Selanjutnya, router membaca URL dan menentukan module yang sesuai. Template menyiapkan tampilan halaman, kemudian module menjalankan fitur yang diminta. Setelah itu, hasilnya dikirim kembali ke browser untuk ditampilkan.

## 14. Kesimpulan

Melalui praktikum ini, konsep Object-Oriented Programming (OOP) dan framework modular pada PHP dapat diterapkan dalam pengembangan aplikasi pengelolaan data barang.

Penggunaan class, object, class library, database, template, dan routing membantu membuat aplikasi lebih terstruktur serta mudah dikembangkan.

Project ini juga memberikan pengalaman dalam mengintegrasikan materi OOP dengan aplikasi CRUD yang telah dibuat pada praktikum sebelumnya.
