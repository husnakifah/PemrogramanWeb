# Week 14: Laporan PDF

## Nama Proyek
Daftar Siswa Kelas IX Jurusan Rekayasa Perangkat Lunak

## Deskripsi
Aplikasi PHP dan MySQL yang menampilkan daftar siswa kelas IX jurusan RPL di halaman web dan membuat versi PDF-nya dengan library FPDF.

## Tujuan
1. Mengambil data dari database untuk kebutuhan laporan.
2. Membuat dokumen PDF berisi tabel secara otomatis.
3. Menyediakan laporan yang siap dilihat, diunduh, dan dicetak.

## Fitur
- Tabel daftar siswa di halaman web.
- Tombol **Lihat PDF** untuk membuka laporan di browser.
- Tombol **Unduh PDF** untuk menyimpan `siswa-ix-rpl.pdf`.
- Judul dan kepala tabel berulang di setiap halaman, disertai nomor halaman.
- Jumlah siswa di akhir laporan.

## Ruang Lingkup

### Pengelolaan Data
| Kolom tabel `siswa` | Isi |
|---|---|
| `id` | nomor urut otomatis |
| `nis` | nomor induk siswa, tidak boleh sama |
| `nama` | nama siswa |
| `jk` | `L` atau `P` |
| `kelas` | contoh: `IX` |
| `jurusan` | contoh: `RPL` |
| `alamat` | alamat siswa |

Data awal adalah data contoh: 10 siswa RPL dan 1 siswa jurusan lain untuk menguji filter. Aplikasi ini belum punya form tambah data, jadi data diubah lewat phpMyAdmin.

### Logika Bisnis
- Hanya siswa dengan `kelas = 'IX'` dan `jurusan = 'RPL'` yang ditampilkan.
- Data diurutkan menurut nama.
- Web dan PDF memakai fungsi yang sama (`siswa_rpl()`), sehingga isinya konsisten.

### Autentikasi dan Keamanan
- Belum ada login, sehingga laporan bisa dibuka siapa saja yang mengakses aplikasi.
- Aplikasi hanya membaca data dan tidak menerima input untuk query.
- Data di halaman web di-escape sebelum ditampilkan.

### API
Tidak memakai API eksternal. PDF dibuat di server oleh FPDF.

## Format Laporan
| Bagian | Keterangan |
|---|---|
| Kertas | A4 tegak |
| Judul | DAFTAR SISWA KELAS IX JURUSAN REKAYASA PERANGKAT LUNAK |
| Kolom | No, NIS, Nama, L/P, Alamat |
| Penutup | jumlah siswa |
| Kaki halaman | nomor halaman |

## Struktur File
| File | Fungsi |
|---|---|
| `config.php` | judul laporan dan pengambilan data |
| `lib.php` | koneksi dan kerangka halaman |
| `index.php` | daftar siswa |
| `laporan.php` | pembuat PDF |
| `fpdf/` | library FPDF dan lisensinya |

## Cara Menjalankan
1. Salin folder `week-14` ke `htdocs`, lalu nyalakan Apache dan MySQL.
2. Impor `database.sql` lewat phpMyAdmin (membuat database `pweb14`).
3. Buka `http://localhost/week-14/`.

## Screenshot
![Daftar siswa](screenshots/daftar.png)
![PDF](screenshots/pdf.png)
