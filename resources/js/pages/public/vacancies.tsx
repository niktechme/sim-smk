import { Head, router } from '@inertiajs/react';
import { Briefcase } from 'lucide-react';
import { EmptyState, VacancyCard } from '@/components/public/cards';
import { vacancies } from '@/routes/public';
import type { SchoolOption, VacancyCardData } from '@/types/public';

type Props = {
    vacancies: VacancyCardData[];
    schools: SchoolOption[];
    selectedSchool: number | null;
};

export default function Vacancies({ vacancies: items, schools, selectedSchool }: Props) {
    return (
        <>
            <Head title="Lowongan Kerja BKK" />

            <section className="bg-slate-900 text-white">
                <div className="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                    <p className="flex items-center gap-2 text-xs font-bold tracking-widest text-amber-400 uppercase">
                        <Briefcase className="h-4 w-4" />
                        Bursa Kerja Khusus
                    </p>
                    <h1 className="mt-3 text-4xl font-extrabold tracking-tight">
                        Lowongan Kerja BKK
                    </h1>
                    <p className="mt-3 max-w-2xl text-base leading-relaxed text-slate-300">
                        Kesempatan kerja dari mitra industri yang bekerja sama
                        dengan sekolah kami. Perhatikan batas waktu lamaran pada
                        setiap lowongan.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <div className="flex flex-wrap items-center gap-3">
                    <label htmlFor="filter-sekolah-lowongan" className="text-sm font-semibold text-slate-700">
                        Filter sekolah
                    </label>
                    <select
                        id="filter-sekolah-lowongan"
                        value={selectedSchool ?? ''}
                        onChange={(event) => {
                            const value = event.target.value;
                            router.get(
                                vacancies().url,
                                value ? { sekolah: value } : {},
                                { preserveScroll: true, preserveState: true },
                            );
                        }}
                        className="w-full max-w-xs rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 shadow-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 focus:outline-none"
                    >
                        <option value="">Semua Sekolah</option>
                        {schools.map((school) => (
                            <option key={school.id} value={school.id}>
                                {school.nama}
                            </option>
                        ))}
                    </select>
                </div>

                {items.length > 0 ? (
                    <div className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        {items.map((item) => (
                            <VacancyCard key={item.id} vacancy={item} />
                        ))}
                    </div>
                ) : (
                    <div className="mt-8">
                        <EmptyState pesan="Belum ada lowongan kerja yang sedang dibuka." />
                    </div>
                )}
            </section>
        </>
    );
}
