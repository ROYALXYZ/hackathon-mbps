import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, BarChart3, ChevronRight, ShieldCheck } from 'lucide-react';
import CanvasDots from '@/Components/CanvasDots';

const LogoGram = () => <img src="/asset/logo-gram.png" alt="Logo" className="h-6 w-6 object-contain"/>;

const items = [
    { label: 'Mahasiswa',     text: 'Akses dashboard & proses magang',       href: '/masuk/mahasiswa', icon: LogoGram   },
    { label: 'Admin / Prodi', text: 'Review proposal & rilis nilai',          href: '/login',           icon: ShieldCheck },
    { label: 'Kaprodi',       text: 'Monitoring & analitik magang prodi',     href: '/login',           icon: BarChart3   },
];

export default function LoginChoice() {
    return <>
        <Head title="Masuk | RAMA"/>
        <main className="relative grid min-h-screen place-items-center bg-[linear-gradient(135deg,#062b62,#046b79)] p-6 overflow-hidden">
            
            {/* Interactive Canvas Dots Background */}
            <div className="pointer-events-auto absolute inset-0 z-0">
                <CanvasDots />
                <div className="absolute left-1/2 top-1/2 z-0 h-[40rem] w-[40rem] pointer-events-none -translate-x-1/2 -translate-y-1/2 rounded-full bg-cyan-400/20 blur-[100px] mix-blend-screen"></div>
            </div>

            {/* Tombol kembali — pojok kiri atas */}
            <Link
                href="/"
                className="absolute z-10 left-6 top-6 inline-flex items-center gap-1.5 text-sm font-medium text-white/70 hover:text-white transition"
            >
                <ArrowLeft size={15}/> Kembali
            </Link>

            <section className="relative z-10 w-full max-w-lg rounded-3xl bg-white p-8 shadow-2xl">
                <div className="mb-7 text-center">
                    <img src="/asset/logo-gram.png" alt="RAMA Logo" className="mx-auto h-16 w-16 object-contain"/>
                    <h1 className="mt-3 text-3xl font-bold text-violet-900">Masuk ke RAMA</h1>
                    <p className="text-slate-500">Pilih peran Anda untuk melanjutkan</p>
                </div>

                <div className="space-y-3">
                    {items.map(({ label, text, href, icon: Icon }) => (
                        <Link
                            href={href}
                            key={label}
                            className="flex items-center gap-4 rounded-2xl border p-4 transition hover:border-violet-400 hover:bg-violet-50"
                        >
                            <Icon className="text-violet-700"/>
                            <span className="flex-1">
                                <b>{label}</b>
                                <small className="block text-slate-500">{text}</small>
                            </span>
                            <ChevronRight/>
                        </Link>
                    ))}
                </div>

                <Link href="/" className="mt-6 block text-center text-sm text-violet-700 hover:underline">
                    Belum punya ID Magang? Lacak status pengajuan
                </Link>
            </section>
        </main>
    </>;
}
