# PRD --- E-Reporting Kegiatan Harian SPPG Tegaldatar

Version: 1.0

> Dokumen ini disusun berdasarkan kebutuhan sistem pada laporan kerja
> praktik mengenai **Perancangan Aplikasi E-Reporting Kegiatan Harian
> Berbasis Web pada SPPG Tegaldatar Kecamatan Maniis**. Tujuannya adalah
> menjadi acuan implementasi yang jelas bagi AI Agent maupun developer.

------------------------------------------------------------------------

# 1. Product Overview

## Product Name

SPPG E-Reporting

## Product Vision

Membangun aplikasi web yang menggantikan proses pencatatan kegiatan
harian secara manual menjadi sistem digital yang terstruktur,
terdokumentasi, mudah dicari, mudah dimonitor, dan mampu menghasilkan
laporan otomatis.

## Platform

-   Responsive Web
-   Desktop
-   Tablet
-   Mobile Browser

## Tech Stack

### Backend

-   Laravel 12
-   PHP 8.3+

### Frontend

-   Blade
-   Tailwind CSS 4
-   Alpine.js

### Database

-   MySQL 8

### Authentication

-   Laravel Breeze

### Storage

-   Laravel Storage (Public Disk)

### Reporting

-   DomPDF
-   Laravel Excel

### Charts

-   Chart.js

------------------------------------------------------------------------

# 2. Goals

-   Digitalisasi pelaporan kegiatan.
-   Mengurangi pencatatan manual.
-   Mempermudah monitoring.
-   Mempermudah pencarian data.
-   Menyediakan laporan otomatis.
-   Menyimpan dokumentasi kegiatan.

------------------------------------------------------------------------

# 3. User Roles

## Admin

-   Kelola pengguna
-   Kelola kegiatan
-   Lihat seluruh laporan
-   Export PDF & Excel
-   Dashboard penuh

## Petugas

-   Login
-   Input kegiatan
-   Edit kegiatan milik sendiri
-   Upload dokumentasi
-   Melihat riwayat kegiatan

------------------------------------------------------------------------

# 4. Functional Requirements

## Authentication

### Login

Input: - Email - Password

Validasi: - Email wajib - Password wajib - Password terenkripsi -
Session login

### Logout

-   Menghapus session
-   Redirect ke halaman login

------------------------------------------------------------------------

# Dashboard

Widget: - Total kegiatan - Kegiatan hari ini - Kegiatan bulan ini -
Jumlah petugas - Grafik aktivitas bulanan - Aktivitas terbaru

------------------------------------------------------------------------

# User Management

Field: - Nama - Email - Password - Role - Status

Validasi: - Email unik - Password minimal 8 karakter

------------------------------------------------------------------------

# Activity Management

Field: - Judul - Deskripsi - Lokasi - Tanggal kegiatan - Kategori -
Status - Petugas - Dokumentasi

Kategori: - Produksi - Distribusi - Monitoring - Rapat - Kunjungan -
Lainnya

Status: - Draft - Published

Dokumentasi: - JPG - PNG - WEBP - Maksimal 10 foto - Maksimal 5 MB/foto

Operasi: - Create - Read - Update - Delete - Detail

------------------------------------------------------------------------

# Monitoring

Filter: - Tanggal - Bulan - Tahun - Petugas - Status - Kategori -
Keyword

Sorting: - Terbaru - Terlama

------------------------------------------------------------------------

# Reporting

Jenis: - Harian - Bulanan - Tahunan

Output: - PDF - Excel - Print

Isi: - Logo - Nama Instansi - Periode - Rekap jumlah kegiatan - Daftar
kegiatan - Dokumentasi

------------------------------------------------------------------------

# Search

Global Search: - Judul - Deskripsi - Lokasi - Petugas - Kategori

------------------------------------------------------------------------

# Notifications

-   Success
-   Error
-   Warning
-   Confirmation

------------------------------------------------------------------------

# 5. Database

## users

-   id
-   name
-   email
-   password
-   role
-   status
-   timestamps

## activities

-   id
-   title
-   description
-   location
-   activity_date
-   category
-   status
-   created_by
-   timestamps

## activity_images

-   id
-   activity_id
-   image
-   timestamps

Relationship:

User (1) ---- (N) Activities

Activities (1) ---- (N) Activity Images

------------------------------------------------------------------------

# 6. Pages

-   Login
-   Dashboard
-   Activity List
-   Create Activity
-   Edit Activity
-   Activity Detail
-   Users
-   Reports
-   Profile
-   Settings
-   403
-   404
-   500

------------------------------------------------------------------------

# 7. Permission Matrix

  Feature            Admin   Petugas
  ----------------- ------- ----------
  Login               ✅        ✅
  Dashboard           ✅        ✅
  CRUD Activity       ✅     ✅ (own)
  Delete Activity     ✅        ❌
  Export Report       ✅        ❌
  CRUD User           ✅        ❌

------------------------------------------------------------------------

# 8. Non Functional Requirements

## Performance

-   Response \< 300ms untuk query normal
-   Pagination pada seluruh tabel
-   Lazy loading gambar

## Security

-   CSRF Protection
-   Password Hashing
-   Authorization Policy
-   Server-side Validation

## Maintainability

-   Form Request Validation
-   Service Layer
-   Repository Pattern (opsional)
-   Clean Code

------------------------------------------------------------------------

# 9. REST API

Authentication

POST /login

POST /logout

Activities

GET /activities

POST /activities

GET /activities/{id}

PUT /activities/{id}

DELETE /activities/{id}

Users

GET /users

POST /users

PUT /users/{id}

DELETE /users/{id}

Reports

GET /reports

GET /reports/pdf

GET /reports/excel

------------------------------------------------------------------------

# 10. Acceptance Criteria

-   Semua form tervalidasi.
-   Upload dokumentasi berhasil.
-   Filter bekerja dengan benar.
-   Dashboard menampilkan data sesuai database.
-   PDF dapat dicetak.
-   Excel dapat diunduh.
-   Pagination berjalan.
-   Search berjalan.
-   Hak akses sesuai role.

------------------------------------------------------------------------

# 11. Future Roadmap

-   Approval Kepala SPPG
-   Audit Log
-   GPS Lokasi
-   QR Code
-   Digital Signature
-   WhatsApp Notification
-   Multi Instansi
-   Dark Mode
-   Progressive Web App
