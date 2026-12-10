# SIM SMK — Sistem Informasi Manajemen Sekolah

![Beranda Website Publik SIM SMK](docs/screenshots/publik-beranda.png)

**SIM SMK** adalah aplikasi web untuk mengelola banyak sekolah (multi-sekolah) di bawah satu yayasan: data akademik, PKL, presensi, penilaian, keuangan siswa, BKK, bengkel/lab, TEFA, portal orang tua, sampai dasbor yayasan — lengkap dengan **website publik profesional** untuk profil sekolah, pengumuman, lowongan kerja BKK, dan informasi PPDB.

Seluruh antarmuka berbahasa Indonesia dan dirancang agar mudah dipakai pengguna awam, termasuk pesan validasi yang jelas dalam Bahasa Indonesia.

## Fitur Utama

| Modul | Nama Modul | Isi Utama |
|---|---|---|
| M01 | Fondasi Platform | Yayasan & sekolah, pengguna, peran per sekolah, feature flag per modul, log audit |
| M02 | Master Akademik | Tahun ajaran & semester, bidang/program/konsentrasi keahlian, rombel, siswa, GTK, mata pelajaran, jadwal pelajaran, riwayat rombel, atribut tambahan siswa (EAV), impor Dapodik (CSV) |
| M03 | Praktik Kerja Lapangan | DUDIKA, kerja sama/MoU, penempatan PKL, jurnal harian, monitoring, penilaian PKL, validasi jurnal oleh industri lewat tautan token publik |
| M04 | Presensi dan Jurnal Mengajar | Pengaturan presensi, presensi siswa & GTK (dengan opsi validasi lokasi), jurnal mengajar |
| M05 | Penilaian | Nilai siswa, kokurikuler, ekspor e-Rapor |
| M06 | BKK dan Penelusuran Tamatan | Lowongan kerja, lamaran, penelusuran tamatan — lowongan terbit tampil di website publik |
| M07 | Uji Kompetensi dan Sertifikasi | Skema UKK, asesor, jadwal & peserta UKK |
| M08 | Bengkel dan Laboratorium | Bengkel/lab, alat, peminjaman alat, bahan habis pakai dan pemakaiannya (stok otomatis) |
| M09 | Teaching Factory | Produk/jasa, pesanan, penugasan produksi |
| M10 | Keuangan Siswa | Jenis biaya, tagihan, pembayaran, kuitansi |
| M11 | Portal Orang Tua dan Notifikasi | Portal orang tua/wali (presensi, nilai, tagihan anak, pengumuman sekolah) dan notifikasi database |
| M12 | Dasbor Yayasan | Konsolidasi statistik dan keuangan semua sekolah dalam yayasan |

### Website Publik

Halaman yang dapat dibuka tanpa login, dengan data asli dari database:

- `/` — Beranda yayasan: statistik, sekolah mitra, kompetensi keahlian, pengumuman & lowongan terbaru
- `/tentang` — Profil yayasan dan sekolah di bawah naungannya
- `/sekolah/{id}` — Profil sekolah: kontak, konsentrasi keahlian, pengumuman dan lowongan sekolah
- `/pengumuman` dan `/pengumuman/{id}` — Hanya pengumuman terbit untuk tujuan “Semua”, dengan filter per sekolah
- `/lowongan` dan `/lowongan/{id}` — Bursa Kerja Khusus (BKK); hanya lowongan terbit yang belum melewati batas lamaran
- `/ppdb` — Informasi penerimaan peserta didik baru dan kontak resmi setiap sekolah

## Screenshot

### Website Publik

| Beranda | Profil Sekolah |
|---|---|
| ![Beranda publik](docs/screenshots/publik-beranda.png) | ![Profil sekolah publik](docs/screenshots/publik-profil-sekolah.png) |

| Lowongan BKK | PPDB |
|---|---|
| ![Lowongan BKK publik](docs/screenshots/publik-lowongan.png) | ![PPDB publik](docs/screenshots/publik-ppdb.png) |

### Panel Admin (Filament)

| Dasbor Yayasan | Daftar Siswa |
|---|---|
| ![Dasbor yayasan di panel admin](docs/screenshots/panel-dasbor-yayasan.png) | ![Daftar siswa di panel admin](docs/screenshots/panel-siswa.png) |

| Jadwal Pelajaran | Validasi Duplikat Atribut Siswa |
|---|---|
| ![Jadwal pelajaran di panel admin](docs/screenshots/panel-jadwal.png) | ![Pesan validasi duplikat atribut siswa](docs/screenshots/panel-validasi-duplikat.png) |

| Halaman Masuk Panel |
|---|
| ![Halaman masuk panel admin](docs/screenshots/panel-masuk.png) |

> Seluruh screenshot di atas adalah tangkapan layar asli aplikasi yang sedang berjalan, diambil dari Chrome headless pada lingkungan pengembangan lokal.

## Arsitektur

- **Multi-tenant per basis data:** `organizations` (yayasan) → `schools` (sekolah). Setiap tabel operasional memiliki `school_id` dan dilindungi trait `BelongsToSchool` + global scope `SchoolScope`, sehingga data antar-sekolah selalu terisolasi.
- **Satu pengguna, banyak sekolah:** pengguna dapat menjadi anggota beberapa sekolah lewat pivot `school_user` dan memiliki peran berbeda di tiap sekolah. Permission Spatie memakai *teams* dengan `team_id = school_id`; total 19 peran sekolah ditambah Super Admin Platform (global).
- **Feature flag per modul:** setiap sekolah dapat mengaktifkan/menonaktifkan modul M01–M12 secara mandiri.
- **Validasi bentrok jadwal:** jadwal pelajaran menolak guru, rombel, atau ruang/bengkel yang bentrok pada hari dan jam yang sama; penempatan PKL menolak siswa yang bentrok tanggal; jadwal UKK menolak lokasi yang bentrok; peminjaman alat menolak bila unit alat sedang terpinjam semua.
- **Validasi anti-duplikat yang ramah pengguna:** semua unique constraint database juga divalidasi di form dengan pesan Bahasa Indonesia yang muncul tepat di field terkait — tidak ada lagi error 500 diam-diam.
- **Log audit:** setiap perubahan data penting tercatat di log audit per sekolah.

## Teknologi

| Teknologi | Versi Terpasang |
|---|---|
| PHP | 8.4 |
| Laravel | 13.46 |
| Filament | 5.12.5 (dengan Shield 4.3.1) |
| Spatie Laravel Permission | 8.6 |
| Inertia.js Laravel + React | 3.8 (`@inertiajs/react` 3.x) |
| Laravel Fortify | 1.45 (autentikasi area aplikasi) |
| Wayfinder | 0.1.23 (route TypeScript ter-generate) |
| Frontend | Vite, Tailwind CSS v4, lucide-react |
| Pengujian | Pest 5.4, PHPStan/Larastan 3.16 (level 7), Laravel Pint |
| Database pengembangan | SQLite |
| Database produksi (disarankan) | MySQL/MariaDB atau PostgreSQL |

## Persyaratan

- PHP 8.4 dengan ekstensi Laravel 13 standar (mbstring, openssl, pdo, tokenizer, xml, ctype, json, bcrypt)
- Composer 2
- Node.js LTS dan npm
- SQLite untuk pengembangan lokal, atau MySQL/PostgreSQL untuk produksi

## Instalasi & Menjalankan di Lokal

```bash
# 1. Ambil kode sumber, lalu masuk ke folder proyek
git clone <url-repo>
cd example-app

# 2. Pasang dependensi PHP dan JavaScript
composer install
npm install

# 3. Siapkan berkas environment (di dalamnya APP_NAME="SIM SMK" dan APP_LOCALE=id)
cp .env.example .env

# 4. Buat app key dan jalankan migrasi + seeding data demo
php artisan key:generate
php artisan migrate:fresh --seed

# 5. Publikasikan aset Filament dan bangun frontend
php artisan filament:assets
npm run build

# 6. Jalankan aplikasi
php artisan serve
```

Lalu buka:

- Website publik: `http://localhost:8000/`
- Panel admin: `http://localhost:8000/admin/login`

> Di lingkungan pengembangan, `npm run dev` dapat dipakai sebagai pengganti `npm run build` agar perubahan frontend langsung terlihat.

### Akun Demo (hanya data seeding lokal)

Semua akun demo di bawah ini memakai kata sandi bawaan factory seed lokal (`password`). **Jangan gunakan kata sandi ini di production** — di production, `DatabaseSeeder` hanya menjalankan `RolePermissionSeeder` tanpa data demo apa pun.

| Surel | Peran | Sekolah |
|---|---|---|
| `superadmin@sim-smk.local` | Super Admin Platform | Semua sekolah |
| `admin.yayasan@contoh.id` | Admin Yayasan | SMK Contoh Nusantara 1 & 2 |
| `operator.smk1@contoh.id` | Operator Sekolah | SMK Contoh Nusantara 1 |
| `operator.smk2@contoh.id` | Operator Sekolah | SMK Contoh Nusantara 2 |
| `kepala.smk1@contoh.id` | Kepala Sekolah | SMK Contoh Nusantara 1 |
| `multi.sekolah@contoh.id` | Guru (SMK 1), Wali Kelas (SMK 2) | Keduanya |
| `orangtua@contoh.id` | Orang Tua (portal orang tua) | SMK Contoh Nusantara 1 |

## Pengujian & Kualitas Kode

```bash
# Suite lengkap (Pest)
php artisan test

# Format kode mengikuti gaya proyek
vendor/bin/pint --dirty --format agent

# Analisis statis level 7
vendor/bin/phpstan analyse
```

Rincian area test mencakup: isolasi tenant antar-sekolah, hierarki akademik, tahun ajaran/semester aktif tunggal, validasi duplikat (termasuk form duplikat atribut siswa di browser), bentrok jadwal pelajaran/PKL/UKK/alat, impor Dapodik, stok bahan habis pakai, perhitungan tagihan dan kuitansi, ekspor e-Rapor, portal orang tua, validasi jurnal PKL lewat tautan publik, serta halaman publik (konten terbit tampil, draf/khusus/kedaluwarsa/nonaktif tidak tampil).

## Deployment

Panduan deployment production tersedia di [`docs/production.md`](docs/production.md) (checklist `.env`, optimasi `config:cache`/`route:cache`/`view:cache`, build frontend, dan larangan seeding demo di production). Berkas contoh environment ada di [`.env.example`](.env.example).

## Struktur Proyek

```
app/
├── Filament/          Panel admin (Resources, Pages, Widgets, theme)
├── Http/Controllers/  Controller publik, portal orang tua, kuitansi, validasi PKL
├── Models/            Model Eloquent (SchoolScope, BelongsToSchool, Auditable)
└── Services/          Layanan domain (impor Dapodik, tagihan, ekspor e-Rapor, dsb.)
database/
├── migrations/        62 migrasi
├── seeders/           Seeder peran/izin dan data demo (non-production)
└── factories/         Factory untuk pengujian dan seeding
docs/
├── screenshots/       Screenshot asli aplikasi untuk dokumentasi ini
├── production.md      Checklist deployment production
└── Fase 0 — Analisis Kebutuhan dan Spesifikasi SIM SMK.md
resources/
├── css/               CSS aplikasi (Tailwind v4) dan tema kustom Filament
├── js/
│   ├── layouts/       Layout aplikasi, auth, dan layout publik
│   ├── pages/         Halaman Inertia (auth, portal, publik)
│   └── types/         Tipe TypeScript
└── views/             Blade (termasuk halaman publik validasi jurnal PKL)
routes/
└── web.php            Rute publik, portal, kuitansi, dan validasi PKL
tests/Feature/         Test fitur (Pest)
```

## Lisensi

© Yayasan Pendidikan Contoh Nusantara. Seluruh hak cipta dilindungi. Aplikasi ini merupakan perangkat lunak internal untuk pengelolaan sekolah dan yayasan.
