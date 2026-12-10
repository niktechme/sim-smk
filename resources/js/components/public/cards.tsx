import { Link } from '@inertiajs/react';
import {
    ArrowUpRight,
    Briefcase,
    Building2,
    CalendarDays,
    Clock,
    MapPin,
} from 'lucide-react';
import { announcement, vacancy } from '@/routes/public';
import type { AnnouncementCardData, VacancyCardData } from '@/types/public';

export function AnnouncementCard({ announcement: item }: { announcement: AnnouncementCardData }) {
    return (
        <Link
            href={announcement(item.id)}
            className="group flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition-all hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-md"
        >
            <div className="flex items-center gap-2 text-xs font-medium text-slate-500">
                <CalendarDays className="h-3.5 w-3.5 text-amber-600" />
                <span>{item.diterbitkan_pada ?? 'Tanpa tanggal'}</span>
                {item.sekolah && (
                    <>
                        <span aria-hidden>•</span>
                        <span className="inline-flex items-center gap-1">
                            <Building2 className="h-3.5 w-3.5" />
                            {item.sekolah}
                        </span>
                    </>
                )}
            </div>
            <h3 className="mt-3 text-lg leading-snug font-bold text-slate-900 group-hover:text-amber-700">
                {item.judul}
            </h3>
            <p className="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-slate-600">
                {item.ringkasan}
            </p>
            <span className="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-amber-700">
                Baca selengkapnya
                <ArrowUpRight className="h-4 w-4 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
            </span>
        </Link>
    );
}

export function VacancyCard({ vacancy: item }: { vacancy: VacancyCardData }) {
    return (
        <Link
            href={vacancy(item.id)}
            className="group flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition-all hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-md"
        >
            <div className="flex items-start justify-between gap-3">
                <span className="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-amber-400">
                    <Briefcase className="h-5 w-5" />
                </span>
                {item.batas_lamaran && (
                    <span className="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-200 ring-inset">
                        <Clock className="h-3.5 w-3.5" />
                        s.d. {item.batas_lamaran}
                    </span>
                )}
            </div>
            <h3 className="mt-4 text-lg leading-snug font-bold text-slate-900 group-hover:text-amber-700">
                {item.judul}
            </h3>
            <dl className="mt-3 space-y-1.5 text-sm text-slate-600">
                {item.perusahaan && (
                    <div className="flex items-center gap-2">
                        <Building2 className="h-4 w-4 shrink-0 text-slate-400" />
                        <span className="truncate">{item.perusahaan}</span>
                    </div>
                )}
                {item.lokasi && (
                    <div className="flex items-center gap-2">
                        <MapPin className="h-4 w-4 shrink-0 text-slate-400" />
                        <span className="truncate">{item.lokasi}</span>
                    </div>
                )}
                {item.jenis && (
                    <div className="flex items-center gap-2">
                        <Briefcase className="h-4 w-4 shrink-0 text-slate-400" />
                        <span className="truncate">{item.jenis}</span>
                    </div>
                )}
            </dl>
            {item.sekolah && (
                <p className="mt-4 border-t border-slate-100 pt-3 text-xs font-medium text-slate-500">
                    via BKK {item.sekolah}
                </p>
            )}
        </Link>
    );
}

export function EmptyState({ pesan }: { pesan: string }) {
    return (
        <div className="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
            <p className="text-sm font-medium text-slate-500">{pesan}</p>
        </div>
    );
}

export function schoolInitials(name: string): string {
    return name
        .split(/\s+/)
        .filter((word) => word.length > 0)
        .slice(0, 2)
        .map((word) => word.charAt(0).toUpperCase())
        .join('');
}
