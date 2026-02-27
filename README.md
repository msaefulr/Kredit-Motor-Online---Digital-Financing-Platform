# Kredit Motor Online - Digital Financing Platform

Aplikasi sistem informasi kredit motor berbasis web yang dirancang untuk menyederhanakan proses pembiayaan kendaraan secara digital, aman, dan transparan. Dibangun menggunakan **Laravel 12** dengan arsitektur modern dan antarmuka pengguna (UI) yang bersih.

## 🚀 Fitur Utama
- **Landing Page Premium**: Antarmuka responsif dengan alur kerja yang jelas.
- **Workflow Peran (RBAC)**:
    - **Master Admin**: Kelola data motor, tenor, asuransi, dan akses user.
    - **Nasabah**: Ajukan kredit online, pantau status, dan kelola angsuran.
    - **Marketing**: Verifikasi dokumen pengajuan nasabah secara real-time.
    - **CEO**: Dashboard Business Intelligence untuk memantau performa penjualan.
- **Digital Vault**: Sistem pengunggahan dokumen aman (KTP, KK, Slip Gaji).
- **Fintech UI Component**: Menggunakan sistem komponen Blade untuk konsistensi desain.

---

## 🛠️ Tech Stack
- **Framework**: [Laravel 12](https://laravel.com)
- **Styling**: [Tailwind CSS](https://tailwindcss.com)
- **Interactvity**: [Alpine.js](https://alpinejs.dev)
- **Database**: MySQL / MariaDB

---

## 📥 Cara Menjalankan Project

### 1. Persiapan Environment
Cloning project dan masuk ke direktori:
```bash
git clone <url-repository>
cd kredit-motor-online
```

Salin file `.env` dan atur konfigurasi database Anda:
```bash
cp .env.example .env
```

### 2. Instalasi Dependency
Instal library PHP (Composer) dan JavaScript (NPM):
```bash
composer install
npm install
```

### 3. Setup Database
Buat database baru di MySQL, lalu jalankan migrasi dan seeding data awal:
```bash
php artisan key:generate
php artisan migrate:fresh --seed
```

### 4. Jalankan Aplikasi
Jalankan server Laravel dan server Vite (untuk kompilasi CSS/JS):
```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

---

## 🔑 Akun Akses Default
Setelah menjalankan seeder, Anda dapat masuk menggunakan akun berikut:
- **Role**: Master Admin
- **Email**: `masteradmin@kreditmotor.test`
- **Password**: `password123`

*(Akun role lain dapat dibuat melalui menu Manajemen User di panel Master Admin)*

---

## 📈 Alur Kerja (Business Workflow)

1. **Registrasi**: Nasabah baru melakukan pendaftaran akun.
2. **Pengajuan Kredit**: Nasabah memilih unit motor, menentukan tenor (cicilan), dan mengunggah dokumen wajib (Digital Vault). Pada tahap ini Nasabah dapat memasukkan **Kode Undangan** jika ada.
3. **Verifikasi Marketing**: Tim Pemasaran menerima notifikasi, meninjau dokumen, dan memperbarui status pengajuan (**Menunggu** → **Diproses** → **Diterima/Ditolak**).
4. **Manajemen Kontrak**: Jika diterima, sistem akan membuat jadwal angsuran dan nasabah dapat memantau sisa kredit di dashboard mereka.
5. **Monitoring CEO**: Pemilik perusahaan dapat memantau total volume penjualan dan rasio nasabah secara real-time.

---

## 🎨 Design Guide
- **Warna Utama**: Putih Bersih (#FFFFFF), Abu-abu Soft (#F9FAFB), Hitam Pekat (#000000).
- **Warna Aksen**: Emerald Green (Sukses), Rose Red (Bahaya/Error).
- **Tipografi**: Plus Jakarta Sans (Modern & Profesional).
- **Border**: `rounded-2xl` (Halus & Modern).

---
© {{ date('Y') }} Kredit Motor Online. All Rights Reserved.
