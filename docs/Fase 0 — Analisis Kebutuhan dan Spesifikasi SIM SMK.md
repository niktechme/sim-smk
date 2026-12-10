# Fase 0 — Analisis Kebutuhan dan Spesifikasi Sistem Informasi Manajemen SMK

PT Nanu Tech Solution · Versi 0.1 · 10 Desember 2026 · Status: menunggu persetujuan

## 1. Pendahuluan

### 1.1 Latar Belakang

Sekolah Menengah Kejuruan (SMK) memiliki proses yang tidak dimiliki jenjang lain, yaitu Praktik Kerja Lapangan (PKL), kemitraan dengan dunia usaha, dunia industri, dan dunia kerja (DUDIKA), Teaching Factory (TEFA), Bursa Kerja Khusus (BKK), uji kompetensi keahlian, serta pengelolaan bengkel dan laboratorium praktik. Di banyak SMK, proses tersebut masih dikelola secara manual melalui lembar kerja, berkas kertas, dan grup percakapan, sehingga data tersebar, sulit ditelusuri, dan tidak siap dijadikan bukti akreditasi maupun pelaporan.

Aplikasi pemerintah seperti Dapodik, e-Rapor, dan aplikasi penerimaan murid baru telah menangani sebagian kebutuhan administratif. Sistem ini tidak menggantikan aplikasi tersebut, melainkan menangani proses khas SMK yang belum tertangani dan menyediakan pertukaran data dengan aplikasi resmi.

### 1.2 Tujuan

1. Menyediakan satu sistem terpadu untuk pengelolaan akademik dan proses kejuruan SMK.
2. Mengurangi input ganda melalui master data tunggal yang dipakai seluruh modul.
3. Menghasilkan data dan dokumen yang siap dipakai sebagai bukti akreditasi dan pelaporan.
4. Membangun produk yang dapat dipakai banyak sekolah dan yayasan (multi-tenant) sejak awal.

### 1.3 Ruang Lingkup

Termasuk dalam ruang lingkup: manajemen sekolah dan yayasan, master akademik, PKL, presensi dan jurnal mengajar, penilaian dan rapor pendukung, BKK dan penelusuran tamatan, uji kompetensi dan sertifikasi, bengkel dan laboratorium, TEFA, keuangan siswa, portal orang tua, serta dasbor yayasan.

Tidak termasuk dalam ruang lingkup: penggantian fungsi Dapodik dan e-Rapor resmi, sistem penggajian pegawai, akuntansi umum yayasan, dan penerimaan murid baru resmi milik pemerintah daerah.

## 2. Keputusan Arsitektur

| No | Aspek | Keputusan | Alasan |
| --- | --- | --- | --- |
| 1 | Framework | Laravel 13, PHP 8.3 atau lebih baru | Konsisten dengan proyek RETAIL POS dan ekosistem yang sudah dikuasai |
| 2 | Panel administrasi | Filament 5 | Mempercepat pembuatan CRUD, tabel, dan formulir yang konsisten |
| 3 | Basis data | MySQL 8.4 LTS, InnoDB, utf8mb4 | Dukungan jangka panjang dan stabil untuk data puluhan tahun |
| 4 | Model tenancy | Satu basis data, kolom `school_id` pada tabel operasional, tenancy bawaan Filament | Migrasi cukup sekali, pemeliharaan sederhana, biaya hosting rendah |
| 5 | Hierarki organisasi | Yayasan → Sekolah → Program Keahlian → Konsentrasi Keahlian → Rombel | Mendukung penjualan ke yayasan yang membawahi beberapa sekolah |
| 6 | Hak akses | spatie/laravel-permission dengan Filament Shield, peran per sekolah | Satu pengguna dapat memiliki peran berbeda di sekolah berbeda |
| 7 | Antrean dan cache | Redis untuk queue, cache, dan session | Notifikasi, impor massal, dan pembuatan PDF berjalan di latar belakang |
| 8 | Penyimpanan berkas | Disk S3-compatible, dengan disk lokal sebagai cadangan pengembangan | Foto jurnal PKL dan dokumen bukti bertambah besar setiap tahun |
| 9 | Akses seluler | Progressive Web App untuk siswa, orang tua, dan pembimbing industri | Tanpa instalasi dari toko aplikasi, cukup tautan |
| 10 | Struktur kode | Modul per domain di `app/Domains/<Modul>` dengan panel Filament terpisah per peran | Modul dapat diaktifkan per sekolah melalui feature flag |

### 2.1 Isolasi Data Antar-Sekolah

Isolasi data diterapkan berlapis: global scope `BelongsToSchool` pada seluruh model operasional, policy yang memeriksa keanggotaan sekolah, serta indeks komposit yang selalu diawali `school_id`. Pengujian otomatis wajib memastikan pengguna sekolah A tidak dapat membaca data sekolah B melalui panel maupun API.

### 2.2 Data Jangka Panjang

Tabel bervolume tinggi seperti presensi harian, jurnal PKL, dan log audit dirancang dengan kunci `academic_year_id` dan disiapkan untuk partisi per tahun ajaran. Data tahun ajaran yang sudah ditutup bersifat baca-saja, kecuali melalui mekanisme koreksi yang tercatat di log audit.

### 2.3 Penggunaan EAV yang Terbatas

Entity-Attribute-Value (EAV) adalah pola penyimpanan atribut dinamis dalam bentuk baris (entitas, atribut, nilai), bukan kolom tetap. Pola ini fleksibel, tetapi lambat untuk kueri dan sulit divalidasi. Karena itu, EAV hanya dipakai pada dua area:

1. Atribut tambahan siswa yang berbeda antar-sekolah, misalnya ukuran seragam praktik atau nomor anggota koperasi sekolah.
2. Dimensi dan rubrik kokurikuler, karena istilah dan rumusannya berubah mengikuti regulasi kurikulum.

Seluruh data inti seperti identitas siswa, nilai, presensi, dan PKL tetap disimpan dalam kolom relasional biasa.

## 3. Pemangku Kepentingan dan Peran Pengguna

| No | Peran | Lingkup | Kebutuhan utama |
| --- | --- | --- | --- |
| 1 | Super Admin Platform | Seluruh platform | Mengelola tenant, paket langganan, dan pemantauan sistem |
| 2 | Admin Yayasan | Satu yayasan | Laporan konsolidasi seluruh sekolah di bawah yayasan |
| 3 | Operator Sekolah | Satu sekolah | Master data, impor-ekspor, dan pengaturan sekolah |
| 4 | Kepala Sekolah | Satu sekolah | Dasbor kinerja, persetujuan, dan laporan |
| 5 | Wakasek Kurikulum | Satu sekolah | Struktur kurikulum, jadwal, dan penilaian |
| 6 | Wakasek Kesiswaan | Satu sekolah | Presensi, pelanggaran, dan ekstrakurikuler |
| 7 | Wakasek Hubungan Industri | Satu sekolah | DUDIKA, kerja sama, PKL, dan BKK |
| 8 | Ketua Program Keahlian | Satu program keahlian | Rombel, bengkel, UKK, dan pemetaan kompetensi |
| 9 | Guru dan Wali Kelas | Kelas yang diampu | Presensi, jurnal mengajar, nilai, dan catatan siswa |
| 10 | Guru Pembimbing PKL | Siswa bimbingan | Monitoring, validasi jurnal, dan penilaian PKL |
| 11 | Pembimbing Industri | Siswa di tempat PKL | Validasi kehadiran, jurnal, dan penilaian dari industri |
| 12 | Koordinator BKK | Satu sekolah | Lowongan, penyaluran, dan penelusuran tamatan |
| 13 | Kepala Bengkel atau Toolman | Bengkel tertentu | Inventaris alat, peminjaman, dan bahan praktik |
| 14 | Bendahara Sekolah | Satu sekolah | Tagihan, pembayaran, dan laporan keuangan siswa |
| 15 | Siswa | Data diri | Jadwal, jurnal PKL, nilai, dan tagihan |
| 16 | Orang Tua | Data anak | Presensi, nilai, tagihan, dan pengumuman |
| 17 | Alumni | Data diri | Pengisian penelusuran tamatan dan lamaran lowongan |

## 4. Peta Modul

| Kode | Modul | Fungsi utama | Prioritas |
| --- | --- | --- | --- |
| M01 | Fondasi Platform | Tenancy, autentikasi, peran, pengaturan sekolah, log audit | Wajib |
| M02 | Master Akademik | Tahun ajaran, program dan konsentrasi keahlian, rombel, siswa, GTK, mata pelajaran, jadwal | Wajib |
| M03 | PKL | DUDIKA, kerja sama, penempatan, jurnal harian, monitoring, penilaian, pembelajaran selama PKL | Tinggi |
| M04 | Presensi dan Jurnal Mengajar | Presensi siswa, presensi GTK, jurnal mengajar guru | Tinggi |
| M05 | Penilaian | Nilai intrakurikuler, kokurikuler yang dapat dikonfigurasi, ekspor ke format rapor | Tinggi |
| M06 | BKK dan Penelusuran Tamatan | Lowongan, lamaran, penyaluran, survei tamatan | Sedang |
| M07 | Uji Kompetensi dan Sertifikasi | Jadwal UKK, asesor, skema, hasil, arsip sertifikat | Sedang |
| M08 | Bengkel dan Laboratorium | Inventaris alat, peminjaman, jadwal pemakaian, bahan habis pakai | Sedang |
| M09 | Teaching Factory | Katalog produk dan jasa, pesanan, produksi, penilaian kompetensi dari proyek | Sedang |
| M10 | Keuangan Siswa | Jenis biaya, tagihan, pembayaran, tunggakan, kuitansi | Sedang |
| M11 | Portal Orang Tua dan Notifikasi | Akses orang tua, pengumuman, notifikasi presensi dan tagihan | Sedang |
| M12 | Dasbor Yayasan | Laporan konsolidasi lintas sekolah | Sedang |

## 5. Kebutuhan Fungsional per Modul

### 5.1 M01 — Fondasi Platform

1. Pendaftaran yayasan dan sekolah sebagai tenant, termasuk NPSN, alamat, logo, dan kop surat.
2. Login dengan surel atau nama pengguna, reset kata sandi, dan pemilihan sekolah aktif bagi pengguna dengan lebih dari satu sekolah.
3. Manajemen peran dan izin per sekolah.
4. Pengaktifan modul per sekolah sesuai paket langganan.
5. Log audit untuk setiap perubahan data penting, mencatat pengguna, waktu, nilai lama, dan nilai baru.

### 5.2 M02 — Master Akademik

1. Tahun ajaran dan semester dengan status aktif dan ditutup.
2. Struktur bidang keahlian, program keahlian, dan konsentrasi keahlian yang dapat dikonfigurasi per sekolah.
3. Rombel per tingkat (X, XI, XII) yang terkait dengan konsentrasi keahlian.
4. Data siswa lengkap dengan riwayat rombel per tahun ajaran, tanpa menimpa data tahun sebelumnya.
5. Data guru dan tenaga kependidikan beserta tugas mengajar.
6. Mata pelajaran kelompok umum dan kejuruan, serta jadwal pelajaran per rombel.
7. Impor siswa dan GTK dari berkas ekspor Dapodik dalam format lembar kerja.

### 5.3 M03 — Praktik Kerja Lapangan

1. Basis data DUDIKA lengkap dengan bidang usaha, kontak, lokasi, dan kuota penerimaan.
2. Dokumen kerja sama (MoU) dengan masa berlaku dan pengingat perpanjangan.
3. Penempatan siswa ke DUDIKA dengan guru pembimbing dan pembimbing industri.
4. Jurnal harian siswa melalui PWA, berisi kegiatan, foto, dan lokasi saat pengisian.
5. Validasi jurnal oleh pembimbing industri melalui tautan khusus tanpa perlu akun penuh.
6. Jadwal dan laporan kunjungan monitoring guru pembimbing.
7. Penilaian PKL dari pembimbing industri dan guru pembimbing dengan rubrik yang dapat dikonfigurasi.
8. Penugasan dan materi pembelajaran jarak jauh untuk siswa yang sedang PKL.
9. Pencetakan surat pengantar, surat penarikan, dan sertifikat PKL.

### 5.4 M04 — Presensi dan Jurnal Mengajar

1. Presensi siswa per jam pelajaran atau per hari, sesuai pengaturan sekolah.
2. Presensi GTK dengan dukungan validasi lokasi.
3. Jurnal mengajar guru yang terhubung dengan jadwal dan presensi kelas.
4. Rekap presensi per siswa, rombel, dan periode.

### 5.5 M05 — Penilaian

1. Input nilai intrakurikuler per tujuan pembelajaran dan per mata pelajaran.
2. Penilaian kokurikuler dengan dimensi dan rubrik yang dapat dikonfigurasi, mengacu pada Permendikdasmen Nomor 13 Tahun 2025 beserta perubahan selanjutnya.
3. Integrasi nilai PKL dari M03 ke rekap penilaian.
4. Ekspor nilai ke format impor e-Rapor.

### 5.6 M06 — BKK dan Penelusuran Tamatan

1. Publikasi lowongan dari DUDIKA mitra.
2. Lamaran siswa kelas XII dan alumni beserta status seleksi.
3. Pencatatan keterserapan lulusan: bekerja, melanjutkan studi, berwirausaha, atau belum bekerja.
4. Survei penelusuran tamatan dengan formulir yang dapat disesuaikan dan rekap statistik per angkatan.

### 5.7 M07 — Uji Kompetensi dan Sertifikasi

1. Skema uji kompetensi per konsentrasi keahlian.
2. Data asesor internal dan eksternal.
3. Jadwal, peserta, dan hasil uji kompetensi.
4. Arsip sertifikat kompetensi per siswa.

### 5.8 M08 — Bengkel dan Laboratorium

1. Inventaris alat per bengkel dengan kondisi dan riwayat perawatan.
2. Peminjaman dan pengembalian alat oleh guru dan siswa.
3. Jadwal pemakaian bengkel per rombel.
4. Stok bahan praktik habis pakai beserta pemakaiannya.

### 5.9 M09 — Teaching Factory

1. Katalog produk dan jasa TEFA per konsentrasi keahlian.
2. Pencatatan pesanan dari pelanggan internal maupun eksternal.
3. Penugasan produksi kepada siswa dan pencatatan hasil.
4. Penilaian kompetensi siswa berdasarkan proyek TEFA.

### 5.10 M10 — Keuangan Siswa

1. Jenis biaya dan tarif per tahun ajaran dan tingkat.
2. Pembuatan tagihan massal dan pencatatan pembayaran.
3. Laporan tunggakan dan pencetakan kuitansi.

### 5.11 M11 — Portal Orang Tua dan Notifikasi

1. Akses orang tua ke presensi, nilai, jurnal PKL, dan tagihan anak.
2. Pengumuman sekolah.
3. Notifikasi melalui surel dan saluran pesan yang dipilih sekolah.

### 5.12 M12 — Dasbor Yayasan

1. Rekap jumlah siswa, GTK, dan rombel per sekolah.
2. Rekap presensi, keterserapan lulusan, dan keuangan lintas sekolah.

## 6. Use Case Utama

| Kode | Aktor | Use case | Hasil |
| --- | --- | --- | --- |
| UC-01 | Operator Sekolah | Mengimpor data siswa dari berkas ekspor Dapodik | Data siswa dan rombel tersedia tanpa input manual |
| UC-02 | Wakasek Hubungan Industri | Menempatkan siswa kelas XI ke DUDIKA | Siswa memiliki tempat PKL, guru pembimbing, dan pembimbing industri |
| UC-03 | Siswa | Mengisi jurnal PKL harian melalui ponsel | Jurnal tercatat dengan foto dan lokasi |
| UC-04 | Pembimbing Industri | Memvalidasi jurnal dan memberi nilai PKL melalui tautan | Nilai PKL masuk ke rekap penilaian |
| UC-05 | Guru Pembimbing | Mencatat kunjungan monitoring | Laporan monitoring tersimpan sebagai bukti |
| UC-06 | Guru | Mengisi presensi kelas dan jurnal mengajar | Rekap presensi dan jurnal tersedia otomatis |
| UC-07 | Wakasek Kurikulum | Mengekspor nilai ke format e-Rapor | Berkas impor e-Rapor siap diunggah |
| UC-08 | Koordinator BKK | Mengirim survei penelusuran tamatan ke alumni | Data keterserapan lulusan per angkatan |
| UC-09 | Toolman | Mencatat peminjaman alat bengkel | Riwayat pemakaian dan kondisi alat terlacak |
| UC-10 | Admin Yayasan | Melihat dasbor seluruh sekolah | Laporan konsolidasi tanpa meminta data manual |

## 7. Kebutuhan Non-Fungsional

1. **Kinerja:** halaman daftar dengan 10.000 baris dimuat di bawah dua detik melalui paginasi dan indeks yang tepat.
2. **Konektivitas rendah:** halaman PWA ringan, unggahan foto dikompresi di perangkat, dan formulir jurnal dapat disimpan sementara saat sinyal lemah.
3. **Keamanan:** kata sandi di-hash, pembatasan percobaan login, HTTPS wajib, serta perlindungan data pribadi siswa sesuai Undang-Undang Pelindungan Data Pribadi.
4. **Ketersediaan:** pencadangan basis data harian dengan retensi minimal 30 hari dan uji pemulihan berkala.
5. **Ketertelusuran:** seluruh perubahan nilai, presensi, dan data siswa tercatat di log audit.
6. **Bahasa:** seluruh antarmuka berbahasa Indonesia baku.
7. **Usabilitas:** tugas harian guru, yaitu presensi dan jurnal mengajar, dapat diselesaikan dalam kurang dari satu menit per kelas.

## 8. Integrasi dan Interoperabilitas

| No | Sistem | Arah | Mekanisme |
| --- | --- | --- | --- |
| 1 | Dapodik | Masuk | Impor berkas ekspor lembar kerja; tidak mengasumsikan API tulis ke Dapodik |
| 2 | e-Rapor | Keluar | Ekspor nilai ke format templat impor e-Rapor |
| 3 | Surel | Keluar | SMTP melalui antrean |
| 4 | Penyedia pesan | Keluar | Antarmuka driver yang dapat diganti, sehingga sekolah dapat memilih penyedia |

## 9. Rencana Fase Implementasi

| Fase | Cakupan | Keluaran |
| --- | --- | --- |
| 0 | Analisis kebutuhan dan spesifikasi | Dokumen ini |
| 1 | M01 Fondasi Platform | Instalasi proyek, tenancy, autentikasi, peran, log audit |
| 2 | M02 Master Akademik | Migrasi, model, relasi, Filament Resource, impor Dapodik |
| 3 | M03 PKL | Modul PKL lengkap beserta PWA jurnal siswa |
| 4 | M04 Presensi dan Jurnal Mengajar | Presensi siswa dan GTK, jurnal mengajar, rekap |
| 5 | M05 Penilaian | Penilaian, kokurikuler terkonfigurasi, ekspor e-Rapor |
| 6 | M06 BKK dan Penelusuran Tamatan | Lowongan, penyaluran, survei tamatan |
| 7 | M07 Uji Kompetensi | Skema, jadwal, hasil, arsip sertifikat |
| 8 | M08 Bengkel dan Laboratorium | Inventaris, peminjaman, bahan praktik |
| 9 | M09 Teaching Factory | Katalog, pesanan, produksi, penilaian proyek |
| 10 | M10 Keuangan Siswa | Tagihan, pembayaran, tunggakan |
| 11 | M11 Portal Orang Tua | Portal dan notifikasi |
| 12 | M12 Dasbor Yayasan | Laporan konsolidasi |

Setiap fase diakhiri dengan pengujian dan persetujuan sebelum fase berikutnya dimulai. Fase 3 (PKL) ditempatkan sebelum presensi dan penilaian karena merupakan pembeda utama produk dan dapat langsung dipakai sekolah sebagai modul mandiri.

## 10. Risiko dan Mitigasi

| No | Risiko | Dampak | Mitigasi |
| --- | --- | --- | --- |
| 1 | Perubahan regulasi kurikulum | Struktur penilaian harus diubah | Dimensi kokurikuler dan rubrik disimpan sebagai konfigurasi |
| 2 | Guru enggan memakai sistem | Data kosong, sistem ditinggalkan | Tugas harian dibuat secepat mungkin dan input ganda dihindari |
| 3 | Sinyal internet lemah di lokasi PKL | Jurnal tidak terisi | PWA ringan dengan penyimpanan sementara |
| 4 | Kebocoran data antar-sekolah | Pelanggaran privasi dan kepercayaan | Isolasi berlapis dan pengujian otomatis per rilis |
| 5 | Perubahan format ekspor Dapodik atau e-Rapor | Impor dan ekspor gagal | Pemetaan kolom disimpan sebagai konfigurasi yang dapat diperbarui |
| 6 | Cakupan terlalu luas | Produk tidak pernah selesai | Disiplin fase dan modul dapat dijual terpisah sejak Fase 3 |

## 11. Asumsi

1. Produk dirancang sebagai SaaS multi-tenant sejak Fase 1, walaupun klien pertama hanya satu sekolah.
2. Hosting menggunakan VPS atau cloud dengan akses Redis dan penyimpanan S3-compatible.
3. Nama produk bersifat sementara (SIM SMK) dan dapat diganti tanpa memengaruhi kode.
4. Format berkas ekspor Dapodik dan templat impor e-Rapor akan diverifikasi menggunakan berkas asli dari sekolah sebelum Fase 2 dan Fase 5 dikerjakan.
