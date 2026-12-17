# Week 6: Latihan JavaScript

Empat latihan untuk membuat halaman interaktif dengan JavaScript. Tiap latihan dijalankan dengan membuka `index.html` di foldernya.

## Latihan 1: Registrasi dengan rekomendasi nama
![Form registrasi](screenshots/latihan-1.png)

- Saat nama diketik, muncul maksimal 6 rekomendasi yang cocok dengan awal nama depan atau belakang.
- Rekomendasi dipilih dengan klik, atau tombol panah dan Enter. Escape menutup daftar.
- Pilihan dosen mengikuti mata kuliah yang dipilih (nama dosen masih data contoh).
- NIM harus 8 sampai 12 digit. Hasil registrasi tampil di bawah form.

## Latihan 2: Pencarian kode pos Indonesia
![Pencarian kode pos](screenshots/latihan-2.png)

- Pilih provinsi, kabupaten/kota, lalu kecamatan.
- Hasilnya berupa kode pos tiap desa/kelurahan, informasi daerah, zona waktu, dan tautan peta.
- Data dimuat per provinsi dari folder `latihan-2/data`, sehingga tidak perlu server.
- Sumber data: [sooluh/kodepos](https://github.com/sooluh/kodepos) (Apache 2.0).

## Latihan 3: Validasi form
![Validasi form](screenshots/latihan-3.png)

- Referensi: [JavaScript Latihan 1](https://codestudio80.blogspot.com/2026/04/javascript-latihan-1.html).
- Memeriksa nama, alamat, format email, password (minimal 8 karakter, huruf dan angka), mata kuliah, perguruan tinggi, dan persetujuan.
- Pesan galat tampil di bawah kolom yang salah, dan kursor diarahkan ke kolom salah pertama.

## Latihan 4: Dropdown dinamis
![Dropdown dinamis](screenshots/latihan-4.png)

- Pilihan departemen mengikuti fakultas, dan mata kuliah mengikuti departemen.
- Mata kuliah baru bisa ditambahkan ke departemen terpilih. Tambahan ini hilang saat halaman dimuat ulang.
