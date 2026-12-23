# Milkkyy - Web Toko Susu Kambing

Web sederhana berbasis PHP MVC (kerangka yang sama dengan Project 7) dengan tema
toko susu kambing **Milkkyy**.

## Struktur

- `app/controllers`: menerima request dan mengatur proses.
- `app/models`: berkomunikasi dengan database.
- `app/views`: menampilkan halaman.
- `app/core`: router, controller dasar, dan model dasar.
- `layouts`: layout guest, dashboard, dan aset tampilan.

## Route utama

- `/` - beranda toko (katalog produk).
- `/auth/login` - halaman login.
- `/auth/logout` - keluar dari dashboard.
- `/dashboard` - ringkasan toko.
- `/produk` - CRUD produk susu.
- `/pelanggan` - CRUD pelanggan.
- `/supplier` - CRUD supplier (peternakan).
- `/user` - CRUD user.

## Menjalankan project

1. Taruh folder ini di `htdocs` dengan nama `milkkyy`.
2. Buat database `dbmilkkyy`.
3. Import `database.sql` (sudah berisi data contoh).
4. Jalankan `composer install` jika folder `vendor` belum tersedia.
5. Buka `http://localhost/milkkyy`.
6. Login dengan email `admin@milkkyy.com` dan password `admin`.

Jika nama folder atau database berbeda, ubah `URL` di `inc/config.php`
dan nama database di `app/core/Model.php`.
