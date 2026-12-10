import { Head, Link } from '@inertiajs/react';
import {
    ArrowRight,
    Briefcase,
    Building2,
    GraduationCap,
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
import { announcements, ppdb, school, vacancies } from '@/routes/public';
import type {
    AnnouncementCardData,
    OrganizationSummary,
    SchoolCard,
    SiteStats,
    VacancyCardData,
} from '@/types/public';

type Props = {
    organization: OrganizationSummary | null;
    schools: SchoolCard[];
    announcements: AnnouncementCardData[];
    vacancies: VacancyCardData[];
    stats: SiteStats;
};

const CONCENTRATION_ICONS = [Wrench, GraduationCap, Briefcase, Building2];

export default function Home({
    organization,
    schools,
    announcements: latestAnnouncements,
    vacancies: latestVacancies,
    stats,
}: Props) {
    const concentrationNames = Array.from(
        new Set(schools.flatMap((school) => school.konsentrasi)),
    );

    const statItems = [
        { label: 'Sekolah Mitra', value: stats.sekolah, icon: GraduationCap },
        { label: 'Peserta Didik', value: stats.siswa, icon: Users },
        { label: 'Guru & Tendik', value: stats.gtk, icon: Briefcase },
        { label: 'Mitra Industri', value: stats.mitra, icon: Building2 },
    ];

    return (
        <>
            <Head title="Beranda" />

            {/* Hero */}
            <section className="relative overflow-hidden bg-slate-900 text-white">
                <div className="pointer-events-none absolute -top-32 -right-32 h-96 w-96 rounded-full bg-amber-500/20 blur-3xl" />
                <div className="pointer-events-none absolute -bottom-40 -left-24 h-96 w-96 rounded-full bg-sky-500/20 blur-3xl" />
                <div className="relative mx-auto max-w-7xl px-4 pt-16 pb-24 sm:px-6 lg:px-8 lg:pt-24 lg:pb-32">
                    <span className="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-wide ring-1 ring-white/20 ring-inset">
                        <GraduationCap className="h-4 w-4 text-amber-400" />
                        {organization?.nama ?? 'Yayasan Pendidikan'}
                    </span>
                    <h1 className="mt-6 max-w-3xl text-4xl leading-tight font-extrabold tracking-tight sm:text-5xl">
                        Mewujudkan Lulusan Vokasi yang{' '}
                        <span className="text-amber-400">Kompeten</span> dan
                        Berkarakter
                    </h1>
                    <p className="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        Website resmi sekolah-sekolah di bawah naungan{' '}
                        {organization?.nama ?? 'yayasan'} — berisi profil
                        sekolah, kompetensi keahlian, pengumuman terbaru,
                        lowongan kerja BKK, dan informasi penerimaan peserta
                        didik baru.
                    </p>
                    <div className="mt-8 flex flex-wrap gap-3">
                        <a
                            href="#sekolah"
                            className="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-amber-500/25 transition-colors hover:bg-amber-600"
                        >
                            Jelajahi Sekolah
                            <ArrowRight className="h-4 w-4" />
                        </a>
                        <Link
                            href={ppdb()}
                            className="inline-flex items-center gap-2 rounded-xl bg-white/10 px-6 py-3 text-sm font-semibold text-white ring-1 ring-white/25 ring-inset transition-colors hover:bg-white/20"
                        >
                            Info PPDB
                        </Link>
                    </div>
                </div>
            </section>

            {/* Statistik */}
            <section className="relative z-10 mx-auto -mt-12 max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="grid grid-cols-2 gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-lg shadow-slate-900/5 lg:grid-cols-4">
                    {statItems.map((item) => (
                        <div key={item.label} className="flex items-center gap-3.5">
                            <span className="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700 ring-1 ring-amber-100 ring-inset">
                                <item.icon className="h-5 w-5" />
                            </span>
                            <span>
                                <span className="block text-xl font-extrabold text-slate-900">
                                    {item.value.toLocaleString('id-ID')}
                                </span>
                                <span className="block text-xs font-medium text-slate-500">
                                    {item.label}
                                </span>
                            </span>
                        </div>
                    ))}
                </div>
            </section>

            {/* Sekolah */}
            <section id="sekolah" className="mx-auto max-w-7xl scroll-mt-24 px-4 py-16 sm:px-6 lg:px-8">
                <div className="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p className="text-xs font-bold tracking-widest text-amber-700 uppercase">
                            Sekolah Kami
                        </p>
                        <h2 className="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                            Sekolah di Bawah Naungan Yayasan
                        </h2>
                    </div>
                </div>

                {schools.length > 0 ? (
                    <div className="mt-8 grid gap-6 md:grid-cols-2">
                        {schools.map((school) => (
                            <article
                                key={school.id}
                                className="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition-all hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-md"
                            >
                                <div className="flex items-start gap-4">
                                    {school.logo_url ? (
                                        <img
                                            src={school.logo_url}
                                            alt={`Logo ${school.nama}`}
                                            className="h-14 w-14 shrink-0 rounded-2xl object-contain ring-1 ring-slate-200"
                                        />
                                    ) : (
                                        <span className="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-slate-900 text-lg font-bold text-amber-400">
                                            {schoolInitials(school.nama)}
                                        </span>
                                    )}
                                    <div className="min-w-0">
                                        <h3 className="text-xl font-bold text-slate-900">
                                            {school.nama}
                                        </h3>
                                        <p className="mt-0.5 text-sm text-slate-500">
                                            {school.yayasan}
                                            {school.npsn && ` • NPSN ${school.npsn}`}
                                        </p>
                                    </div>
                                </div>

                                <dl className="mt-5 space-y-2 text-sm text-slate-600">
                                    {school.alamat && (
                                        <div className="flex items-start gap-2.5">
                                            <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                                            <span>{school.alamat}</span>
                                        </div>
                                    )}
                                    {school.telepon && (
                                        <div className="flex items-center gap-2.5">
                                            <Phone className="h-4 w-4 shrink-0 text-slate-400" />
                                            <span>{school.telepon}</span>
                                        </div>
                                    )}
                                    {school.surel && (
                                        <div className="flex items-center gap-2.5">
                                            <Mail className="h-4 w-4 shrink-0 text-slate-400" />
                                            <span className="truncate">{school.surel}</span>
                                        </div>
                                    )}
                                </dl>

                                {school.konsentrasi.length > 0 && (
                                    <div className="mt-4 flex flex-wrap gap-2">
                                        {school.konsentrasi.map((name) => (
                                            <span
                                                key={name}
                                                className="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700"
                                            >
                                                {name}
                                            </span>
                                        ))}
                                    </div>
                                )}

                                <div className="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
                                    <p className="text-xs font-medium text-slate-500">
                                        {school.jumlah_siswa.toLocaleString('id-ID')} siswa •{' '}
                                        {school.jumlah_gtk.toLocaleString('id-ID')} GTK
                                    </p>
                                    <Link
                                        href={schoolRoute(school.id)}
                                        className="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800"
                                    >
                                        Profil Sekolah
                                        <ArrowRight className="h-4 w-4" />
                                    </Link>
                                </div>
                            </article>
                        ))}
                    </div>
                ) : (
                    <div className="mt-8">
                        <EmptyState pesan="Belum ada sekolah aktif yang ditampilkan." />
                    </div>
                )}
            </section>

            {/* Kompetensi keahlian */}
            {concentrationNames.length > 0 && (
                <section className="border-y border-slate-200 bg-slate-50">
                    <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                        <p className="text-xs font-bold tracking-widest text-amber-700 uppercase">
                            Kompetensi Keahlian
                        </p>
                        <h2 className="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                            Pilihan Jurusan Unggulan
                        </h2>
                        <div className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            {concentrationNames.map((name, index) => {
                                const Icon = CONCENTRATION_ICONS[index % CONCENTRATION_ICONS.length];
                                return (
                                    <div
                                        key={name}
                                        className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                                    >
                                        <span className="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-900 text-amber-400">
                                            <Icon className="h-5 w-5" />
                                        </span>
                                        <h3 className="mt-4 font-bold text-slate-900">{name}</h3>
                                    </div>
                                );
                            })}
                        </div>
                    </div>
                </section>
            )}

            {/* Pengumuman & Lowongan */}
            <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div className="grid gap-14 lg:grid-cols-2">
                    <div>
                        <div className="flex items-end justify-between gap-4">
                            <div>
                                <p className="flex items-center gap-2 text-xs font-bold tracking-widest text-amber-700 uppercase">
                                    <Megaphone className="h-4 w-4" />
                                    Pengumuman
                                </p>
                                <h2 className="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">
                                    Kabar Terbaru Sekolah
                                </h2>
                            </div>
                            <Link
                                href={announcements()}
                                className="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800"
                            >
                                Semua Pengumuman
                                <ArrowRight className="h-4 w-4" />
                            </Link>
                        </div>
                        <div className="mt-6 space-y-5">
                            {latestAnnouncements.length > 0 ? (
                                latestAnnouncements.map((item) => (
                                    <AnnouncementCard key={item.id} announcement={item} />
                                ))
                            ) : (
                                <EmptyState pesan="Belum ada pengumuman yang diterbitkan." />
                            )}
                        </div>
                    </div>

                    <div>
                        <div className="flex items-end justify-between gap-4">
                            <div>
                                <p className="flex items-center gap-2 text-xs font-bold tracking-widest text-amber-700 uppercase">
                                    <Briefcase className="h-4 w-4" />
                                    Bursa Kerja Khusus
                                </p>
                                <h2 className="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">
                                    Lowongan Kerja Terbaru
                                </h2>
                            </div>
                            <Link
                                href={vacancies()}
                                className="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800"
                            >
                                Semua Lowongan
                                <ArrowRight className="h-4 w-4" />
                            </Link>
                        </div>
                        <div className="mt-6 space-y-5">
                            {latestVacancies.length > 0 ? (
                                latestVacancies.map((item) => (
                                    <VacancyCard key={item.id} vacancy={item} />
                                ))
                            ) : (
                                <EmptyState pesan="Belum ada lowongan kerja yang dibuka." />
                            )}
                        </div>
                    </div>
                </div>
            </section>

            {/* CTA PPDB */}
            <section className="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
                <div className="relative overflow-hidden rounded-3xl bg-slate-900 px-6 py-12 text-center text-white sm:px-12">
                    <div className="pointer-events-none absolute -top-24 right-0 h-64 w-64 rounded-full bg-amber-500/25 blur-3xl" />
                    <div className="relative">
                        <h2 className="text-3xl font-extrabold tracking-tight">
                            Bergabung dengan Sekolah Kami
                        </h2>
                        <p className="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-slate-300 sm:text-base">
                            Pendaftaran peserta didik baru dibuka melalui jalur
                            resmi sekolah. Lihat persyaratan dan langkah
                            pendaftarannya.
                        </p>
                        <Link
                            href={ppdb()}
                            className="mt-7 inline-flex items-center gap-2 rounded-xl bg-amber-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-amber-500/25 transition-colors hover:bg-amber-600"
                        >
                            Lihat Info PPDB
                            <ArrowRight className="h-4 w-4" />
                        </Link>
                    </div>
                </div>
            </section>
        </>
    );
}

function schoolRoute(id: number) {
    return school(id);
}
