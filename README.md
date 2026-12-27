# Resiku — Bank Sampah Digital

Resiku adalah aplikasi bank sampah digital bertema **Empowering Innovation Through Technology** dengan subtema **Lingkungan & Keberlanjutan**. Pengguna dapat menyetor sampah, mengumpulkan poin, mengikuti event komunitas, lalu menukarkan poin atau membeli produk olahan sampah (furnitur, dekorasi, dan kerajinan daur ulang) dengan uang.

## Fitur Utama

- **Setor Sampah** — pengguna mengajukan jenis sampah dan perkiraan berat; admin memverifikasi berat aktual dan poin otomatis masuk.
- **Penukaran Poin** — pengguna menukar poin dengan produk; admin menyetujui (stok berkurang) atau menolak (poin dikembalikan).
- **Pembelian dengan Uang** — checkout produk dengan Transfer Bank, QRIS, atau bayar di tempat, dilengkapi halaman instruksi pembayaran dan verifikasi oleh admin.
- **Event Komunitas** — admin membuat event dengan gambar, pengguna mendaftar, dan poin diberikan saat kehadiran dicatat admin.
- **Dashboard & Riwayat** — ringkasan statistik, mutasi poin, papan peringkat, dan riwayat transaksi.
- **Panel Admin** — kelola kategori sampah, katalog produk (upload gambar), pesanan, event, dan pengguna.
- **Desain** — Editorial Warm SaaS (kanvas krem, aksen hijau hutan & kuning mentega, Montserrat + Inter, ikon SVG lokal).

## Akun Demo

| Peran   | Email              | Kata Sandi |
| ------- | ------------------ | ---------- |
| Admin   | `admin@resiku.id`  | `password` |
| Pengguna| `budi@resiku.id`   | `password` |

Pengguna demo lain: `siti@resiku.id`, `andi@resiku.id`, `dewi@resiku.id`, `rina@resiku.id`, `agus@resiku.id` (semua dengan kata sandi `password`).

## Teknologi

- PHP 8.5, Laravel 13, SQLite
- Blade, Tailwind CSS 4, Vite 8
- Ikon SVG lokal di `public/assets/icons` (sumber: Font Awesome Free SVG, CC BY 4.0) — dirender inline via komponen `<x-icon>`
- Pest untuk pengujian

## Menjalankan Aplikasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Buka `http://localhost:8000`.

> Gambar demo produk dan event tersimpan di `public/uploads/`. Gambar yang diunggah admin melalui panel disimpan di folder yang sama (disk `uploads`).

## Menjalankan Test

```bash
php artisan test
```

## Struktur Singkat

- `app/Http/Controllers/User` — fitur sisi pengguna.
- `app/Http/Controllers/Admin` — fitur panel administrator.
- `app/Services/PointService.php` — pencatatan poin terpusat (credit/debit dengan row lock).
- `app/Enums` — status & tipe yang digunakan pada deposit, penukaran, pembelian, event, dan poin.
- `database/seeders` — seeder terpisah per domain (user, kategori, produk, event, aktivitas demo).
- `resources/views` — layout, komponen Blade, dan halaman pengguna/admin.
