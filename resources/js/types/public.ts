export type OrganizationSummary = {
    id: number;
    nama: string;
    alamat: string | null;
    telepon: string | null;
    surel: string | null;
    jumlah_sekolah: number;
};

export type SchoolCard = {
    id: number;
    nama: string;
    npsn: string | null;
    alamat: string | null;
    telepon: string | null;
    surel: string | null;
    logo_url: string | null;
    yayasan: string | null;
    jumlah_siswa: number;
    jumlah_gtk: number;
    konsentrasi: string[];
};

export type SchoolProfile = {
    id: number;
    nama: string;
    npsn: string | null;
    alamat: string | null;
    telepon: string | null;
    surel: string | null;
    logo_url: string | null;
    yayasan: string | null;
    jumlah_siswa: number;
    jumlah_gtk: number;
    jumlah_mitra: number;
};

export type Concentration = {
    id: number;
    nama: string;
    kode: string | null;
    deskripsi: string | null;
    bidang: string | null;
    program: string | null;
};

export type AnnouncementCardData = {
    id: number;
    judul: string;
    ringkasan: string;
    sekolah: string | null;
    diterbitkan_pada: string | null;
};

export type AnnouncementDetail = {
    id: number;
    judul: string;
    isi: string;
    sekolah: string | null;
    sekolah_id: number;
    diterbitkan_pada: string | null;
};

export type VacancyCardData = {
    id: number;
    judul: string;
    perusahaan: string | null;
    lokasi: string | null;
    jenis: string | null;
    sekolah: string | null;
    batas_lamaran: string | null;
};

export type VacancyDetail = {
    id: number;
    judul: string;
    perusahaan: string | null;
    lokasi: string | null;
    jenis: string | null;
    deskripsi: string | null;
    persyaratan: string | null;
    batas_lamaran: string | null;
    sekolah: string | null;
    sekolah_id: number;
};

export type SchoolOption = {
    id: number;
    nama: string;
};

export type SiteStats = {
    sekolah: number;
    siswa: number;
    gtk: number;
    mitra: number;
    konsentrasi: number;
};
