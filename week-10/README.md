# Spesifikasi Proyek Website

## Nama Proyek
PPDB Online: Sistem Penerimaan Peserta Didik Baru untuk SMK

## Deskripsi
Website untuk pendaftaran siswa baru secara daring. Calon siswa mengisi data, mengunggah berkas, membayar biaya pendaftaran, dan memantau hasil seleksi. Panitia memverifikasi dan mengelola data.

## Tujuan
1. Mengurangi antrean dan penggunaan formulir kertas.
2. Menyimpan data pendaftar secara terpusat dan rapi.
3. Mempercepat verifikasi, pembayaran, dan pengumuman.

## Fitur
| Pengguna | Front End | Back End |
|---|---|---|
| Calon siswa | formulir, unggah berkas, cek status, cetak bukti | simpan data, buat nomor pendaftaran, buat tagihan |
| Panitia | dasbor, daftar dan pencarian | verifikasi berkas, seleksi, laporan PDF |
| Admin | pengaturan jurusan dan akun | manajemen user, kuota, log aktivitas |

## Ruang Lingkup

### Pengelolaan Data
- Entitas: `users`, `jurusan`, `pendaftar`, `berkas`, `pembayaran`.
- Operasi CRUD, pencarian, filter, dan ekspor laporan.
- Backup database harian.

### Logika Bisnis
- Satu NISN hanya boleh mendaftar sekali.
- Pendaftaran hanya diterima pada periode gelombang yang aktif.
- Alur status: `menunggu pembayaran` → `dibayar` → `terverifikasi` → `diterima` / `cadangan` / `ditolak`.
- Peringkat seleksi dihitung dari nilai, dibatasi kuota jurusan.

### Autentikasi dan Keamanan
- Login berbasis session dengan level admin, panitia, dan pendaftar.
- Password di-hash, query memakai prepared statement, output di-escape.
- Token CSRF, validasi unggahan, pembatasan percobaan login, dan HTTPS.

### API
- **Payment Gateway** (contoh: Midtrans atau Xendit, mode sandbox): server membuat transaksi, pendaftar membayar di halaman gateway, gateway mengirim notifikasi (webhook), server memeriksa tanda tangan lalu memperbarui status.
- Kunci API disimpan di server, tidak di kode front end.
- Endpoint internal: `GET /api/jurusan`, `GET /api/status`, `POST /api/pembayaran/notifikasi`.

## Rancangan Teknologi
HTML, CSS, JavaScript (front end); PHP dan MySQL (back end); Apache.

## Rencana Implementasi
| Minggu | Kegiatan | Hasil |
|---|---|---|
| 1 | Analisis kebutuhan, ERD, wireframe | dokumen rancangan |
| 2 | Database dan CRUD pendaftaran | data tersimpan |
| 3 | Login, level pengguna, unggah berkas | akses aman |
| 4 | Integrasi payment gateway (sandbox) | pembayaran otomatis |
| 5 | Verifikasi, seleksi, laporan PDF | alur panitia lengkap |
| 6 | Pengujian, perbaikan, deployment | versi siap pakai |

## Cara menjalankan
1. Salin folder `week-10` ke `htdocs`, nyalakan Apache dan MySQL.
2. Impor `database.sql` lewat phpMyAdmin (membuat database `pweb10`).
3. Buka `http://localhost/week-10/`.

## Screenshot
![daftar](screenshots/daftar.png)
![list](screenshots/list.png)
