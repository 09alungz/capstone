# Toko Amira - Sistem POS & Inventory

Sistem Point of Sale (POS) dan Manajemen Inventory untuk Toko Amira, dibangun dengan Laravel dan Tailwind CSS.

## Fitur

- **Dashboard** - Ringkasan penjualan harian, transaksi, dan stok menipis
- **Kasir / POS** - Sistem kasir untuk transaksi penjualan dengan keranjang belanja
- **Inventory** - Manajemen stok dan pemantauan inventory
- **Produk** - Katalog produk dengan informasi harga dan margin
- **Laporan** - Grafik penjualan dan analisis performa

## Instalasi

### Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL / MariaDB (atau SQLite)

### Langkah Instalasi

1. **Clone repository atau extract folder**
   ```bash
   cd toko-amira-laravel
   ```

2. **Install dependencies PHP**
   ```bash
   composer install
   ```

3. **Install dependencies JavaScript**
   ```bash
   npm install
   ```

4. **Copy file environment**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Konfigurasi database**
   
   Edit file `.env` dan sesuaikan konfigurasi database:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=toko_amira
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. **Jalankan migrasi (opsional - jika ada)**
   ```bash
   php artisan migrate
   ```

8. **Build assets**
   ```bash
   npm run build
   ```

9. **Jalankan server development**
   ```bash
   php artisan serve
   ```

10. **Buka browser dan akses**
    ```
    http://localhost:8000
    ```

## Development

Untuk development, jalankan dua terminal:

**Terminal 1 - Laravel Server:**
```bash
php artisan serve
```

**Terminal 2 - Vite (Hot Reload):**
```bash
npm run dev
```

## Struktur Proyek

```
toko-amira-laravel/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── Controller.php
│           ├── DashboardController.php
│           ├── InventoryController.php
│           ├── POSController.php
│           ├── ProductController.php
│           └── ReportController.php
├── config/
│   ├── app.php
│   └── database.php
├── public/
│   └── index.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── dashboard.blade.php
│       ├── inventory.blade.php
│       ├── pos.blade.php
│       ├── products.blade.php
│       └── reports.blade.php
├── routes/
│   ├── web.php
│   └── api.php
├── .env.example
├── composer.json
├── package.json
├── tailwind.config.js
├── vite.config.js
└── README.md
```

## Teknologi

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + Tailwind CSS
- **Icons**: Lucide Icons
- **Charts**: Chart.js
- **Build Tool**: Vite

## Lisensi

MIT License
