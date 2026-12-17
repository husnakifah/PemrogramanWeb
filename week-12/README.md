# Week 12: Back End Upload Pas Foto

## Nama Proyek
Upload Pas Foto 3x4 untuk Pendaftaran

## Deskripsi
Aplikasi PHP dan MySQL untuk mengunggah pas foto pendaftar. Server memeriksa file, memotongnya ke rasio 3x4, menyimpannya, lalu menampilkannya dalam daftar.

## Tujuan
1. Memahami proses upload file dengan PHP.
2. Memvalidasi file di sisi server, bukan hanya di browser.
3. Menghasilkan pas foto dengan ukuran yang seragam.

## Fitur
- Form nama dan pas foto, dengan pratinjau sebelum dikirim.
- Pemotongan otomatis dari bagian tengah ke ukuran 354x472 piksel.
- Daftar foto yang sudah diunggah.
- Hapus data beserta file fotonya.

## Ruang Lingkup

### Pengelolaan Data
| Kolom tabel `pendaftar` | Isi |
|---|---|
| `id` | nomor urut otomatis |
| `nama` | nama pendaftar, maksimal 80 karakter |
| `foto` | nama file foto |

File gambar disimpan di folder `uploads/`, sedangkan database hanya menyimpan nama filenya.

### Logika Bisnis
1. Ukuran file maksimal 2 MB.
2. Tipe gambar harus JPEG atau PNG, diperiksa dari isi file.
3. Dimensi minimal 300x400 piksel dan maksimal 25 megapiksel.
4. Foto dipotong di tengah, diubah ukurannya, lalu disimpan ulang sebagai JPEG kualitas 90.
5. Bagian transparan pada PNG diberi latar putih.

### Autentikasi dan Keamanan
- Nama file diacak, tidak memakai nama asli dari pengguna.
- Gambar diproses ulang, sehingga isi tambahan di dalam file tidak ikut tersimpan.
- Query memakai prepared statement, output di-escape, dan form dilindungi token CSRF.
- **Belum ada login.** Siapa pun yang membuka halaman bisa mengunggah, melihat, dan menghapus data, jadi jangan dipakai untuk foto asli di server publik.

### API
Tidak memakai API eksternal. Pratinjau di browser memakai `URL.createObjectURL`.

## Rencana Implementasi
| Tahap | Kegiatan | Status |
|---|---|---|
| 1 | Tabel pendaftar dan folder unggahan | selesai dibuat |
| 2 | Validasi dan pemrosesan gambar | selesai dibuat |
| 3 | Pratinjau, daftar, dan hapus | selesai dibuat |
| 4 | Pengujian berbagai jenis file | belum |
| 5 | Login panitia dan koreksi orientasi foto | rencana |

## Skenario Pengujian
| Masukan | Hasil yang diharapkan |
|---|---|
| JPG 600x800, di bawah 2 MB | tersimpan |
| File di atas 2 MB | ditolak |
| PDF atau file teks | ditolak |
| Gambar 200x200 | ditolak |
| Foto mendatar 1200x800 | dipotong di tengah menjadi 3x4 |

## Keterbatasan
Orientasi EXIF belum dibaca, sehingga sebagian foto dari ponsel bisa tampil miring.

## Struktur File
| File | Fungsi |
|---|---|
| `index.php` | form, pemrosesan foto, dan daftar |
| `config.php`, `lib.php` | konfigurasi, koneksi, dan keamanan |
| `style.css`, `database.sql` | tampilan dan struktur database |
| `uploads/` | tempat menyimpan foto |

## Cara Menjalankan
1. Salin folder `week-12` ke `htdocs`, lalu nyalakan Apache dan MySQL.
2. Aktifkan ekstensi GD (`extension=gd` di `php.ini`) bila belum aktif, lalu restart Apache.
3. Impor `database.sql` lewat phpMyAdmin (membuat database `pweb12`).
4. Buka `http://localhost/week-12/`.

## Screenshot
![Upload foto](screenshots/upload.png)
