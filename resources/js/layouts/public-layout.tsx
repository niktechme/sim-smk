import { Link, usePage } from '@inertiajs/react';
import { GraduationCap, Menu, X } from 'lucide-react';
import { useState, type ReactNode } from 'react';
import { portalOrangTua } from '@/routes';
import {
    about,
    announcements,
    ppdb,
    vacancies,
} from '@/routes/public';
import { home } from '@/routes';
import { cn } from '@/lib/utils';

type NavItem = {
    label: string;
    href: ReturnType<typeof home>;
    match: string;
};

const NAV_ITEMS: NavItem[] = [
    { label: 'Beranda', href: home(), match: '/' },
    { label: 'Tentang', href: about(), match: '/tentang' },
    { label: 'Pengumuman', href: announcements(), match: '/pengumuman' },
    { label: 'Lowongan BKK', href: vacancies(), match: '/lowongan' },
];

export default function PublicLayout({ children }: { children: ReactNode }) {
    const [menuOpen, setMenuOpen] = useState(false);
    const url = usePage().url;

    const isActive = (match: string) =>
        match === '/' ? url === '/' : url.startsWith(match);

    return (
        <div className="flex min-h-screen flex-col bg-white font-sans text-slate-800 antialiased">
            <header className="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
                <div className="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <Link href={home()} className="flex items-center gap-3">
                        <span className="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-amber-400">
                            <GraduationCap className="h-6 w-6" />
                        </span>
                        <span className="leading-tight">
                            <span className="block text-base font-bold tracking-tight text-slate-900">
                                SIM SMK
                            </span>
                            <span className="block text-[11px] font-medium tracking-wide text-slate-500 uppercase">
                                Sistem Informasi Sekolah
                            </span>
                        </span>
                    </Link>

                    <nav className="hidden items-center gap-1 lg:flex">
                        {NAV_ITEMS.map((item) => (
                            <Link
                                key={item.label}
                                href={item.href}
                                className={cn(
                                    'rounded-lg px-3.5 py-2 text-sm font-medium transition-colors',
                                    isActive(item.match)
                                        ? 'bg-slate-100 text-slate-900'
                                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900',
                                )}
                            >
                                {item.label}
                            </Link>
                        ))}
                    </nav>

                    <div className="hidden items-center gap-2 lg:flex">
                        <Link
                            href={portalOrangTua()}
                            className="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900"
                        >
                            Portal Orang Tua
                        </Link>
                        <a
                            href="/admin/login"
                            className="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-amber-600"
                        >
                            Masuk Panel
                        </a>
                        <Link
                            href={ppdb()}
                            className="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-slate-800"
                        >
                            Info PPDB
                        </Link>
                    </div>

                    <button
                        type="button"
                        onClick={() => setMenuOpen((open) => !open)}
                        className="flex h-10 w-10 items-center justify-center rounded-lg text-slate-700 hover:bg-slate-100 lg:hidden"
                        aria-label="Buka menu"
                    >
                        {menuOpen ? <X className="h-6 w-6" /> : <Menu className="h-6 w-6" />}
                    </button>
                </div>

                {menuOpen && (
                    <nav className="border-t border-slate-100 px-4 py-3 lg:hidden">
                        <div className="flex flex-col gap-1">
                            {NAV_ITEMS.map((item) => (
                                <Link
                                    key={item.label}
                                    href={item.href}
                                    onClick={() => setMenuOpen(false)}
                                    className={cn(
                                        'rounded-lg px-3 py-2.5 text-sm font-medium',
                                        isActive(item.match)
                                            ? 'bg-slate-100 text-slate-900'
                                            : 'text-slate-600 hover:bg-slate-50',
                                    )}
                                >
                                    {item.label}
                                </Link>
                            ))}
                            <Link
                                href={ppdb()}
                                onClick={() => setMenuOpen(false)}
                                className="rounded-lg bg-slate-900 px-3 py-2.5 text-sm font-semibold text-white"
                            >
                                Info PPDB
                            </Link>
                            <Link
                                href={portalOrangTua()}
                                onClick={() => setMenuOpen(false)}
                                className="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50"
                            >
                                Portal Orang Tua
                            </Link>
                            <a
                                href="/admin/login"
                                className="rounded-lg bg-amber-500 px-3 py-2.5 text-sm font-semibold text-white"
                            >
                                Masuk Panel
                            </a>
                        </div>
                    </nav>
                )}
            </header>

            <main className="flex-1">{children}</main>

            <footer className="bg-slate-900 text-slate-300">
                <div className="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
                    <div>
                        <div className="flex items-center gap-3">
                            <span className="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-amber-400">
                                <GraduationCap className="h-6 w-6" />
                            </span>
                            <span className="leading-tight">
                                <span className="block text-base font-bold text-white">
                                    SIM SMK
                                </span>
                                <span className="block text-[11px] font-medium tracking-wide text-slate-400 uppercase">
                                    Sistem Informasi Sekolah
                                </span>
                            </span>
                        </div>
                        <p className="mt-4 text-sm leading-relaxed text-slate-400">
                            Platform informasi resmi yayasan dan sekolah mitra:
                            profil sekolah, kompetensi keahlian, pengumuman,
                            lowongan kerja BKK, dan informasi penerimaan peserta
                            didik baru.
                        </p>
                    </div>

                    <div>
                        <h3 className="text-sm font-bold tracking-wide text-white uppercase">
                            Navigasi
                        </h3>
                        <ul className="mt-4 space-y-2.5 text-sm">
                            {NAV_ITEMS.map((item) => (
                                <li key={item.label}>
                                    <Link href={item.href} className="transition-colors hover:text-amber-400">
                                        {item.label}
                                    </Link>
                                </li>
                            ))}
                            <li>
                                <Link href={ppdb()} className="transition-colors hover:text-amber-400">
                                    Penerimaan Peserta Didik Baru
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 className="text-sm font-bold tracking-wide text-white uppercase">
                            Layanan Online
                        </h3>
                        <ul className="mt-4 space-y-2.5 text-sm">
                            <li>
                                <Link href={portalOrangTua()} className="transition-colors hover:text-amber-400">
                                    Portal Orang Tua / Wali
                                </Link>
                            </li>
                            <li>
                                <a href="/admin/login" className="transition-colors hover:text-amber-400">
                                    Panel Administrasi Sekolah
                                </a>
                            </li>
                            <li>
                                <Link href={vacancies()} className="transition-colors hover:text-amber-400">
                                    Bursa Kerja Khusus (BKK)
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>
                <div className="border-t border-white/10">
                    <div className="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-slate-400 sm:px-6 md:flex-row lg:px-8">
                        <p>&copy; {new Date().getFullYear()} SIM SMK. Seluruh hak cipta dilindungi.</p>
                        <p>Website resmi yayasan dan sekolah mitra</p>
                    </div>
                </div>
            </footer>
        </div>
    );
}
