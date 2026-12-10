<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Pemetaan Kolom Berkas Dapodik
    |--------------------------------------------------------------------------
    |
    | Format berkas ekspor Dapodik dapat berbeda antar versi dinas. Samakan
    | nama kolom pada berkas, atau sesuaikan alias di bawah ini tanpa perlu
    | mengubah kode impor.
    |
    */

    'students' => [
        'nis' => ['nis', 'nomor induk siswa', 'no induk siswa'],
        'nisn' => ['nisn', 'nomor induk siswa nasional'],
        'name' => ['nama', 'nama siswa', 'nama lengkap', 'nama peserta didik'],
        'gender' => ['jenis kelamin', 'jk', 'sex', 'gender'],
        'birth_place' => ['tempat lahir'],
        'birth_date' => ['tanggal lahir', 'tgl lahir'],
        'address' => ['alamat', 'alamat rumah'],
        'phone' => ['no hp', 'nomor telepon', 'telepon', 'hp'],
        'email' => ['email', 'surel', 'alamat email'],
    ],

    'teachers' => [
        'employee_number' => ['nip', 'niy', 'nomor pegawai', 'nomor induk pegawai', 'nuptk'],
        'name' => ['nama', 'nama gtk', 'nama guru', 'nama lengkap', 'nama pegawai'],
        'type' => ['jenis gtk', 'jenis', 'status gtk', 'kategori gtk'],
        'gender' => ['jenis kelamin', 'jk', 'sex', 'gender'],
        'birth_place' => ['tempat lahir'],
        'birth_date' => ['tanggal lahir', 'tgl lahir'],
        'address' => ['alamat', 'alamat rumah'],
        'phone' => ['no hp', 'nomor telepon', 'telepon', 'hp'],
        'email' => ['email', 'surel', 'alamat email'],
    ],
];
