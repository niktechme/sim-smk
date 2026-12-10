import { Head, Link } from '@inertiajs/react';
import {
    ArrowRight,
    Award,
    Building2,
    HeartHandshake,
    Mail,
    MapPin,
    Phone,
    ShieldCheck,
    Target,
} from 'lucide-react';
import { EmptyState } from '@/components/public/cards';
import { school } from '@/routes/public';
import type { SiteStats } from '@/types/public';

type OrganizationEntry = {
    id: number;
    nama: string;
    alamat: string | null;
    telepon: string | null;
    surel: string | null;
    sekolah: {
        id: number;
        nama: string;
        alamat: string | null;
    }[];
};

type Props = {
    organizations: OrganizationEntry[];
    stats: SiteStats;
};

const VALUES = [
    {
        icon: ShieldCheck,
        title: 'Integritas',
        description:
            'Menjalankan amanah pendidikan dengan tata kelola yang transparan dan dapat dipertanggungjawabkan.',
    },
    {
        icon: Target,
        title: 'Kompeten',
        description:
            'Pembelajaran berbasis praktik dan kemitraan industri agar lulusan siap kerja dan siap melanjutkan pendidikan.',
    },
    {
        icon: Award,
        title: 'Berkarakter',
        description:
            'Pembinaan sikap, kedisiplinan, dan etos kerja pada setiap peserta didik di lingkungan sekolah.',
    },
    {
        icon: HeartHandshake,
        title: 'Kolaboratif',
        description:
            'Bermitra erat dengan dunia usaha dan dunia industri, orang tua, serta masyarakat sekitar sekolah.',
    },
];

export default function About({ organizations, stats }: Props) {
    return (
        <>
            <Head title="Tentang Yayasan" />

            <section className="relative overflow-hidden bg-slate-900 text-white">
                <div className="pointer-events-none absolute -top-32 -right-24 h-80 w-80 rounded-full bg-amber-500/20 blur-3xl" />
                <div className="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                    <p className="text-xs font-bold tracking-widest text-amber-400 uppercase">
                        Tentang Kami
                    </p>
                    <h1 className="mt-3 max-w-3xl text-4xl font-extrabold tracking-tight sm:text-5xl">
                        Yayasan Penyelenggara Pendidikan Vokasi
                    </h1>
                    <p className="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        Kami menaungi sekolah menengah kejuruan yang berkomitmen
                        mencetak lulusan yang kompeten, berkarakter, dan siap
                        bersaing di dunia kerja maupun melanjutkan ke jenjang
                        yang lebih tinggi.
                    </p>
                    <div className="mt-10 grid max-w-2xl grid-cols-3 gap-4">
                        {[
                            { label: 'Sekolah', value: stats.sekolah },
                            { label: 'Peserta Didik', value: stats.siswa },
                            { label: 'Mitra Industri', value: stats.mitra },
                        ].map((item) => (
                            <div
                                key={item.label}
                                className="rounded-2xl bg-white/10 px-4 py-4 ring-1 ring-white/15 ring-inset"
                            >
                                <p className="text-2xl font-extrabold">
                                    {item.value.toLocaleString('id-ID')}
                                </p>
                                <p className="mt-0.5 text-xs font-medium text-slate-300">
                                    {item.label}
                                </p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <p className="text-xs font-bold tracking-widest text-amber-700 uppercase">
                    Nilai yang Kami Pegang
                </p>
                <h2 className="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                    Empat Pilar Pendidikan Kami
                </h2>
                <div className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    {VALUES.map((value) => (
                        <article
                            key={value.title}
                            className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                        >
                            <span className="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700 ring-1 ring-amber-100 ring-inset">
                                <value.icon className="h-5 w-5" />
                            </span>
                            <h3 className="mt-4 font-bold text-slate-900">{value.title}</h3>
                            <p className="mt-2 text-sm leading-relaxed text-slate-600">
                                {value.description}
                            </p>
                        </article>
                    ))}
                </div>
            </section>

            <section className="border-t border-slate-200 bg-slate-50">
                <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                    <p className="text-xs font-bold tracking-widest text-amber-700 uppercase">
                        Profil Yayasan
                    </p>
                    <h2 className="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                        Yayasan dan Sekolah di Bawah Naungannya
                    </h2>

                    {organizations.length > 0 ? (
                        <div className="mt-8 space-y-6">
                            {organizations.map((organization) => (
                                <article
                                    key={organization.id}
                                    className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
                                >
                                    <div className="flex flex-wrap items-start justify-between gap-4">
                                        <div>
                                            <h3 className="flex items-center gap-2.5 text-xl font-bold text-slate-900">
                                                <Building2 className="h-5 w-5 text-amber-700" />
                                                {organization.nama}
                                            </h3>
                                            <ul className="mt-3 space-y-1.5 text-sm text-slate-600">
                                                {organization.alamat && (
                                                    <li className="flex items-center gap-2">
                                                        <MapPin className="h-4 w-4 text-slate-400" />
                                                        {organization.alamat}
                                                    </li>
                                                )}
                                                {organization.telepon && (
                                                    <li className="flex items-center gap-2">
                                                        <Phone className="h-4 w-4 text-slate-400" />
                                                        {organization.telepon}
                                                    </li>
                                                )}
                                                {organization.surel && (
                                                    <li className="flex items-center gap-2">
                                                        <Mail className="h-4 w-4 text-slate-400" />
                                                        {organization.surel}
                                                    </li>
                                                )}
                                            </ul>
                                        </div>
                                    </div>

                                    {organization.sekolah.length > 0 ? (
                                        <ul className="mt-6 grid gap-3 sm:grid-cols-2">
                                            {organization.sekolah.map((item) => (
                                                <li key={item.id}>
                                                    <Link
                                                        href={school(item.id)}
                                                        className="group flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 transition-colors hover:border-amber-300 hover:bg-amber-50"
                                                    >
                                                        <span>
                                                            <span className="block text-sm font-bold text-slate-900 group-hover:text-amber-800">
                                                                {item.nama}
                                                            </span>
                                                            {item.alamat && (
                                                                <span className="mt-0.5 block text-xs text-slate-500">
                                                                    {item.alamat}
                                                                </span>
                                                            )}
                                                        </span>
                                                        <ArrowRight className="h-4 w-4 shrink-0 text-amber-700" />
                                                    </Link>
                                                </li>
                                            ))}
                                        </ul>
                                    ) : (
                                        <p className="mt-5 text-sm text-slate-500">
                                            Belum ada sekolah aktif di bawah yayasan ini.
                                        </p>
                                    )}
                                </article>
                            ))}
                        </div>
                    ) : (
                        <div className="mt-8">
                            <EmptyState pesan="Belum ada data yayasan yang ditampilkan." />
                        </div>
                    )}
                </div>
            </section>
        </>
    );
}
