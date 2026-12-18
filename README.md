# TriGear – Laravel

Website TriGear kamu (HTML/CSS/JS yang sudah jadi) + backend Laravel:

| Fitur | Halaman |
|---|---|
| Register, Login, Logout | `/register`, `/login`, menu nama user → Logout |
| Lihat produk | `/` (Latest Products) dan `/shop` (+ filter kategori & pencarian) |
| Keranjang belanja | tombol **Add to cart** → `/cart` (ubah jumlah / hapus) |
| Checkout & pembayaran | `/checkout` → `/orders/{id}/pay` |
| Riwayat transaksi | menu nama user → **My Orders** (`/orders`) |

`public/css/style.css`, `public/js/main.js`, dan semua gambar di `public/img` **tidak diubah** (identik dengan file aslimu).

## Cara pasang

Butuh: **PHP 8.2+**, **Composer**, **MySQL** (XAMPP / Laragon sudah cukup).

1. Buat project Laravel baru (disarankan Laravel 11 atau 12):

   ```bash
   composer create-project laravel/laravel trigear
   cd trigear
   ```

2. Salin isi folder zip ini ke dalam folder `trigear`, **timpa** file yang sudah ada:
   folder `app/`, `database/`, `public/`, `resources/`, `routes/`.

3. Buat database kosong bernama `trigear` di phpMyAdmin, lalu edit `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=trigear
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Buat tabel + isi data produk (15 produk dari shop.html) + akun demo:

   ```bash
   php artisan migrate --seed
   php artisan serve
   ```

5. Buka http://127.0.0.1:8000

Akun demo: **demo@trigear.com** / **password** (atau daftar akun baru lewat Register).

## Alur yang bisa dicoba

1. Buka `/shop`, klik **Add to cart** (kalau belum login, diarahkan ke Login).
2. Badge keranjang di navbar bertambah (angkanya dari database).
3. Buka `/cart` → ubah jumlah → **Proceed to checkout**.
4. Isi alamat, pilih metode bayar → **Place order & pay**.
5. Di halaman pembayaran klik **I have paid** → status jadi *Paid*.
6. Menu nama user → **My Orders** untuk melihat semua transaksi.

## Struktur database

`users` (bawaan Laravel) · `categories` · `products` · `cart_items` · `orders` · `order_items` · `contact_messages`

Form **Contact** juga sekarang tersimpan ke tabel `contact_messages`.

## Catatan penting

- **Pembayaran masih simulasi (demo).** Tombol "I have paid" langsung mengubah status jadi Paid.
  Untuk toko sungguhan, ganti dengan payment gateway (Midtrans / Xendit): status diubah oleh
  callback dari gateway, bukan oleh tombol. Logikanya ada di `OrderController@confirm`.
- Total belanja selalu dihitung ulang di server dari harga di database, bukan dari browser.
- Stok berkurang saat order dibuat dan dikembalikan kalau order dibatalkan.
- Deskripsi 10 produk masih teks contoh bawaan HTML-mu ("Short product description…").
  Ubah lewat phpMyAdmin atau di `database/seeders/CatalogSeeder.php`.
- Foto produk renang: simpan file di `public/img/products/` sesuai `README.txt`
  (kalau belum ada, otomatis memakai link cadangan seperti di HTML aslimu).
- Halaman yang ditambahkan (cart, checkout, orders, login, register) memakai bahasa Inggris
  supaya seragam dengan teks website-mu.
