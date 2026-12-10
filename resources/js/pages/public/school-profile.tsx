import { Head, Link } from '@inertiajs/react';
import {
    ArrowRight,
    Briefcase,
    Building2,
    Mail,
    MapPin,
    Megaphone,
    Phone,
    Users,
    Wrench,
} from 'lucide-react';
import {
    AnnouncementCard,
    EmptyState,
    VacancyCard,
    schoolInitials,
} from '@/components/public/cards';
import { announcements, vacancies } from '@/routes/public';
import type {
    AnnouncementCardData,
    Concentration,
    SchoolProfile,
    VacancyCardData,
} from '@/types/public';

type Props = {
    school: SchoolProfile;
    concentrations: Concentration[];
    announcements: AnnouncementCardData[];
    vacancies: VacancyCardData[];
};

export default function SchoolProfile({
    school,
    concentrations,
    announcements: latestAnnouncements,
    vacancies: latestVacancies,
}: Props) {
    const contactItems = [
        school.alamat ? { icon: MapPin, label: school.alamat } : null,
        school.telepon ? { icon: Phone, label: school.telepon } : null,
        school.surel ? { icon: Mail, label: school.surel } : null,
    ].filter((item) => item !== null);

    const stats = [
        { label: 'Peserta Didik', value: school.jumlah_siswa },
        { label: 'Guru & Tendik', value: school.jumlah_gtk },
        { label: 'Mitra Industri', value: school.jumlah_mitra },
        { label: 'Kompetensi Keahlian', value: concentrations.length },
    ];

    return (
        <>
            <Head title={school.nama} />

            <section className="relative overflow-hidden bg-slate-900 text-white">
                <div className="pointer-events-none absolute -top-32 right-0 h-80 w-80 rounded-full bg-amber-500/20 blur-3xl" />
                <div className="relative mx-auto flex max-w-7xl flex-col gap-6 px-4 py-14 sm:px-6 lg:flex-row lg:items-center lg:px-8">
                    {school.logo_url ? (
                        <img
                            src={school.logo_url}
                            alt={`Logo ${school.nama}`}
                            className="h-24 w-24 shrink-0 rounded-3xl bg-white object-contain p-2"
                        />
                    ) : (
                        <span className="flex h-24 w-24 shrink-0 items-center justify-center rounded-3xl bg-white/10 text-3xl font-extrabold text-amber-400 ring-1 ring-white/20 ring-inset">
                            {schoolInitials(school.nama)}
                        </span>
                    )}
                    <div>
                        <p className="text-xs font-bold tracking-widest text-amber-400 uppercase">
                            {school.yayasan ?? 'Sekolah'}
                            {school.npsn && ` • NPSN ${school.npsn}`}
                        </p>
                        <h1 className="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">
                            {school.nama}
                        </h1>
                        {contactItems.length > 0 && (
                            <ul className="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-300">
                                {contactItems.map((item, index) => (
                                    <li key={index} className="flex items-center gap-2">
                                        <item.icon className="h-4 w-4 text-amber-400" />
                                        {item.label}
                                    </li>
                                ))}
                            </ul>
                        )}
                    </div>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="grid grid-cols-2 gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-lg shadow-slate-900/5 lg:grid-cols-4 -mt-2 translate-y-6">
                    {stats.map((item) => (
                        <div key={item.label} className="text-center">
                            <p className="text-2xl font-extrabold text-slate-900">
                                {item.value.toLocaleString('id-ID')}
                            </p>
                            <p className="mt-0.5 text-xs font-medium text-slate-500">
                                {item.label}
                            </p>
                        </div>
                    ))}
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 pt-20 pb-6 sm:px-6 lg:px-8">
                <p className="text-xs font-bold tracking-widest text-amber-700 uppercase">
                    Kompetensi Keahlian
                </p>
                <h2 className="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                    Jurusan di {school.nama}
                </h2>

                {concentrations.length > 0 ? (
                    <div className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        {concentrations.map((concentration) => (
                            <article
                                key={concentration.id}
                                className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                            >
                                <div className="flex items-center justify-between gap-3">
                                    <span className="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-900 text-amber-400">
                                        <Wrench className="h-5 w-5" />
                                    </span>
                                    {concentration.kode && (
                                        <span className="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                            {concentration.kode}
                                        </span>
                                    )}
                                </div>
                                <h3 className="mt-4 text-lg font-bold text-slate-900">
                                    {concentration.nama}
                                </h3>
                                {(concentration.bidang || concentration.program) && (
                                    <p className="mt-1 text-xs font-medium text-slate-500">
                                        {[concentration.bidang, concentration.program]
                                            .filter(Boolean)
                                            .join(' › ')}
                                    </p>
                                )}
                                <p className="mt-3 text-sm leading-relaxed text-slate-600">
                                    {concentration.deskripsi ??
                                        'Program keahlian yang diselenggarakan sekolah dengan pembelajaran berbasis praktik dan kemitraan industri.'}
                                </p>
                            </article>
                        ))}
                    </div>
                ) : (
                    <div className="mt-8">
                        <EmptyState pesan="Belum ada kompetensi keahlian yang ditampilkan untuk sekolah ini." />
                    </div>
                )}
            </section>

            <section className="mx-auto grid max-w-7xl gap-12 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:px-8">
                <div>
                    <div className="flex items-end justify-between gap-4">
                        <h2 className="flex items-center gap-2 text-2xl font-extrabold tracking-tight text-slate-900">
                            <Megaphone className="h-6 w-6 text-amber-600" />
                            Pengumuman Sekolah
                        </h2>
                        <Link
                            href={announcements({ query: { sekolah: school.id } })}
                            className="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800"
                        >
                            Semua
                            <ArrowRight className="h-4 w-4" />
                        </Link>
                    </div>
                    <div className="mt-6 space-y-5">
                        {latestAnnouncements.length > 0 ? (
                            latestAnnouncements.map((item) => (
                                <AnnouncementCard key={item.id} announcement={item} />
                            ))
                        ) : (
                            <EmptyState pesan="Belum ada pengumuman yang diterbitkan sekolah ini." />
                        )}
                    </div>
                </div>

                <div>
                    <div className="flex items-end justify-between gap-4">
                        <h2 className="flex items-center gap-2 text-2xl font-extrabold tracking-tight text-slate-900">
                            <Briefcase className="h-6 w-6 text-amber-600" />
                            Lowongan BKK
                        </h2>
                        <Link
                            href={vacancies({ query: { sekolah: school.id } })}
                            className="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800"
                        >
                            Semua
                            <ArrowRight className="h-4 w-4" />
                        </Link>
                    </div>
                    <div className="mt-6 space-y-5">
                        {latestVacancies.length > 0 ? (
                            latestVacancies.map((item) => (
                                <VacancyCard key={item.id} vacancy={item} />
                            ))
                        ) : (
                            <EmptyState pesan="Belum ada lowongan kerja yang dibuka melalui BKK sekolah ini." />
                        )}
                    </div>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
                <div className="flex flex-col items-start justify-between gap-5 rounded-3xl bg-slate-900 px-6 py-10 text-white sm:px-10 lg:flex-row lg:items-center">
                    <div>
                        <h2 className="flex items-center gap-2.5 text-2xl font-extrabold tracking-tight">
                            <Users className="h-6 w-6 text-amber-400" />
                            Ingin mendaftar di {school.nama}?
                        </h2>
                        <p className="mt-2 max-w-xl text-sm leading-relaxed text-slate-300">
                            Informasi penerimaan peserta didik baru, persyaratan,
                            dan kontak panitia dapat dilihat pada halaman PPDB
                            kami.
                        </p>
                    </div>
                    <div className="flex flex-wrap gap-3">
                        <Link
                            href="/ppdb"
                            className="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-amber-600"
                        >
                            Info PPDB
                            <ArrowRight className="h-4 w-4" />
                        </Link>
                        {school.telepon && (
                            <a
                                href={`tel:${school.telepon.replace(/\s+/g, '')}`}
                                className="inline-flex items-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/25 ring-inset transition-colors hover:bg-white/20"
                            >
                                <Phone className="h-4 w-4" />
                                Hubungi Sekolah
                            </a>
                        )}
                    </div>
                </div>
                <p className="mt-6 flex items-center gap-2 text-xs text-slate-400">
                    <Building2 className="h-3.5 w-3.5" />
                    {school.yayasan ?? 'Yayasan penyelenggara pendidikan'}
                </p>
            </section>
        </>
    );
}
