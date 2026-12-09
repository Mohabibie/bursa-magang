# Bursa Magang Mahasiswa

**Nama:** Mochammad Yusuf Habibie | **NIM:** 231011402498 | **Kelas:** 07TPLP023
**Mata Kuliah:** Pemrograman Web 2 (22TIF0433), Universitas Pamulang
**Judul:** No. 21 - Sistem Lowongan Kerja

## Deskripsi
Aplikasi web untuk menghubungkan mahasiswa dengan lowongan magang dan kerja
part-time. Perusahaan memasang lowongan, mahasiswa melamar dengan unggah CV,
dan status seleksi dapat dipantau langsung.

## Fitur
- **Pelamar:** register/login, cari dan filter lowongan, lamar + unggah CV (PDF), pantau status lamaran
- **Perusahaan:** CRUD lowongan, lihat pelamar per lowongan, unduh CV, ubah status seleksi, cetak rekap PDF
- **Admin:** dashboard statistik, kelola user, kelola semua lowongan

## Teknologi
PHP 8.x, Laravel, MySQL, Blade + Tailwind CSS (Breeze), DomPDF, Git/GitHub

## Instalasi
1. Clone repo dan masuk ke foldernya
   ```bash
   git clone https://github.com/Mohabibie/bursa-magang
   cd bursa-magang
   ```
2. Install dependency
   ```bash
   composer install
   npm install && npm run build
   ```
3. Salin konfigurasi dan generate key
   ```bash
   copy .env.example .env      # Linux/Mac: cp .env.example .env
   php artisan key:generate
   ```
4. Buat database kosong `bursa_magang` di MySQL, sesuaikan `DB_*` di `.env`
5. Migrasi dan isi data contoh
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan
   ```bash
   php artisan serve
   ```
   Buka http://127.0.0.1:8000

## Akun Login Contoh
| Role | Email | Password |
|---|---|---|
| Admin | admin@bursa.test | password |
| Perusahaan | company@bursa.test | password |
| Pelamar | mhs@bursa.test | password |

## Penggunaan AI
Pengerjaan proyek ini dibantu AI (Claude) untuk perancangan struktur,
penulisan kode, dan debugging. Seluruh kode sudah dipahami dan diuji oleh penulis.