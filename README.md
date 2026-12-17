# Dokumentasi Aplikasi Perpustakaan

**Nama Aplikasi:** Perpustakaan
**Teknologi:** Laravel 13, MySQL, Blade, Tailwind CSS (Breeze)
**Dibuat oleh:**:
VINCENT WINSEN TRIJUNIUS - 2802394696
DEVANO CARLO - 2802420750

---

## 1. Deskripsi Aplikasi

Aplikasi Perpustakaan adalah aplikasi web untuk mengelola data buku, kategori, penerbit, dan anggota perpustakaan. Aplikasi ini juga mencatat transaksi peminjaman dan pengembalian buku secara otomatis, termasuk pengurangan dan penambahan stok buku.

Aplikasi memiliki dua jenis pengguna:
- **Admin**, yang mengelola seluruh data perpustakaan.
- **Anggota**, yang dapat mencari buku, meminjam buku, dan melihat riwayat pinjamannya sendiri.

Aplikasi mendukung dua bahasa, yaitu **Bahasa Indonesia** dan **Bahasa Inggris**, dan dapat diakses dari perangkat desktop maupun mobile.

![](./photos/indo.png)
![](./photos/english.png)

*Gambar 1. Halaman depan aplikasi*

---

## 2. Fitur Utama

| No | Fitur | Keterangan | Akses |
|----|-------|------------|-------|
| 1 | Autentikasi | Daftar, masuk, dan keluar dari aplikasi | Semua pengguna |
| 2 | Manajemen Buku (CRUD) | Tambah, lihat, ubah, dan hapus data buku | Admin |
| 3 | Manajemen Kategori (CRUD) | Kelola kategori buku | Admin |
| 4 | Manajemen Penerbit (CRUD) | Kelola data penerbit | Admin |
| 5 | Manajemen Anggota (CRUD) | Kelola data anggota perpustakaan | Admin |
| 6 | Transaksi Peminjaman | Meminjam buku dengan batas waktu 7 hari | Anggota |
| 7 | Transaksi Pengembalian | Mencatat pengembalian buku dan menambah stok | Admin |
| 8 | Katalog Buku | Mencari dan menyaring buku berdasarkan judul, penulis, dan kategori | Anggota |
| 9 | Riwayat Pinjaman | Melihat daftar pinjaman dan status pengembalian | Anggota dan Admin |
| 10 | Multi Bahasa | Mengganti bahasa Indonesia dan Inggris | Semua pengguna |

---

## 3. Peran Pengguna

| Peran | Hak Akses |
|-------|-----------|
| **Admin** | Mengelola buku, kategori, penerbit, dan anggota. Melihat dan memproses pengembalian buku. |
| **Anggota** | Melihat katalog buku, meminjam buku, dan melihat riwayat pinjaman sendiri. |

Setiap pengguna hanya bisa membuka halaman sesuai perannya. Jika anggota mencoba membuka halaman admin, sistem akan menampilkan pesan "Anda tidak memiliki akses ke halaman ini" (403).

---

## 4. Panduan Instalasi

### 4.1 Persyaratan Sistem

- Ubuntu 22.04, 24.04, atau 26.04
- PHP 8.3 atau lebih baru, dengan ekstensi `mysql`, `mbstring`, `xml`, `curl`, `zip`, `bcmath`, dan `intl`
- Composer
- Node.js 20 atau lebih baru beserta npm
- MySQL 8

### 4.2 Langkah Instalasi

**1. Clone repository**

```bash
git clone https://github.com/USERNAME/perpustakaan-laravel.git
cd perpustakaan-laravel
```

**2. Install dependency PHP dan JavaScript**

```bash
composer install
npm install
```

**3. Siapkan file environment**

```bash
cp .env.example .env
php artisan key:generate
```

Lalu atur koneksi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=perpus
DB_PASSWORD=isi_password_kamu

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
```

**4. Buat database dan user MySQL**

```sql
CREATE DATABASE perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'perpus'@'localhost' IDENTIFIED BY 'isi_password_kamu';
GRANT ALL PRIVILEGES ON perpustakaan.* TO 'perpus'@'localhost';
FLUSH PRIVILEGES;
```

**5. Buat tabel dan data awal**

Gunakan salah satu cara berikut:

```bash
# Cara 1: migrasi dan seeder
php artisan migrate
php artisan db:seed --class=DemoSeeder

# Cara 2: impor file SQL
mysql -u perpus -p perpustakaan < database/export/perpustakaan.sql
```

**6. Build aset frontend**

```bash
npm run build
```

**7. Jalankan aplikasi**

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

### 4.3 Akun Demo

| Peran | Email | Password |
|-------|-------|----------|
| Admin | admin@perpus.test | password123 |
| Anggota | anggota1@perpus.test | password123 |

Ganti password akun demo sebelum aplikasi digunakan secara nyata.

---

## 5. Panduan Penggunaan

### 5.1 Masuk dan Daftar

1. Buka halaman utama, lalu klik **Masuk** atau **Daftar**.
2. Untuk akun baru, isi nama, email, dan password, lalu klik **Daftar**. Akun baru otomatis menjadi anggota.
3. Untuk masuk, isi email dan password, lalu klik **Masuk**.

![](./photos/register.png)
![](./photos/login.png)

*Gambar 2. Halaman masuk*

![](./photos/landing.png)

*Gambar 3. Halaman daftar*

### 5.2 Panduan Admin

Setelah masuk sebagai admin, menu utama tersedia di bagian atas halaman: **Buku**, **Kategori**, **Penerbit**, **Anggota**, dan **Peminjaman**.

#### a. Mengelola Buku

1. Klik menu **Buku**.
2. Untuk mencari buku, ketik judul, penulis, atau ISBN di kolom pencarian, lalu klik **Cari**. Untuk menyaring kategori, pilih kategori di dropdown.
3. Untuk menambah buku, klik **Tambah**, isi form (ISBN, judul, penulis, kategori, penerbit, tahun terbit, dan stok), lalu klik **Simpan**.
4. Untuk melihat detail buku dan riwayat peminjamannya, klik judul buku.
5. Untuk mengubah data, klik **Ubah**, perbarui data, lalu klik **Simpan**.
6. Untuk menghapus, klik **Hapus** lalu konfirmasi. Buku yang sedang dipinjam tidak dapat dihapus.

![](./photos/mengelola.png)

*Gambar 4. Halaman data buku*

![](./photos/mengelola.png)

*Gambar 5. Form tambah buku*

#### b. Mengelola Kategori dan Penerbit

1. Klik menu **Kategori** atau **Penerbit**.
2. Klik **Tambah** untuk menambah data baru, atau **Ubah** untuk mengedit.
3. Klik judul atau nama untuk melihat daftar buku yang terkait.
4. Kategori atau penerbit yang masih memiliki buku tidak dapat dihapus.

![](./photos/add.png)
*Gambar 6. Halaman data kategori*

![](./photos/category.png)

#### c. Mengelola Anggota

1. Klik menu **Anggota**.
2. Klik **Tambah** untuk mendaftarkan anggota baru. Isi nama, email, nomor HP, dan password.
3. Saat mengubah data anggota, kosongkan kolom password jika tidak ingin mengubahnya.
4. Klik nama anggota untuk melihat riwayat pinjamannya.
5. Anggota yang masih memiliki pinjaman aktif tidak dapat dihapus.

![](./photos/member.png)

*Gambar 7. Halaman data anggota*

#### d. Mengelola Peminjaman dan Pengembalian

1. Klik menu **Peminjaman**.
2. Gunakan filter di bagian atas untuk melihat: **Semua**, **Dipinjam**, **Terlambat**, atau **Dikembalikan**.
3. Untuk mencatat pengembalian buku, klik **Kembalikan** pada baris pinjaman yang bersangkutan. Stok buku akan bertambah otomatis.

![](./photos/status.png)

*Gambar 8. Halaman data peminjaman*

### 5.3 Panduan Anggota

Setelah masuk sebagai anggota, menu utama adalah **Katalog** dan **Pinjaman Saya**.

#### a. Mencari Buku

1. Klik menu **Katalog**.
2. Ketik judul atau penulis di kolom pencarian, atau pilih kategori.
3. Setiap buku menampilkan jumlah stok yang tersedia.

![](./photos/katalog-member.png)

*Gambar 9. Halaman katalog buku*

#### b. Meminjam Buku

1. Pada buku yang tersedia, klik **Pinjam**.
2. Buku akan tercatat sebagai pinjaman dengan jatuh tempo **7 hari** dari tanggal pinjam.
3. Jika stok habis, sistem menampilkan "Stok habis".
4. Anggota tidak bisa meminjam buku yang sama dua kali selama masih dipinjam. Tombol akan berubah menjadi "Sudah dipinjam".

#### c. Melihat Pinjaman Saya

1. Klik menu **Pinjaman Saya**.
2. Tabel menampilkan judul buku, tanggal pinjam, jatuh tempo, tanggal kembali, dan status.
3. Status yang mungkin muncul: **Dipinjam**, **Terlambat**, atau **Dikembalikan**.

![](./photos/loan-member.png)

*Gambar 10. Halaman pinjaman saya*

### 5.4 Mengganti Bahasa

Klik **ID** atau **EN** di kanan atas halaman. Seluruh tampilan aplikasi akan berganti bahasa dan pilihan tersimpan selama sesi masih aktif.

---

## 6. Hasil Evaluasi Pengguna

Aplikasi diuji oleh [jumlah] pengguna dengan latar belakang: [isi, misalnya mahasiswa, petugas perpustakaan].

| No | Pertanyaan | Rata-rata Nilai (1-5) |
|----|------------|-----------------------|
| 1 | Seberapa mudah mendaftar dan masuk ke aplikasi? | {insert nilai} |
| 2 | Seberapa mudah mencari buku? | {insert nilai} |
| 3 | Seberapa mudah meminjam buku? | {insert nilai} |
| 4 | Seberapa jelas informasi status pinjaman? | {insert nilai} |
| 5 | Seberapa baik tampilan di HP? | {insert nilai} |
| 6 | Seberapa mudah mengganti bahasa? | {insert nilai} |

**Saran dari pengguna:**
diisi nanti
- {insert saran 1}
- {insert saran 2}
- {insert saran 3}

**Perbaikan yang dilakukan setelah evaluasi:**

- {insert perbaikan 1}
- {insert perbaikan 2}

---

## 7. Batasan dan Pengembangan Lanjutan

- Denda keterlambatan belum tersedia.
- Notifikasi melalui email atau WhatsApp belum tersedia.
- Upload cover buku belum tersedia.
- Pengembangan lanjutan yang disarankan: denda otomatis, notifikasi pengingat jatuh tempo, dan laporan peminjaman.
