import { Head, Link } from '@inertiajs/react';
import {
    ArrowLeft,
    ArrowRight,
    Briefcase,
    Building2,
    Clock,
    MapPin,
} from 'lucide-react';
import { VacancyCard } from '@/components/public/cards';
import { school, vacancies } from '@/routes/public';
import type { VacancyCardData, VacancyDetail as VacancyDetailData } from '@/types/public';

type Props = {
    vacancy: VacancyDetailData;
    latest: VacancyCardData[];
};

export default function VacancyDetail({ vacancy, latest }: Props) {
    const metaItems = [
        vacancy.perusahaan
            ? { icon: Building2, label: 'Perusahaan', value: vacancy.perusahaan }
            : null,
        vacancy.lokasi ? { icon: MapPin, label: 'Lokasi', value: vacancy.lokasi } : null,
        vacancy.jenis ? { icon: Briefcase, label: 'Jenis Pekerjaan', value: vacancy.jenis } : null,
        vacancy.batas_lamaran
            ? { icon: Clock, label: 'Batas Lamaran', value: vacancy.batas_lamaran }
            : null,
    ].filter((item) => item !== null);

    return (
        <>
            <Head title={`${vacancy.judul} — Lowongan BKK`} />

            <article className="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
                <Link
                    href={vacancies()}
                    className="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-amber-700"
                >
                    <ArrowLeft className="h-4 w-4" />
                    Kembali ke Lowongan
                </Link>

                <div className="mt-6 flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h1 className="text-3xl leading-tight font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                            {vacancy.judul}
                        </h1>
                        {vacancy.sekolah && (
                            <p className="mt-3 text-sm text-slate-500">
                                Dibuka melalui BKK{' '}
                                <Link
                                    href={school(vacancy.sekolah_id)}
                                    className="font-semibold text-amber-700 hover:text-amber-800"
                                >
                                    {vacancy.sekolah}
                                </Link>
                            </p>
                        )}
                    </div>
                    {vacancy.batas_lamaran && (
                        <span className="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3.5 py-1.5 text-sm font-semibold text-amber-700 ring-1 ring-amber-200 ring-inset">
                            <Clock className="h-4 w-4" />
                            Berlaku s.d. {vacancy.batas_lamaran}
                        </span>
                    )}
                </div>

                {metaItems.length > 0 && (
                    <dl className="mt-8 grid gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 sm:grid-cols-2">
                        {metaItems.map((item) => (
                            <div key={item.label} className="flex items-start gap-3">
                                <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-amber-700 ring-1 ring-slate-200">
                                    <item.icon className="h-4.5 w-4.5" />
                                </span>
                                <span>
                                    <dt className="text-xs font-semibold tracking-wide text-slate-500 uppercase">
                                        {item.label}
                                    </dt>
                                    <dd className="mt-0.5 text-sm font-semibold text-slate-800">
                                        {item.value}
                                    </dd>
                                </span>
                            </div>
                        ))}
                    </dl>
                )}

                {vacancy.deskripsi && (
                    <section className="mt-10">
                        <h2 className="text-xl font-bold text-slate-900">Deskripsi Pekerjaan</h2>
                        <p className="mt-3 leading-relaxed whitespace-pre-line text-slate-700">
                            {vacancy.deskripsi}
                        </p>
                    </section>
                )}

                {vacancy.persyaratan && (
                    <section className="mt-10">
                        <h2 className="text-xl font-bold text-slate-900">Persyaratan</h2>
                        <p className="mt-3 leading-relaxed whitespace-pre-line text-slate-700">
                            {vacancy.persyaratan}
                        </p>
                    </section>
                )}

                <div className="mt-10 flex flex-col items-start justify-between gap-4 rounded-2xl bg-slate-900 px-6 py-6 text-white sm:flex-row sm:items-center">
                    <p className="text-sm leading-relaxed text-slate-300">
                        Tertarik melamar? Hubungi Bursa Kerja Khusus sekolah
                        terkait melalui kontak pada profil sekolah, atau datang
                        langsung ke sekolah selama jam layanan.
                    </p>
                    <Link
                        href={school(vacancy.sekolah_id)}
                        className="inline-flex shrink-0 items-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-amber-600"
                    >
                        Profil Sekolah
                        <ArrowRight className="h-4 w-4" />
                    </Link>
                </div>
            </article>

            {latest.length > 0 && (
                <section className="border-t border-slate-200 bg-slate-50">
                    <div className="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                        <h2 className="text-2xl font-extrabold tracking-tight text-slate-900">
                            Lowongan Lainnya
                        </h2>
                        <div className="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            {latest.map((item) => (
                                <VacancyCard key={item.id} vacancy={item} />
                            ))}
                        </div>
                    </div>
                </section>
            )}
        </>
    );
}
