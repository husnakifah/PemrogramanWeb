# Week 13: Manajemen User

## Nama Proyek
Sistem Login Multi Level dan Manajemen User

## Deskripsi
Aplikasi PHP dan MySQL dengan tiga level pengguna: admin, guru, dan siswa. Admin mengelola akun, dan setiap pengguna bisa mengganti password sendiri.

## Tujuan
1. Memahami autentikasi (memastikan siapa pengguna).
2. Memahami otorisasi (menentukan apa yang boleh dilakukan).
3. Menerapkan penyimpanan password yang aman.

## Fitur
| Fitur | Admin | Guru | Siswa |
|---|---|---|---|
| Login dan logout | ya | ya | ya |
| Beranda sesuai level | ya | ya | ya |
| Ganti password sendiri | ya | ya | ya |
| Tambah dan hapus user | ya | tidak | tidak |

## Ruang Lingkup

### Pengelolaan Data
| Kolom tabel `users` | Isi |
|---|---|
| `id` | nomor urut otomatis |
| `username` | maksimal 50 karakter, tidak boleh sama |
| `password` | hash bcrypt |
| `level` | `admin`, `guru`, atau `siswa` |

### Logika Bisnis
- Username yang sudah dipakai ditolak.
- Password baru minimal 8 karakter.
- Admin tidak bisa menghapus akunnya sendiri.
- Akun yang dihapus langsung dikeluarkan saat membuka halaman berikutnya.
- Ganti password mewajibkan password lama.

### Autentikasi dan Keamanan
- Password diverifikasi dengan `password_verify()`.
- ID session diperbarui setelah login.
- Halaman Kelola User diperiksa di server. Level selain admin mendapat HTTP 403, walaupun mengetik alamatnya langsung.
- Query memakai prepared statement, output username di-escape, dan form dilindungi token CSRF.
- Belum ada pembatasan percobaan login.

### API
Belum ada API. Pengembangan berikutnya bisa berupa login dengan akun Google (OAuth) atau reset password lewat email.

## Alur Login
1. Pengguna mengisi username dan password.
2. Server mencari akun dan mencocokkan hash password.
3. Jika cocok, data pengguna disimpan di session lalu diarahkan ke beranda.
4. Jika salah, muncul pesan yang sama untuk username maupun password.

## Rencana Implementasi
| Tahap | Kegiatan | Status |
|---|---|---|
| 1 | Tabel user dan akun awal | selesai dibuat |
| 2 | Login, logout, dan session | selesai dibuat |
| 3 | Hak akses dan kelola user | selesai dibuat |
| 4 | Pengujian hak akses tiap level | belum |
| 5 | Ubah level, reset password, halaman khusus guru dan siswa | rencana |

## Struktur File
| File | Fungsi |
|---|---|
| `config.php` | daftar level dan menu |
| `lib.php` | koneksi, pemeriksaan akses, dan CSRF |
| `login.php`, `logout.php` | masuk dan keluar |
| `index.php` | beranda |
| `users.php` | kelola user |
| `password.php` | ganti password |

## Cara Menjalankan
1. Salin folder `week-13` ke `htdocs`, lalu nyalakan Apache dan MySQL.
2. Impor `database.sql` lewat phpMyAdmin (membuat database `pweb13`).
3. Buka `http://localhost/week-13/`.

| Akun contoh | Password |
|---|---|
| `admin` | `admin123` |
| `guru` | `guru1234` |
| `siswa` | `siswa123` |

## Screenshot
![Beranda](screenshots/beranda.png)
![Kelola user](screenshots/users.png)
