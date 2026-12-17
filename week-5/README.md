# Week 5: CSS pada Student Management Dashboard

Dashboard sederhana untuk mengelola data mahasiswa. Fokus latihannya adalah penataan tampilan dengan CSS.

![Dashboard mahasiswa](screenshots/dashboard.png)

## Fitur
- Kartu ringkasan: total mahasiswa, rata-rata IPK, dan jumlah mahasiswa aktif.
- Form tambah data (NRP 10 digit, nama, program studi, IPK, status).
- Tabel data dengan tombol ubah dan hapus, serta pencarian nama atau NRP.
- NRP ganda ditolak.
- Data tersimpan di `localStorage` browser.

## Penerapan CSS
- **CSS variables** untuk warna, sehingga tema mudah diganti.
- **Grid** untuk tata letak sidebar dan konten, kartu ringkasan, serta form.
- **Flexbox** dan `position: sticky` untuk sidebar.
- **Pseudo-class** `:hover`, `:focus-visible`, dan `:nth-child(even)` pada menu, input, dan tabel.
- **Media query** (lebar maksimal 720px): sidebar berpindah ke atas.

## Cara menjalankan
Buka `index.html` di browser.

## Struktur
- `index.html`: kerangka halaman
- `style.css`: seluruh gaya tampilan
- `app.js`: pengelolaan data
