# SPPG E-Reporting - Kegiatan Harian

Aplikasi web responsif untuk mencatat, mendokumentasikan, memonitor, dan merekap kegiatan harian operasional di SPPG Tegaldatar, Kecamatan Maniis. Menggantikan pencatatan manual menjadi sistem digital terintegrasi yang andal dengan dukungan grafik interaktif serta ekspor laporan PDF & Excel.

---

## Daftar Isi
1. [Prasyarat Sistem](#prasyarat-sistem)
2. [Langkah-Langkah Instalasi](#langkah-langkah-instalasi)
3. [Akun Login Demo](#akun-login-demo)
4. [Dokumentasi Diagram & PlantUML](#dokumentasi-diagram--plantuml)

---

## Prasyarat Sistem
Pastikan komputer Anda sudah terpasang perkakas berikut sebelum memulai instalasi:
* **PHP 8.3 / PHP 8.4**
* **Composer** (untuk PHP packages)
* **Node.js** (v20+) & **npm** (untuk build assets frontend)
* **MySQL / MariaDB** (atau **SQLite** sebagai opsi database lokal)

---

## Langkah-Langkah Instalasi

Ikuti langkah-langkah di bawah ini untuk mengunduh dan menjalankan aplikasi di komputer lokal Anda:

### 1. Kloning Repositori
Jalankan perintah clone di terminal Anda:
```bash
git clone https://github.com/asepwahyudi1/e-reporting.git
cd e-reporting
```

### 2. Instalasi Dependensi PHP & Frontend
Unduh semua library dependencies yang dibutuhkan aplikasi:
```bash
# Instal package PHP via Composer (termasuk Breeze, DomPDF, & Laravel Excel)
composer install

# Instal Node packages untuk aset CSS/JS
npm install
```

### 3. Konfigurasi Environment File
Salin file contoh konfigurasi `.env` bawaan:
```bash
cp .env.example .env
```
Buka file `.env` yang baru dibuat di editor teks Anda, dan sesuaikan pengaturan koneksi database Anda (misalnya jika menggunakan MySQL/MariaDB):
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_ereporting
DB_USERNAME=root
DB_PASSWORD=
```
*(Catatan: Jika Anda ingin menggunakan SQLite lokal tanpa menyalakan server MySQL, Anda cukup mengubah `DB_CONNECTION=sqlite` dan buat file kosong dengan perintah `touch database/database.sqlite`)*.

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Jalankan Migrasi & Database Seeder
Jalankan perintah migrasi tabel beserta seeder untuk mempopulasikan akun demo dan data sampel kegiatan:
```bash
php artisan migrate:fresh --seed
```

### 6. Hubungkan Folder File Upload (Storage Link)
Buat symlink agar foto dokumentasi kegiatan yang diupload petugas dapat diakses dari browser:
```bash
php artisan storage:link
```

### 7. Menjalankan Aplikasi
Buka dua tab terminal baru untuk menjalankan server lokal:
* **Tab 1: Menjalankan Server Laravel (PHP)**
  ```bash
  php artisan serve
  ```
* **Tab 2: Menjalankan Server Vite (Asset Compiler)**
  ```bash
  npm run dev
  ```
Aplikasi Anda kini dapat diakses melalui browser pada alamat **`http://localhost:8000`**.

---

## Akun Login Demo

Gunakan kredensial berikut untuk masuk ke sistem:

| Peran (Role) | Alamat Email | Kata Sandi | Status |
|---|---|---|---|
| **Admin SPPG** | `admin@sppg.com` | `password` | Aktif |
| **Petugas Lapangan** | `petugas@sppg.com` | `password` | Aktif |

---

## Dokumentasi Diagram & PlantUML

Semua diagram pemodelan sistem (UML) disimpan di dalam folder **`docs/diagram/`**:
* **Use Case Diagram:** `usecase.puml`
* **Activity Diagrams:** `activity-*.puml` (terpisah per use case)
* **Sequence Diagrams:** `sequence-*.puml` (terpisah per use case)
* **Class Diagram:** `class-diagram.puml`
* **Entity Relationship Diagram (ERD):** `erd.puml`

### Cara Menampilkan Preview Diagram di VS Code:

Untuk menampilkan grafis visual dari file `.puml` secara instan di dalam VS Code, Anda perlu memasang ekstensi **PlantUML**:

1. Buka menu **Extensions** di VS Code (`Ctrl+Shift+X` di Windows / `Cmd+Shift+X` di macOS).
2. Cari dan instal ekstensi bernama **PlantUML** (oleh *jebbs*).
3. Buka salah satu file diagram (misal: `docs/diagram/erd.puml`).
4. Tekan tombol pintas berikut untuk menampilkan jendela preview di sebelah editor:
   * **macOS:** Tekan tombol **`Option + D`**
   * **Windows / Linux:** Tekan tombol **`Alt + D`**

*(Alternatif: Anda juga bisa menekan `Ctrl+Shift+P` / `Cmd+Shift+P` untuk membuka Command Palette, ketik **"PlantUML: Preview Current Diagram"**, lalu tekan Enter).*
