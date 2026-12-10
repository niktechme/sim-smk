import { Head } from '@inertiajs/react';

type Presensi = {
    tanggal: string;
    status: string;
};

type Nilai = {
    mata_pelajaran: string | null;
    jenis: string;
    nilai: number;
};

type Tagihan = {
    keterangan: string;
    jumlah: number;
    terbayar: number;
    sisa: number;
    status: string;
    jatuh_tempo: string | null;
};

type Anak = {
    id: number;
    nama: string;
    nisn: string | null;
    sekolah: string | null;
    rombel: string | null;
    presensi: Presensi[];
    nilai: Nilai[];
    tagihan: Tagihan[];
};

type Pengumuman = {
    judul: string;
    isi: string;
    diterbitkan_pada: string | null;
};

function formatRupiah(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
}

export default function PortalOrangTua({
    children,
    announcements,
}: {
    children: Anak[];
    announcements: Pengumuman[];
}) {
    return (
        <>
            <Head title="Portal Orang Tua" />
            <div className="flex flex-col gap-6 p-4 md:p-6">
                <div>
                    <h1 className="text-2xl font-semibold">Portal Orang Tua</h1>
                    <p className="text-sm text-muted-foreground">
                        Pantau presensi, nilai, dan tagihan anak Anda.
                    </p>
                </div>

                {announcements.length > 0 && (
                    <section className="rounded-xl border p-4">
                        <h2 className="text-lg font-semibold">Pengumuman Sekolah</h2>
                        <div className="mt-3 space-y-3">
                            {announcements.map((item, index) => (
                                <article key={index}>
                                    <h3 className="font-medium">{item.judul}</h3>
                                    <p className="text-sm whitespace-pre-line">{item.isi}</p>
                                    {item.diterbitkan_pada && (
                                        <p className="text-xs text-muted-foreground">
                                            {item.diterbitkan_pada}
                                        </p>
                                    )}
                                </article>
                            ))}
                        </div>
                    </section>
                )}

                {children.length === 0 ? (
                    <p className="rounded-xl border p-4">
                        Belum ada data anak yang terhubung dengan akun Anda. Hubungi
                        pihak sekolah untuk menautkan akun orang tua.
                    </p>
                ) : (
                    children.map((anak) => (
                        <section key={anak.id} className="rounded-xl border p-4">
                            <h2 className="text-lg font-semibold">{anak.nama}</h2>
                            <p className="text-sm text-muted-foreground">
                                {anak.sekolah ?? '-'} · {anak.rombel ?? 'Belum memiliki rombel'}
                                {anak.nisn ? ` · NISN ${anak.nisn}` : ''}
                            </p>

                            <div className="mt-4 grid gap-6 lg:grid-cols-3">
                                <div>
                                    <h3 className="font-medium">Presensi Terakhir</h3>
                                    {anak.presensi.length === 0 ? (
                                        <p className="mt-2 text-sm text-muted-foreground">Belum ada data presensi.</p>
                                    ) : (
                                        <ul className="mt-2 space-y-1 text-sm">
                                            {anak.presensi.map((item, index) => (
                                                <li key={index} className="flex justify-between">
                                                    <span>{item.tanggal}</span>
                                                    <span>{item.status}</span>
                                                </li>
                                            ))}
                                        </ul>
                                    )}
                                </div>

                                <div>
                                    <h3 className="font-medium">Nilai Terakhir</h3>
                                    {anak.nilai.length === 0 ? (
                                        <p className="mt-2 text-sm text-muted-foreground">Belum ada data nilai.</p>
                                    ) : (
                                        <ul className="mt-2 space-y-1 text-sm">
                                            {anak.nilai.map((item, index) => (
                                                <li key={index} className="flex justify-between">
                                                    <span>{item.mata_pelajaran ?? '-'}</span>
                                                    <span>{item.nilai}</span>
                                                </li>
                                            ))}
                                        </ul>
                                    )}
                                </div>

                                <div>
                                    <h3 className="font-medium">Tagihan</h3>
                                    {anak.tagihan.length === 0 ? (
                                        <p className="mt-2 text-sm text-muted-foreground">Tidak ada tagihan.</p>
                                    ) : (
                                        <ul className="mt-2 space-y-2 text-sm">
                                            {anak.tagihan.map((item, index) => (
                                                <li key={index}>
                                                    <div className="flex justify-between">
                                                        <span>{item.keterangan}</span>
                                                        <span>
                                                            {item.status === 'lunas'
                                                                ? 'Lunas'
                                                                : 'Belum Lunas'}
                                                        </span>
                                                    </div>
                                                    <p className="text-muted-foreground">
                                                        Sisa {formatRupiah(item.sisa)}
                                                        {item.jatuh_tempo
                                                            ? ` · Jatuh tempo ${item.jatuh_tempo}`
                                                            : ''}
                                                    </p>
                                                </li>
                                            ))}
                                        </ul>
                                    )}
                                </div>
                            </div>
                        </section>
                    ))
                )}
            </div>
        </>
    );
}

PortalOrangTua.layout = {
    breadcrumbs: [
        {
            title: 'Portal Orang Tua',
            href: '/portal-orang-tua',
        },
    ],
};
