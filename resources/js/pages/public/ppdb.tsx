import { Head, Link } from '@inertiajs/react';
import {
    ArrowRight,
    ClipboardList,
    FileText,
    Mail,
    MapPin,
    Phone,
    Search,
    UserCheck,
} from 'lucide-react';
import { EmptyState, schoolInitials } from '@/components/public/cards';
import { school } from '@/routes/public';
import type { SchoolCard } from '@/types/public';

type Props = {
    schools: SchoolCard[];
};

const STEPS = [
    {
        icon: Search,
        title: 'Kunjungi Profil Sekolah',
        description:
            'Pilih sekolah dan kompetensi keahlian yang sesuai dengan minat dan bakat calon peserta didik.',
    },
    {
        icon: FileText,
        title: 'Siapkan Berkas Persyaratan',
        description:
            'Umumnya diperlukan fotokopi ijazah atau surat keterangan lulus, kartu keluarga, akta kelahiran, dan pas foto terbaru.',
    },
    {
        icon: ClipboardList,
        title: 'Hubungi Panitia PPDB',
        description:
            'Datang langsung ke sekolah atau hubungi kontak resmi sekolah untuk mendapatkan formulir dan jadwal pendaftaran.',
    },
    {
        icon: UserCheck,
        title: 'Ikuti Seleksi & Daftar Ulang',
        description:
            'Panitia akan menyampaikan hasil seleksi dan jadwal daftar ulang bagi calon peserta didik yang dinyatakan diterima.',
    },
];

export default function Ppdb({ schools }: Props) {
    return (
        <>
            <Head title="PPDB — Penerimaan Peserta Didik Baru" />

            <section className="relative overflow-hidden bg-slate-900 text-white">
                <div className="pointer-events-none absolute -top-32 -left-24 h-80 w-80 rounded-full bg-amber-500/20 blur-3xl" />
                <div className="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                    <p className="text-xs font-bold tracking-widest text-amber-400 uppercase">
                        PPDB
                    </p>
                    <h1 className="mt-3 max-w-3xl text-4xl font-extrabold tracking-tight sm:text-5xl">
                        Penerimaan Peserta Didik Baru
                    </h1>
                    <p className="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        Bergabunglah dengan sekolah vokasi kami. Pilih sekolah
                        tujuan, siapkan berkas persyaratan, lalu hubungi panitia
                        PPDB sekolah untuk proses pendaftaran resmi.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <p className="text-xs font-bold tracking-widest text-amber-700 uppercase">
                    Langkah Pendaftaran
                </p>
                <h2 className="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                    Cara Mendaftar
                </h2>
                <div className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    {STEPS.map((step, index) => (
                        <article
                            key={step.title}
                            className="relative rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                        >
                            <span className="absolute top-5 right-5 text-sm font-extrabold text-slate-200">
                                {String(index + 1).padStart(2, '0')}
                            </span>
                            <span className="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-900 text-amber-400">
                                <step.icon className="h-5 w-5" />
                            </span>
                            <h3 className="mt-4 font-bold text-slate-900">{step.title}</h3>
                            <p className="mt-2 text-sm leading-relaxed text-slate-600">
                                {step.description}
                            </p>
                        </article>
                    ))}
                </div>
                <p className="mt-5 text-xs text-slate-500">
                    Persyaratan dan jadwal resmi mengikuti pengumuman masing-masing
                    sekolah. Pastikan hanya mengikuti informasi dari kontak resmi
                    sekolah.
                </p>
            </section>

            <section className="border-t border-slate-200 bg-slate-50">
                <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                    <p className="text-xs font-bold tracking-widest text-amber-700 uppercase">
                        Pilih Sekolah Tujuan
                    </p>
                    <h2 className="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                        Sekolah Penerima PPDB
                    </h2>

                    {schools.length > 0 ? (
                        <div className="mt-8 grid gap-5 md:grid-cols-2">
                            {schools.map((item) => (
                                <article
                                    key={item.id}
                                    className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                                >
                                    <div className="flex items-start gap-4">
                                        {item.logo_url ? (
                                            <img
                                                src={item.logo_url}
                                                alt={`Logo ${item.nama}`}
                                                className="h-14 w-14 shrink-0 rounded-2xl object-contain ring-1 ring-slate-200"
                                            />
                                        ) : (
                                            <span className="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-slate-900 text-lg font-bold text-amber-400">
                                                {schoolInitials(item.nama)}
                                            </span>
                                        )}
                                        <div className="min-w-0">
                                            <h3 className="text-lg font-bold text-slate-900">
                                                {item.nama}
                                            </h3>
                                            <p className="mt-0.5 text-sm text-slate-500">
                                                {item.yayasan}
                                            </p>
                                        </div>
                                    </div>

                                    <ul className="mt-4 space-y-1.5 text-sm text-slate-600">
                                        {item.alamat && (
                                            <li className="flex items-start gap-2">
                                                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                                                {item.alamat}
                                            </li>
                                        )}
                                        {item.telepon && (
                                            <li className="flex items-center gap-2">
                                                <Phone className="h-4 w-4 shrink-0 text-slate-400" />
                                                {item.telepon}
                                            </li>
                                        )}
                                        {item.surel && (
                                            <li className="flex items-center gap-2">
                                                <Mail className="h-4 w-4 shrink-0 text-slate-400" />
                                                <span className="truncate">{item.surel}</span>
                                            </li>
                                        )}
                                    </ul>

                                    {item.konsentrasi.length > 0 && (
                                        <div className="mt-4 flex flex-wrap gap-2">
                                            {item.konsentrasi.map((name) => (
                                                <span
                                                    key={name}
                                                    className="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700"
                                                >
                                                    {name}
                                                </span>
                                            ))}
                                        </div>
                                    )}

                                    <Link
                                        href={school(item.id)}
                                        className="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 hover:text-amber-800"
                                    >
                                        Lihat Profil & Kontak Sekolah
                                        <ArrowRight className="h-4 w-4" />
                                    </Link>
                                </article>
                            ))}
                        </div>
                    ) : (
                        <div className="mt-8">
                            <EmptyState pesan="Belum ada sekolah aktif yang membuka PPDB." />
                        </div>
                    )}
                </div>
            </section>
        </>
    );
}
