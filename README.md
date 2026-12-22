# Learn Filament — Aplikasi Kasir & Inventaris Sederhana

Aplikasi manajemen toko/kasir berbasis **Laravel 13** dan **Filament v5**. Dibuat untuk mempelajari pembuatan panel admin modern: CRUD kategori, barang, transaksi penjualan dengan keranjang, dan manajemen pengguna.

## ✨ Fitur

- **Kelola Kategori** — tambah, ubah, hapus kategori barang.
- **Kelola Barang (Items)** — nama, kategori, harga, stok/qty, dan ikon barang.
- **Transaksi Penjualan (POS)** — form transaksi dengan keranjang (repeater): pilih barang, atur jumlah, subtotal otomatis, total belanja, jumlah bayar, dan kembalian otomatis.
- **Riwayat Transaksi** — daftar transaksi beserta detail item yang terjual.
- **Kelola Pengguna** — manajemen user admin melalui panel Filament.

## 🧰 Teknologi

- PHP 8.3+ & Laravel 13
- Filament v5 (admin panel)
- MySQL
- Tailwind CSS (via Vite)
- Laravel Boost (AI development tooling, opsional)

## 🗂️ Struktur Penting

```
app/
├── Filament/Resources/
│   ├── Categories/      # CRUD kategori
│   ├── Items/           # CRUD barang
│   ├── Transactions/    # Form & tabel transaksi (POS)
│   └── Users/           # Manajemen pengguna
└── Models/              # Category, Item, Transaction, TransactionDetail, User
database/migrations/     # Skema categories, items, transactions, transaction_details
```

## 🚀 Cara Menjalankan

```bash
git clone https://github.com/rawidya/Learn_filament.git
cd Learn_filament

composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan database di `.env` (default MySQL, database `laraval`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laraval
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan migrasi, buat akun admin, dan build asset:

```bash
php artisan migrate
php artisan make:filament-user
npm install
npm run build

php artisan serve
```

Buka panel admin di `http://localhost:8000/admin`.

## 📄 Lisensi

Dibuat untuk pembelajaran Laravel & Filament.
