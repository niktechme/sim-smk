import { Head, router } from '@inertiajs/react';
import { Megaphone } from 'lucide-react';
import { AnnouncementCard, EmptyState } from '@/components/public/cards';
import { announcements } from '@/routes/public';
import type { AnnouncementCardData, SchoolOption } from '@/types/public';

type Props = {
    announcements: AnnouncementCardData[];
    schools: SchoolOption[];
    selectedSchool: number | null;
};

export default function Announcements({ announcements: items, schools, selectedSchool }: Props) {
    return (
        <>
            <Head title="Pengumuman Sekolah" />

            <section className="bg-slate-900 text-white">
                <div className="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                    <p className="flex items-center gap-2 text-xs font-bold tracking-widest text-amber-400 uppercase">
                        <Megaphone className="h-4 w-4" />
                        Pengumuman Resmi
                    </p>
                    <h1 className="mt-3 text-4xl font-extrabold tracking-tight">
                        Pengumuman Sekolah
                    </h1>
                    <p className="mt-3 max-w-2xl text-base leading-relaxed text-slate-300">
                        Informasi resmi yang diterbitkan sekolah untuk peserta
                        didik, orang tua/wali, guru, dan masyarakat umum.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <div className="flex flex-wrap items-center gap-3">
                    <label htmlFor="filter-sekolah" className="text-sm font-semibold text-slate-700">
                        Filter sekolah
                    </label>
                    <select
                        id="filter-sekolah"
                        value={selectedSchool ?? ''}
                        onChange={(event) => {
                            const value = event.target.value;
                            router.get(
                                announcements().url,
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
                            <AnnouncementCard key={item.id} announcement={item} />
                        ))}
                    </div>
                ) : (
                    <div className="mt-8">
                        <EmptyState pesan="Belum ada pengumuman yang diterbitkan untuk sekolah ini." />
                    </div>
                )}
            </section>
        </>
    );
}
