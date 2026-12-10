# Panduan Persiapan Production — SIM SMK

Dokumen ini adalah checklist penerapan aplikasi ke server production. Aplikasi
sendiri sudah teruji (`php artisan test`, PHPStan level 7, Pint, build frontend);
langkah di bawah adalah konfigurasi lingkungan server.

## Prasyarat

- PHP 8.4 (atau 8.3+) dengan ekstensi Laravel 13/Filament 5 standar
- MySQL 8.4 LTS, InnoDB, utf8mb4
- Redis untuk cache, session, dan antrean
- Penyimpanan berkas S3-compatible (disk cadangan lokal untuk pengembangan)
- Web server (Nginx/Apache) dengan HTTPS aktif dan document root ke folder `public`

## Konfigurasi lingkungan

1. Salin contoh production di `.env.example` ke `.env` pada server, lalu isi:
   `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` HTTPS, kredensial MySQL,
   Redis (`CACHE_STORE=redis`, `SESSION_DRIVER=redis`, `QUEUE_CONNECTION=redis`),
   disk `s3` + kredensial storage, dan SMTP untuk surel.
2. Generate kunci aplikasi (sekali per instalasi):

   ```bash
   php artisan key:generate
   ```

## Instalasi aplikasi

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan filament:assets
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Catatan seeding: `php artisan db:seed` pada environment production **hanya**
mengisi peran dan izin (guard di `DatabaseSeeder`). Data demo yayasan/sekolah/
pengguna contoh hanya dibuat di luar production. Setelah migrasi production:

1. Buat Super Admin Platform pertama (`php artisan make:filament-user`), lalu
   tetapkan peran Super Admin Platform kepadanya.
2. Melalui panel, buat Yayasan, Sekolah (termasuk NPSN, alamat, logo, kop surat), lalu
   tugaskan pengguna ke sekolah masing-masing dengan peran per sekolah.
3. Aktifkan modul per sekolah melalui menu **Modul Sekolah** sesuai paket langganan.

## Proses latar belakang

- Jalankan worker antrean terus-menerus (Supervisor/systemd), misalnya:

  ```bash
  php artisan queue:work redis --tries=3 --timeout=120
  ```

  Notifikasi pengumuman, impor, dan pekerjaan latar lain diproses dari antrean ini.
- Tambahkan cron scheduler Laravel per menit.

## Operasional

- Cadangkan basis data setiap hari dengan retensi minimal 30 hari dan uji
  pemulihan berkala (lihat kebutuhan non-fungsional Bab 7 spesifikasi Fase 0).
- Putar log dan pantau kegagalan antrean (`failed_jobs`) serta log audit aplikasi.
- Perbarui dependensi secara berkala dan jalankan `composer audit` sebelum deploy.
