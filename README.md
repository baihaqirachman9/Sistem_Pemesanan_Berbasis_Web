# Pempek86

Sistem pemesanan makanan fullstack Laravel 11 untuk UMKM Pempek 86 Bojonegoro.

## Stack

- Laravel 11, PHP 8.2+
- MySQL
- Blade
- Bootstrap 5
- CSS custom
- JavaScript fetch API
- Chart.js
- SweetAlert2
- Laravel Scheduler
- Laravel Events

## Akun Default

| Role | Email | Password |
| --- | --- | --- |
| Owner | owner@pempek86.com | password |
| Kasir | cashier@pempek86.com | password |

Customer bisa registrasi dari halaman `/register`.

## Cara Menjalankan di XAMPP / VSCode

1. Buka XAMPP, jalankan Apache dan MySQL.
2. Buat database MySQL bernama `pempek86` lewat phpMyAdmin.
3. Buka terminal di folder project:

```bash
cd Pempek86
```

4. Install dependency PHP jika folder `vendor` belum ada:

```bash
composer install
```

5. Salin `.env.example` menjadi `.env` jika belum ada, lalu pastikan bagian database seperti ini:

```env
APP_NAME=Pempek86
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pempek86
DB_USERNAME=root
DB_PASSWORD=
```

6. Generate key, migrate, seed, dan buat storage link:

```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
```

7. Jalankan server lokal:

```bash
php artisan serve
```

8. Buka:

```text
http://localhost:8000
```

## Scheduler Auto Cancel

Order `pending_payment` otomatis menjadi `cancelled` setelah 10 menit. Jalankan scheduler saat development:

```bash
php artisan schedule:work
```

Di hosting/production, arahkan cron ke:

```bash
php artisan schedule:run
```

## Fitur Inti

- Auth multi-role: customer, cashier, owner.
- Customer: menu, search/filter kategori, detail produk, cart, checkout QRIS, countdown 10 menit, upload bukti jpg/jpeg/png max 2MB, struk digital, riwayat, polling status.
- Kasir: dashboard, pesanan masuk, lihat bukti bayar, validasi/reject pembayaran, stok otomatis berkurang saat validasi, selesai order, riwayat harian, notifikasi polling order baru, activity log.
- Owner: analytics harian/mingguan/bulanan, grafik Chart.js, produk terlaris/kurang diminati, prediksi tren sederhana, rekomendasi otomatis, CRUD produk/kategori, stok, manajemen kasir, laporan filter tanggal, export CSV, print laporan, backup JSON, activity log.

## Catatan QRIS dan Upload

File QRIS demo ada di `public/images/qris-pempek86.svg`. Ganti file tersebut dengan QRIS resmi usaha bila sudah tersedia.

Upload bukti pembayaran dan gambar produk disimpan di disk `public`, sehingga `php artisan storage:link` wajib dijalankan.

Halaman Menu
<img width="1920" height="940" alt="Screenshot (892)" src="https://github.com/user-attachments/assets/e77b2d55-9ee8-4d00-bf47-ecd85de2c5c8" />

Halaman Pembayaran
<img width="1920" height="940" alt="Screenshot (894)" src="https://github.com/user-attachments/assets/774634b7-9a5a-4af9-a035-d36529ac7612" />

Halaman Dashboard Kasir
<img width="1920" height="942" alt="Screenshot (895)" src="https://github.com/user-attachments/assets/8a5945d7-b49b-4848-a29a-e369a8a7677d" />

Halaman Dashboard Owner
<img width="1920" height="942" alt="Screenshot (897)" src="https://github.com/user-attachments/assets/c7fbd509-088f-4281-8e8b-4d4ed8de6e73" />


