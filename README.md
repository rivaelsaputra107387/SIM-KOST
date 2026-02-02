<h1 align="center">
  <br>
  SIM Kost & Kontrakan
  <br>
</h1>

<h4 align="center">Sistem Informasi Manajemen Persewaan Kost dan Rumah Kontrakan Berbasis Web</h4>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-red.svg" alt="Laravel 11">
  <img src="https://img.shields.io/badge/PHP-^8.2-blue.svg" alt="PHP 8.2">
  <img src="https://img.shields.io/badge/Bootstrap-4.6-purple.svg" alt="Bootstrap 4">
  <img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License MIT">
</p>

<p align="center">
  <a href="#fitur-utama">Fitur Utama</a> •
  <a href="#tech-stack">Tech Stack</a> •
  <a href="#prerequisites">Prerequisites</a> •
  <a href="#setup-guide">Setup Guide</a> •
  <a href="#kontribusi">Kontribusi</a>
</p>

---

## Tentang Projek
**SIM Kost & Kontrakan** adalah platform manajemen penyewaan properti yang dirancang untuk memudahkan pemilik kost atau kontrakan dalam mengelola data properti, pemesanan, hingga pembayaran secara digital. Dilengkapi dengan integrasi payment gateway dan sistem laporan yang komprehensif.

## Fitur Utama
- 🏠 **Manajemen Properti**: Kelola detail properti, galeri foto, fasilitas, dan status ketersediaan.
- 📅 **Sistem Booking**: Proses pemesanan yang mudah bagi pengguna dengan pengecekan ketersediaan otomatis.
- 💳 **Integrasi Midtrans**: Pembayaran aman dan otomatis menggunakan Payment Gateway Midtrans.
- 📊 **Dashboard User & Admin**: Tampilan dashboard yang intuitif untuk memantau aktivitas penyewaan.
- 📑 **Laporan PDF**: Generate invoice dan laporan penyewaan dalam format PDF.
- 🔔 **Notifikasi Real-time**: Pemberitahuan otomatis untuk status booking dan pembayaran.
- 💾 **Sistem Backup**: Fitur backup database dan file berkala untuk keamanan data.

## Tech Stack
- **Framework:** [Laravel 11.x](https://laravel.com/)
- **Frontend:** [Bootstrap 4.6](https://getbootstrap.com) (Azia Dashboard Template)
- **Database:** MySQL / MariaDB
- **Payment Gateway:** [Midtrans PHP SDK](https://github.com/Midtrans/midtrans-php)
- **Tooling:** Vite, Composer, NPM

## Prerequisites
- PHP ^8.2
- Composer ^2.x
- Node.js & NPM
- MySQL Server

## Setup Guide

### 1. Persiapan Local
```bash
# Clone project
git clone https://github.com/rivaelsaputra107387/sim-kost-kontrakan.git

# Masuk ke direktori
cd sim-kost-kontrakan

# Install dependencies
composer install
npm install
```

### 2. Konfigurasi Environment
Salin file `.env.example` menjadi `.env` dan sesuaikan kredensial database & Midtrans:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_kost_kontrakan
DB_USERNAME=root
DB_PASSWORD=

MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
```

### 3. Inisialisasi Aplikasi
```bash
# Generate App Key
php artisan key:generate

# Link Storage
php artisan storage:link

# Migrate & Seed Database
php artisan migrate --seed
```

### 4. Menjalankan Aplikasi
```bash
# Terminal 1: PHP Server
php artisan serve

# Terminal 2: Vite Dev Server
npm run dev
```

---

## Lisensi
Projek ini dilisensikan di bawah [Lisensi MIT](LICENSE).

## Kontak
**Rivael Saputra** - [rivaelsaputra107387](https://github.com/rivaelsaputra107387)
