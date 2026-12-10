<?php

namespace App;

enum SchoolModuleCode: string
{
    case M01 = 'M01';
    case M02 = 'M02';
    case M03 = 'M03';
    case M04 = 'M04';
    case M05 = 'M05';
    case M06 = 'M06';
    case M07 = 'M07';
    case M08 = 'M08';
    case M09 = 'M09';
    case M10 = 'M10';
    case M11 = 'M11';
    case M12 = 'M12';

    public function label(): string
    {
        return match ($this) {
            self::M01 => 'Fondasi Platform',
            self::M02 => 'Master Akademik',
            self::M03 => 'Praktik Kerja Lapangan',
            self::M04 => 'Presensi dan Jurnal Mengajar',
            self::M05 => 'Penilaian',
            self::M06 => 'BKK dan Penelusuran Tamatan',
            self::M07 => 'Uji Kompetensi dan Sertifikasi',
            self::M08 => 'Bengkel dan Laboratorium',
            self::M09 => 'Teaching Factory',
            self::M10 => 'Keuangan Siswa',
            self::M11 => 'Portal Orang Tua dan Notifikasi',
            self::M12 => 'Dasbor Yayasan',
        };
    }

    public function isActiveByDefault(): bool
    {
        return $this === self::M01;
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $code) {
            $options[$code->value] = "{$code->value} — {$code->label()}";
        }

        return $options;
    }
}
