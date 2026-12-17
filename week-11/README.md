# Week 11: Studi Kasus LaundryCrafty

## Nama Proyek
LaundryCrafty: Sistem Manajemen Usaha Laundry Berbasis Web

## Deskripsi
Aplikasi PHP dan MySQL untuk mencatat pelanggan, jenis layanan, transaksi cucian, dan pendapatan usaha laundry. Kasir mencatat cucian yang masuk dan memperbarui statusnya, sedangkan admin juga mengatur layanan dan melihat laporan.

## Tujuan
1. Mengganti pencatatan manual dengan data yang tersimpan di database.
2. Menghitung total harga secara otomatis agar tidak salah hitung.
3. Memudahkan pemantauan status cucian dan pendapatan harian.

## Fitur
| Menu | Fungsi | Akses |
|---|---|---|
| Dasbor | jumlah cucian per status | admin, kasir |
| Transaksi | tambah transaksi, lihat daftar, ubah status | admin, kasir |
| Pelanggan | tambah, ubah, hapus pelanggan | admin, kasir |
| Layanan | tambah, ubah, hapus layanan dan harga per kg | admin |
| Laporan | jumlah transaksi dan pendapatan per tanggal | admin |

## Ruang Lingkup

### Pengelolaan Data
| Tabel | Isi | Relasi |
|---|---|---|
| `users` | username, hash password, level | tidak ada |
| `pelanggan` | nama, telepon, alamat | satu pelanggan punya banyak transaksi |
| `layanan` | nama, harga per kg | satu layanan dipakai banyak transaksi |
| `transaksi` | berat, total, status, tanggal | merujuk `pelanggan` dan `layanan` |

### Logika Bisnis
- Total dihitung di server: `berat x harga per kg`, lalu dibulatkan.
- Total disimpan di transaksi, sehingga perubahan harga tidak mengubah transaksi lama.
- Status bergerak satu arah: `Proses` → `Selesai` → `Diambil`.
- Pelanggan atau layanan yang sudah dipakai transaksi tidak bisa dihapus (foreign key).
- Laporan menghitung semua transaksi, apa pun statusnya. Aplikasi belum mencatat pembayaran.

### Autentikasi dan Keamanan
- Login berbasis session, ID session diperbarui setelah berhasil masuk.
- Password disimpan sebagai hash bcrypt.
- Halaman Layanan dan Laporan menolak kasir dengan HTTP 403.
- Query memakai prepared statement, output teks di-escape, dan form dilindungi token CSRF.
- Belum ada pembatasan percobaan login.

### API
Belum ada API. Pengembangan berikutnya bisa berupa payment gateway untuk pembayaran non-tunai dan notifikasi pesan saat cucian selesai.

## Rencana Implementasi
| Tahap | Kegiatan | Status |
|---|---|---|
| 1 | Rancangan database dan data awal | selesai dibuat |
| 2 | Login dan level pengguna | selesai dibuat |
| 3 | Data pelanggan dan layanan | selesai dibuat |
| 4 | Transaksi, status, dan laporan | selesai dibuat |
| 5 | Pengujian semua alur | belum |
| 6 | Pembayaran, cetak nota, dan grafik | rencana |

## Alur Penggunaan
1. Login sebagai admin atau kasir.
2. Tambahkan pelanggan di menu Pelanggan.
3. Buat transaksi: pilih pelanggan, layanan, dan isi berat.
4. Tekan **Lanjut** saat status cucian berubah.
5. Admin memeriksa pendapatan di menu Laporan.

## Struktur File
| File | Fungsi |
|---|---|
| `config.php` | nama database, menu, dan fungsi CRUD data master |
| `lib.php` | koneksi, keamanan, dan kerangka halaman |
| `login.php`, `logout.php` | masuk dan keluar |
| `index.php` | dasbor |
| `pelanggan.php`, `layanan.php` | data master |
| `transaksi.php`, `laporan.php` | transaksi dan laporan |
| `style.css`, `database.sql` | tampilan dan struktur database |

## Cara Menjalankan
1. Salin folder `week-11` ke `htdocs`, lalu nyalakan Apache dan MySQL.
2. Impor `database.sql` lewat phpMyAdmin (membuat database `pweb11`).
3. Buka `http://localhost/week-11/`.

| Akun contoh | Password |
|---|---|
| `admin` | `admin123` |
| `kasir` | `kasir123` |

## Screenshot
![Login](screenshots/login.png) 
![Transaksi](screenshots/transaksi.png) 
![Laporan](screenshots/laporan.png) 
