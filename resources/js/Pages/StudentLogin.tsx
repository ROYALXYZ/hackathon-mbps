import { Head, Link, useForm } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import CanvasDots from '@/Components/CanvasDots';

const DAFTAR_URL = 'https://docs.google.com/forms/d/e/1FAIpQLSdYrZkBFmIvKtDYpFpfJOrDUziBsuzo3TAG5bgoJk-oiGRugQ/viewform';

export default function StudentLogin() {
    const { data, setData, post, processing, errors } = useForm({ nim: '31.11.0001', id_magang: 'FIK0000011' });

    return <>
        <Head title="Masuk Mahasiswa | RAMA" />
        <main className="relative grid min-h-screen bg-[linear-gradient(135deg,#062b62,#046b79)] md:grid-cols-2 overflow-hidden">
            {/* Interactive Canvas Dots Background */}
            <div className="pointer-events-auto absolute inset-0 z-0">
                <CanvasDots />
                <div className="absolute left-1/2 top-1/2 z-0 h-[40rem] w-[40rem] pointer-events-none -translate-x-1/2 -translate-y-1/2 rounded-full bg-cyan-400/20 blur-[100px] mix-blend-screen"></div>
            </div>

            {/* Panel kiri */}
            <aside className="relative hidden place-items-center bg-violet-950 p-12 text-white md:grid overflow-hidden">
                {/* Background Image dengan Overlay */}
                <div className="absolute inset-0 z-0">
                    <img 
                        src="/asset/gedung-amikom.jpg" 
                        alt="Gedung Amikom" 
                        className="h-full w-full object-cover opacity-30 mix-blend-luminosity" 
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-violet-950 via-violet-950/80 to-transparent" />
                    <div className="absolute inset-0 bg-violet-900/30 mix-blend-multiply" />
                </div>

                <div className="relative z-10">
                    <img src="/asset/logo-gram.png" alt="RAMA Logo" className="h-20 w-20 object-contain drop-shadow-lg"/>
                    <h1 className="mt-5 text-5xl font-bold drop-shadow-md">RAMA</h1>
                    <p className="mt-3 text-violet-200 drop-shadow">Satu perjalanan magang. Satu status yang jelas.</p>
                </div>
            </aside>

            {/* Panel kanan — form */}
            <section className="relative z-10 grid place-items-center p-6">
                <div className="w-full max-w-md">
                    {/* Tombol kembali */}
                    <Link
                        href="/masuk"
                        className="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-white/70 hover:text-white transition"
                    >
                        <ArrowLeft size={15}/> Kembali
                    </Link>

                <form
                    onSubmit={e => { e.preventDefault(); post('/masuk/mahasiswa'); }}
                    className="w-full max-w-md rounded-3xl bg-white p-8 shadow-2xl"
                >
                    <h2 className="text-2xl font-bold text-violet-900">Masuk sebagai Mahasiswa</h2>
                    <p className="mt-1 text-sm text-slate-500">Gunakan NIM dan ID Magang dari FIK.</p>

                    <label className="mt-7 block text-sm font-semibold">
                        NIM
                        <input
                            value={data.nim}
                            onChange={e => setData('nim', e.target.value)}
                            className="mt-2 w-full rounded-xl border p-3"
                        />
                    </label>

                    <label className="mt-4 block text-sm font-semibold">
                        ID Magang
                        <input
                            value={data.id_magang}
                            onChange={e => setData('id_magang', e.target.value)}
                            className="mt-2 w-full rounded-xl border p-3"
                        />
                    </label>

                    {errors.nim && <p className="mt-3 text-sm text-red-600">{errors.nim}</p>}

                    <button
                        disabled={processing}
                        className="mt-6 w-full rounded-xl bg-violet-800 py-3 font-semibold text-white hover:bg-violet-900 transition disabled:opacity-60"
                    >
                        Masuk sebagai Mahasiswa
                    </button>

                    {/* Dua link terpisah */}
                    <div className="mt-5 space-y-2 text-center text-sm">
                        {/* Link 1: belum punya ID → daftar via Google Form */}
                        <p className="text-slate-500">
                            Belum punya ID Magang?{' '}
                            <a
                                href={DAFTAR_URL}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="font-semibold text-violet-700 hover:underline"
                            >
                                Daftar di sini →
                            </a>
                        </p>

                        {/* Link 2: sudah daftar tapi ID belum terbit → lacak via NIM di halaman utama */}
                        <p className="text-slate-500">
                            ID belum terbit?{' '}
                            <Link
                                href="/#lowongan"
                                className="font-semibold text-violet-700 hover:underline"
                            >
                                Lacak status pengajuan
                            </Link>
                        </p>
                    </div>
                </form>
                </div>
            </section>
        </main>
    </>;
}
