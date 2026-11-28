# LAB 9 WEB - PHP MODULAR

## Deskripsi
Praktikum 9 membahas PHP Modular, yaitu teknik membagi program menjadi beberapa file berdasarkan fungsi dan tanggung jawabnya. Praktikum ini bertujuan membuat aplikasi PHP yang lebih terstruktur, mudah dikelola, dan dapat dikembangkan.

Materi yang dipelajari meliputi:
- Penggunaan `include`, `require`, `include_once`, dan `require_once`.
- Pembuatan template header dan footer.
- Pembuatan function PHP dengan parameter dan return.
- Penggunaan file helper untuk function umum.
- Pengaturan struktur direktori aplikasi.
- Penerapan routing menggunakan parameter URL.
- Penggunaan `.htaccess` untuk URL yang lebih ringkas.
- Integrasi modularisasi dengan aplikasi database/CRUD.

## Teknologi dan Perangkat
- PHP
- MySQL / MariaDB
- HTML dan CSS
- Apache Web Server
- XAMPP
- Visual Studio Code
- Web Browser

## Struktur Direktori

```text
Lab9Web/
├── index.php
├── config/
│   └── database.php
├── views/
│   ├── header.php
│   ├── footer.php
│   ├── dashboard.php
│   └── 404.php
├── helpers/
│   └── functions.php
├── modules/
│   ├── user/
│   │   ├── list.php
│   │   ├── add.php
│   │   ├── edit.php
│   │   └── delete.php
│   └── auth/
│       ├── login.php
│       └── logout.php
└── assets/
    ├── css/
    ├── js/
    └── images/
```


## Cara Menjalankan Project

1. Pastikan XAMPP sudah terinstal.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Simpan folder project ke dalam direktori `htdocs`.
4. Pastikan konfigurasi database sudah sesuai.
5. Buka browser.
6. Jalankan aplikasi melalui alamat:

```text
http://localhost/Lab9Web/
```

## Daftar Routing

| Halaman | URL |
|---|---|
| Dashboard | `index.php` |
| Daftar Pengguna | `index.php?page=user/list` |
| Tambah Pengguna | `index.php?page=user/add` |
| Ubah Pengguna | `index.php?page=user/edit` |
| Hapus Pengguna | `index.php?page=user/delete` |

## Materi Praktikum

### A. Identitas dan Capaian Praktikum
Memahami tujuan dan manfaat modularisasi program PHP.

### B. Pengantar Modularisasi
Mempelajari pemisahan program menjadi beberapa bagian agar lebih mudah dikelola dan digunakan kembali.

### C. Konsep Dasar Pemanggilan File PHP
Mempelajari perbedaan `include`, `require`, `include_once`, dan `require_once`.
1. Buat folder lab9_php_modular di dalam docroot web server.
2. Di dalam folder tersebut, buat file pesan.php yang mencetak teks sederhana.
3. Buat file uji-include.php dan panggil pesan.php menggunakan include.
4. Ubah nama pesan.php sementara, lalu amati pesan error dan apakah baris setelah pemanggilan dijalankan.
5. Ulangi percobaan menggunakan require. Catat perbedaannya.
<img width="959" height="500" alt="1 C 3  pesan php" src="https://github.com/user-attachments/assets/6c207dd9-d9af-41e7-9b01-db1db3a6a4f8" />
<img width="959" height="498" alt="2 C 3 no pesan php" src="https://github.com/user-attachments/assets/5efecd00-7f7c-4458-8c8a-9f4adde12184" />

### D. Membuat Template Layout
Membuat template header dan footer yang dapat digunakan bersama oleh beberapa halaman.
1. Struktur file awal
2. Membuat header.php
3. Membuat footer.php
4. Membuat halaman home.php
5. Membuat halaman about.php
6. Membuat style.css

# Analisis hasil
• Bagian mana yang digunakan bersama oleh semua halaman?

Bagian yang digunakan bersama oleh semua halaman adalah header.php dan footer.php. Header berisi judul dan navigasi,sedangkan footer berisi bagian penutup halaman.

• Apa yang terjadi jika teks navigasi diubah pada header.php?

Teks navigasi akan berubah pada semua halaman yang menggunakan header.php, sehingga tidak perlu mengubah satu per satu file halaman.

• Mengapa konten halaman tidak diletakkan seluruhnya di header.php?

Karena setiap halaman memiliki konten yang berbeda. Header hanya digunakan untuk bagian tampilan yang sama, sedangkan konten khusus ditulis pada file masing-masing halaman.

• Apa manfaat menggunakan require_once dibanding menyalin kode header ke setiap halaman?

require_once memungkinkan file header dipanggil dan digunakan kembali tanpa harus menyalin kode ke setiap halaman. Selain itu, mencegah file dimuat berulang kali sehingga kode lebih rapi dan mudah dikelola.
<img width="959" height="502" alt="2  D home php" src="https://github.com/user-attachments/assets/dca9711e-283e-4178-bcf6-fcaae33d4c00" />
<img width="959" height="499" alt="2  D about php" src="https://github.com/user-attachments/assets/f09a3e04-9685-46f0-ac13-bd9b6ffc4ce5" />

### E. Function pada PHP
Mempelajari function tanpa parameter, function dengan parameter, return, type declaration, dan nilai default.
Latihan function
1. Buat function konversiCelciusKeFahrenheit($c) yang mengembalikan hasil konversi.
2. Buat function tentukanStatusNilai($nilai) yang mengembalikan predikat berdasarkan rentang nilai yang Anda
tetapkan.
3. Buat function hitungTotal($harga, $jumlah) yang mengembalikan total belanja.
4. Pindahkan seluruh function ke file helpers.php dan panggil dari minimal dua halaman berbeda.
<img width="959" height="496" alt="3  E halaman 1" src="https://github.com/user-attachments/assets/50027988-ad85-43f6-b9d2-d73d01d6be58" />
<img width="959" height="500" alt="3  E halaman 2" src="https://github.com/user-attachments/assets/9d7a82dc-c197-4424-a3e2-e1aa78a601f4" />

### F. Menata Struktur Direktori
Mengelompokkan file konfigurasi, tampilan, helper, modul, dan aset sesuai tanggung jawabnya.
```text
Lab9Web/
├── index.php
├── config/
│   └── database.php
├── views/
│   ├── header.php
│   ├── footer.php
│   ├── dashboard.php
│   └── 404.php
├── helpers/
│   └── functions.php
├── modules/
│   ├── user/
│   │   ├── list.php
│   │   ├── add.php
│   │   ├── edit.php
│   │   └── delete.php
│   └── auth/
│       ├── login.php
│       └── logout.php
└── assets/
    ├── css/
    ├── js/
    └── images/
```
### G. Routing dengan Parameter URL
Membuat sistem routing menggunakan parameter `page` dan whitelist untuk membatasi halaman yang dapat diakses.
Menguji routing
1. Buka http://localhost/project/index.php dan pastikan dashboard tampil.
2. Buka index.php?page=user/list dan pastikan modul daftar pengguna tampil.
3. Buka index.php?page=user/add dan pastikan form tambah pengguna tampil.
4. Coba parameter page yang tidak terdaftar, misalnya page=admin/rahasia. Aplikasi harus menampilkan
halaman 404.
5. Coba parameter page kosong dan parameter yang tidak sesuai tipe. Pastikan aplikasi tetap menangani
permintaan dengan aman.
<img width="959" height="502" alt="G  index php" src="https://github.com/user-attachments/assets/9f90d8f5-ccea-41f9-a77e-452525a3db7c" />
<img width="959" height="501" alt="G  list php" src="https://github.com/user-attachments/assets/1041d783-0b09-46d9-ab20-d7bc98b3f4fe" />
<img width="959" height="502" alt="G  add php" src="https://github.com/user-attachments/assets/79b57ff4-5c85-4afb-8b63-1a114f6e4d61" />
<img width="959" height="500" alt="G  404 php" src="https://github.com/user-attachments/assets/91f75be2-b315-4412-8db1-76d8b6bda913" />
<img width="959" height="500" alt="G  no5" src="https://github.com/user-attachments/assets/93de0865-8bd5-4b6d-adfa-f113ae666705" />

### H. URL Ringkas dengan .htaccess
Menerapkan URL rewrite menggunakan Apache `mod_rewrite`.
```
RewriteEngine On

RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

RewriteRule ^(.+)$ index.php?page=$1 [QSA,L]
```
### I. Integrasi dengan Aplikasi Database
Menggabungkan modularisasi dan routing dengan aplikasi CRUD dari praktikum sebelumnya.
# Tahapan integrasi
1. Salin project database/CRUD praktikum sebelumnya sebagai project baru. Jangan mengubah salinan asli.
2. Buat direktori config, views, helpers, modules, dan assets.
3. Pindahkan konfigurasi koneksi database ke config/database.php. Muat file ini dengan require_once.
4. Pindahkan header, navigasi, dan footer ke views/header.php dan views/footer.php.
5. Pindahkan function umum (misalnya validasi dan format tampilan) ke helpers/functions.php.
6. Kelompokkan halaman CRUD pengguna ke modules/user/.
7. Buat index.php sebagai router dan daftarkan seluruh halaman yang boleh diakses.
8. Ubah tautan navigasi dan tautan aksi agar menggunakan pola index.php?page=....
9. Uji setiap fitur CRUD dan pastikan tampilan konsisten pada seluruh halaman.

Project ini merupakan pengembangan dari praktikum sebelumnya, yaitu aplikasi CRUD (Create, Read, Update, Delete) data barang menggunakan PHP dan MySQL. Pada praktikum ini, aplikasi dikembangkan dengan konsep modular agar kode program lebih terstruktur, mudah dikelola, dan mudah dikembangkan.
# Teknologi yang Digunakan

-PHP

-MySQL / MariaDB

-HTML

-CSS

-Apache (XAMPP)

```
project_baru_lab8/
├── .htaccess
├── index.php
├── assets/
│   └── style.css
├── config/
│   └── database.php
├── helpers/
│   └── functions.php
├── modules/
│   └── barang/
│       ├── list.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── views/
│   ├── header.php
│   ├── footer.php
│   └── 404.php
└── gambar/
    ├── hp_oppo.png  (hilang karna sudah di hapus saat uji)
    ├── hp_samsung.png
    ├──hp_xiaomi.png
    ├──INFINIX_Logo.jpg
    └── ASUS_Logo.png
```
# Fitur Aplikasi
1. Menampilkan data barang.
2. Menambahkan data barang.
3. Mengubah data barang.
4. Menghapus data barang.
5. Menampilkan gambar barang.
6. Menggunakan URL routing dengan .htaccess.
7. Menampilkan halaman 404 jika halaman tidak ditemukan.
8. Menggunakan helper untuk format rupiah dan keamanan output HTML.

# Cara Menjalankan Project
1. Pastikan XAMPP sudah terpasang.
2. Aktifkan Apache dan MySQL.
3. Simpan folder project di:
   C:\xampp\htdocs\project_baru_lab8
4. Buat atau impor database data_barang melalui phpMyAdmin.
5. Sesuaikan konfigurasi database pada config/database.php.
6. Buka browser dan akses:
   http://localhost/project_baru_lab8/

# Contoh URL
   Halaman                              URL
1.Data Barang                      /barang/list
2.Tambah Barang                    /barang/tambah
3.Ubah Barang                      /barang/ubah?id=1
4.Hapus Barang                     /barang/hapus?id=1
Angka 1 pada parameter id merupakan contoh ID barang yang harus disesuaikan dengan data di database.

### J. Latihan Terstruktur
Mengerjakan latihan template multi-halaman, library function, router aman, dan refactoring CRUD.
# Latihan 1 — Template multi-halaman
  Buat aplikasi dengan halaman Home, Profil, dan Kontak. Ketiganya harus menggunakan header dan footer yang
  sama.
    • Kriteria: tidak ada salinan kode header/footer pada file halaman; navigasi berfungsi; tampilan konsisten.
# Latihan 2 — Library function
  Buat file helpers/functions.php yang berisi minimal empat function: formatRupiah(), hitungDiskon(), validasiEmail(),
  dan ringkasTeks(). Gunakan function tersebut pada minimal dua halaman.
    • Kriteria: setiap function memiliki tujuan jelas, parameter sesuai, dan nilai return digunakan dengan benar.
# Latihan 3 — Router aman
  Kembangkan router dengan minimal lima rute. Tambahkan halaman 404 dan pastikan input URL tidak digunakan
  langsung sebagai path file.
    • Kriteria: rute valid dapat diakses, rute tidak dikenal menghasilkan status 404, dan struktur kode mudah dibaca.
# Latihan 4 — Refactoring CRUD
  Refactor aplikasi CRUD dari praktikum sebelumnya mengikuti struktur direktori pada bagian F. Semua halaman
  harus menggunakan template bersama dan dapat diakses melalui router.
    • Kriteria: operasi CRUD tetap berjalan, koneksi database hanya dikelola pada satu file konfigurasi, dan tautan
      antarhalaman menggunakan routing.

### L. Pertanyaan Pemahaman
1. Jelaskan pengertian modularisasi program dan minimal tiga manfaatnya.

Modularisasi program adalah teknik membagi program menjadi beberapa file kecil berdasarkan fungsi dan tanggung jawab masing-masing.

Manfaat modularisasi:
- Kode program lebih rapi dan terstruktur.
- Memudahkan perbaikan dan pemeliharaan program.
- Menghindari penulisan kode yang berulang.
- Memudahkan pengembangan aplikasi.
2. Apa perbedaan include dan require ketika file yang dipanggil tidak ditemukan?

include akan menampilkan peringatan (warning), tetapi program tetap dilanjutkan. Sedangkan require akan menghasilkan error fatal sehingga program dihentikan.

3. Mengapa require_once sesuai digunakan untuk memuat konfigurasi database?

Karena require_once memastikan file konfigurasi database hanya dimuat satu kali dan mencegah pemanggilan file yang sama secara berulang.

4. Jelaskan perbedaan parameter, argumen, dan nilai return pada function.
- Parameter adalah variabel yang ditentukan saat membuat function.
- Argumen adalah nilai yang dikirim ketika function dipanggil.
- Return adalah nilai yang dikembalikan oleh function kepada bagian program yang memanggilnya.
5. Mengapa header dan footer sebaiknya dipisahkan dari konten halaman?

Agar bagian tampilan yang digunakan bersama tidak perlu ditulis berulang kali. Selain itu, setiap halaman dapat memiliki konten yang berbeda tanpa mengubah header dan footer.

6. Apa fungsi index.php pada pola routing yang dipraktikkan?

index.php berfungsi sebagai pintu masuk utama aplikasi dan mengatur halaman atau modul yang akan ditampilkan berdasarkan parameter URL page.

7. Mengapa router sebaiknya menggunakan whitelist rute?

Karena whitelist membatasi halaman yang boleh diakses sehingga pengguna tidak dapat sembarangan memanggil file yang tidak terdaftar dalam aplikasi.

8. Apa risiko jika input page langsung digabungkan menjadi path file yang di-require?

Dapat menimbulkan celah keamanan seperti path traversal, sehingga pengguna berpotensi mengakses atau memanggil file yang tidak seharusnya.

9. Apa fungsi aturan RewriteCond dan RewriteRule pada .htaccess?
- RewriteCond digunakan untuk menentukan kondisi apakah file atau direktori yang diminta benar-benar tersedia.
- RewriteRule digunakan untuk mengarahkan URL ke index.php dengan parameter page sehingga URL menjadi lebih ringkas.
10. Sebutkan bagian aplikasi CRUD yang paling tepat dipindahkan ke config, views, helpers, dan modules.
- config: Menyimpan konfigurasi koneksi database.
- views: Menyimpan tampilan seperti header, footer, dan dashboard.
- helpers: Menyimpan function umum seperti validasi dan format data.
- modules: Menyimpan fitur CRUD seperti menampilkan, menambah, mengubah, dan menghapus data.

## Pengujian
Pengujian dilakukan untuk memastikan:
- Template header dan footer tampil konsisten.
- Function PHP dapat digunakan dengan benar.
- Routing dapat membuka halaman sesuai parameter URL.
- Halaman yang tidak terdaftar menampilkan error 404.
- URL kosong dan parameter yang tidak sesuai tipe ditangani dengan aman.
- Fitur CRUD tetap berjalan setelah proses modularisasi.
- URL rewrite berfungsi dengan baik jika menggunakan `.htaccess`.

## Kendala dan Penyelesaian
Beberapa kendala yang dapat ditemukan selama praktikum:
- **File tidak ditemukan:** Memeriksa lokasi file dan menggunakan `__DIR__` untuk menentukan path.
- **Function dideklarasikan berulang:** Menggunakan `require_once`.
- **CSS tidak tampil:** Memeriksa kembali lokasi dan URL file CSS.
- **Halaman 404:** Memeriksa parameter `page` dan daftar whitelist routing.
- **URL rewrite tidak bekerja:** Memastikan `mod_rewrite` dan `AllowOverride` sudah aktif serta konfigurasi `.htaccess` benar.

---

**Praktikum 9 - Pemrograman Web**  
