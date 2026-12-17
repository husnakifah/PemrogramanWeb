# Week 9: Pendaftaran Siswa Baru (PHP dan MySQL)

Aplikasi web untuk mendaftarkan calon siswa dan mengelola datanya.

![Formulir pendaftaran](screenshots/form-daftar.png)

## Fitur
- Pendaftar mengisi formulir, mengunggah berkas (PDF/JPG/PNG, maks 2 MB), lalu melihat bukti pendaftaran yang bisa dicetak.
- Admin dapat melihat, mencari, mengubah, menghapus, mencetak data, dan mengunduh berkas.

## Keamanan dasar
- Query memakai prepared statement (PDO) dan output di-escape.
- Form dilindungi token CSRF.
- Password admin disimpan sebagai hash.
- Berkas unggahan dicek tipenya dan diberi nama acak.

## Cara menjalankan (XAMPP)
1. Salin folder `week-9` ke `htdocs`, lalu nyalakan Apache dan MySQL.
2. Impor `database.sql` lewat phpMyAdmin.
3. Buka `http://localhost/week-9/`.
4. Login admin: `admin` / `admin123` (khusus latihan).

## Struktur file
| File | Fungsi |
|---|---|
| `config.php` | koneksi database dan fungsi bantu |
| `partials.php` | header, footer, dan form |
| `index.php` | beranda dan jumlah pendaftar |
| `form-daftar.php`, `proses-pendaftaran.php` | pendaftaran |
| `list-siswa.php` | daftar dan pencarian |
| `form-edit.php`, `proses-edit.php` | ubah data |
| `hapus.php`, `download.php`, `cetak.php` | hapus, unduh berkas, cetak bukti |
| `login.php`, `logout.php` | akses admin |
