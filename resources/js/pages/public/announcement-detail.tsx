import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, Building2, CalendarDays } from 'lucide-react';
import { AnnouncementCard } from '@/components/public/cards';
import { announcements, school } from '@/routes/public';
import type { AnnouncementCardData, AnnouncementDetail as AnnouncementDetailData } from '@/types/public';

type Props = {
    announcement: AnnouncementDetailData;
    latest: AnnouncementCardData[];
};

export default function AnnouncementDetail({ announcement, latest }: Props) {
    const paragraphs = announcement.isi.split(/\n{2,}/).filter(Boolean);

    return (
        <>
            <Head title={announcement.judul} />

            <article className="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
                <Link
                    href={announcements()}
                    className="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-amber-700"
                >
                    <ArrowLeft className="h-4 w-4" />
                    Kembali ke Pengumuman
                </Link>

                <h1 className="mt-6 text-3xl leading-tight font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    {announcement.judul}
                </h1>

                <div className="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 border-b border-slate-200 pb-6 text-sm text-slate-500">
                    {announcement.diterbitkan_pada && (
                        <span className="inline-flex items-center gap-1.5">
                            <CalendarDays className="h-4 w-4 text-amber-600" />
                            Diterbitkan {announcement.diterbitkan_pada}
                        </span>
                    )}
                    {announcement.sekolah && (
                        <Link
                            href={school(announcement.sekolah_id)}
                            className="inline-flex items-center gap-1.5 font-medium text-slate-700 hover:text-amber-700"
                        >
                            <Building2 className="h-4 w-4 text-amber-600" />
                            {announcement.sekolah}
                        </Link>
                    )}
                </div>

                <div className="mt-8 space-y-5">
                    {paragraphs.map((paragraph, index) => (
                        <p key={index} className="leading-relaxed whitespace-pre-line text-slate-700">
                            {paragraph}
                        </p>
                    ))}
                </div>
            </article>

            {latest.length > 0 && (
                <section className="border-t border-slate-200 bg-slate-50">
                    <div className="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                        <h2 className="text-2xl font-extrabold tracking-tight text-slate-900">
                            Pengumuman Lainnya
                        </h2>
                        <div className="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            {latest.map((item) => (
                                <AnnouncementCard key={item.id} announcement={item} />
                            ))}
                        </div>
                    </div>
                </section>
            )}
        </>
    );
}
