<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-red?logo=laravel" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-%3E%3D8.2-777BB4?logo=php" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3-38BDF8?logo=tailwindcss" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/license-MIT-blue" alt="MIT License">
</p>

# 💰 Aplikasi Penggajian Karyawan

Sistem penggajian karyawan berbasis web yang dibangun dengan **Laravel 12**. Aplikasi ini mengelola seluruh siklus penggajian — mulai dari data karyawan, absensi, cuti, tunjangan & potongan, hingga generate payroll, slip gaji (PDF), dan pengiriman email — dengan **3 level peran (role)**: Admin, HRD, dan Karyawan.

---

## ✨ Fitur Utama

| Modul | Deskripsi |
| --- | --- |
| 🔐 **Autentikasi & Role** | Login, register, reset password, verifikasi email, dan otorisasi berbasis peran (Admin / HRD / Karyawan) |
| 📊 **Dashboard per Role** | Statistik ringkas yang berbeda untuk Admin, HRD, dan Karyawan |
| 🏢 **Departemen & Jabatan** | Manajemen data departemen dan jabatan/posisi |
| 👥 **Karyawan** | CRUD data karyawan, **import dari Excel**, serta **export Excel & PDF** |
| ⏱ **Absensi** | Check-in / check-out karyawan, absensi cepat oleh Admin/HRD, riwayat absensi per karyawan |
| 🏖 **Cuti** | Pengajuan cuti oleh karyawan serta alur **approve / reject** oleh Admin/HRD |
| 💸 **Tunjangan & Potongan** | Master data tunjangan dan potongan yang aktif dipakai dalam perhitungan gaji |
| 🧾 **Payroll** | Generate payroll bulanan per karyawan, ubah status menjadi *paid*, kirim notifikasi email |
| 📄 **Slip Gaji** | Slip gaji per karyawan dalam bentuk **PDF**, unduh massal, kirim via email (perorangan / bulk) |
| 📈 **Laporan** | Laporan karyawan, absensi, dan payroll dengan **export Excel** |
| 🔔 **Notifikasi** | Notifikasi in-app (absensi diperbarui, dsb.) + notifikasi email |
| 📧 **Email** | Notifikasi cuti, payroll dibayar, dan slip gaji melalui mail |

## 📸 Tangkapan Layar

| | |
|:---:|:---:|
| **Dashboard Admin** | **Data Karyawan** |
| ![Dashboard Admin](screenshots/dashboard.png) | ![Data Karyawan](screenshots/employees.png) |
| **Data Absensi** | **Data Penggajian** |
| ![Data Absensi](screenshots/attendance.png) | ![Data Penggajian](screenshots/payroll.png) |
| **Slip Gaji** | |
| ![Slip Gaji](screenshots/salary-slips.png) | |

## 🛠 Teknologi

- **Laravel 12** — PHP `^8.2`
- **MySQL** (Laragon) — database
- **Blade + Tailwind CSS** — antarmuka
- **Vite** — build asset
- **barryvdh/laravel-dompdf** — pembuatan PDF (slip gaji & laporan)
- **maatwebsite/excel** — import/export Excel
- **Laravel Breeze** — scaffolding autentikasi

## 👥 Role & Akun Demo

Setelah menjalankan seeder, tersedia akun demo berikut (password: `password`):

| Role | Email | Password |
| --- | --- | --- |
| 🛡 **Admin** | `admin@payroll.com` | `password` |
| 👔 **HRD** | `hrd@payroll.com` | `password` |
| 🧑‍💼 **Karyawan** | `budi@payroll.com` | `password` |
| 👩‍💼 **Karyawan** | `siti@payroll.com` | `password` |

## 📋 Persyaratan

- Laragon (sudah termasuk PHP `>= 8.2` dan MySQL)
- Composer
- Node.js & npm
- MySQL (klik **Start All** di Laragon)

## 🚀 Instalasi (Laragon / Windows)

```bash
# 1. Clone repository ke folder www Laragon
git clone https://github.com/Nabhan23/Penggajian.git
cd Penggajian

# 2. Install dependency PHP
composer install

# 3. Buat file konfigurasi dari template
copy .env.example .env
# atau di Linux/Mac: cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Konfigurasi database di file .env
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=payroll_db
#    DB_USERNAME=root
#    DB_PASSWORD=

# 6. Buat database "payroll_db" (menu Database di Laragon), lalu jalankan migrasi + seeder
php artisan migrate --seed

# 7. Install & build asset frontend
npm install
npm run build
# atau gunakan npm run dev selama pengembangan

# 8. Jalankan server
php artisan serve
```

Akses aplikasi di **http://127.0.0.1:8000** dan login menggunakan akun demo di atas.

> 💡 Di Laragon, folder proyek biasanya ada di `C:\laragon\www\Penggajian`. Anda juga bisa klik kanan ikon Laragon → **www** → pilih proyek, lalu buka `http://penggajian.test` tanpa `php artisan serve`.

> 💡 Jika antrian email (queue) digunakan, jalankan juga `php artisan queue:listen` pada terminal terpisah.

## ✉️ Konfigurasi Email (Opsional)

Untuk mengirim notifikasi email (slip gaji, payroll, cuti), isi pengaturan SMTP di file `.env`:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=emailanda@gmail.com
MAIL_PASSWORD=app_password_anda
MAIL_FROM_ADDRESS="emailanda@gmail.com"
MAIL_FROM_NAME="PayrollPro"
```

## 🔧 Perintah Bantuan

| Perintah | Fungsi |
| --- | --- |
| `php artisan employees:backfill` | Membuat record karyawan untuk user yang belum memiliki data karyawan |
| `php artisan notifications:cleanup --days=30` | Menghapus notifikasi lama yang sudah dibaca (default 30 hari) |
| `php artisan test` | Menjalankan seluruh test otomatis |

## 📂 Struktur Direktori

```
app/
├── Console/Commands/      # Perintah artisan khusus (backfill, cleanup)
├── Exports/               # Export Excel (karyawan, absensi, payroll)
├── Http/Controllers/      # Controller aplikasi (termasuk peran admin/hrd/employee)
├── Imports/               # Import karyawan dari Excel
├── Mail/                  # Mailable (leave notification, payroll paid, slip gaji)
└── Models/                # Model Eloquent

database/
├── migrations/            # Skema database
└── seeders/               # Seeder (role, departemen, jabatan, akun demo, dll)

resources/views/           # Template Blade (dashboard, modul, email, PDF)
routes/web.php             # Definisi route & middleware peran
```

## 📄 Lisensi

Proyek ini dirilis di bawah lisensi **MIT**.
