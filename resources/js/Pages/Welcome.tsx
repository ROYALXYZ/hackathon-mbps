import { Head, Link, useForm } from '@inertiajs/react';
import { Clock, Mail, MapPin, Search, X, Briefcase, CheckCircle2, RefreshCw, Settings2, Eye, ShieldCheck } from 'lucide-react';
import { lazy, Suspense, useState } from 'react';
import CanvasDots from '@/Components/CanvasDots';

const PixelBlast = lazy(() => import('@/Components/PixelBlast'));

type FilterType = 'All' | 'Internship' | 'Studi Independen';

interface Job {
    initials: string;
    title: string;
    company: string;
    type: FilterType;
    open: boolean;
    location: string;
    email: string;
    description: string;
    responsibilities: string[];
    requirements: string[];
}

const APPLY_URL = 'https://docs.google.com/forms/d/e/1FAIpQLSdYrZkBFmIvKtDYpFpfJOrDUziBsuzo3TAG5bgoJk-oiGRugQ/viewform';

const lowonganData: Job[] = [
    {
        initials: 'PS',
        title: 'Frontend Developer Intern',
        company: 'PT Sukses Sentosa',
        type: 'Studi Independen',
        open: true,
        location: 'Jakarta Selatan, DKI Jakarta',
        email: 'rekrutmen@suksessentosa.co.id',
        description:
            'Bergabunglah dengan tim engineering PT Sukses Sentosa sebagai Frontend Developer Intern. Kamu akan terlibat langsung dalam pengembangan antarmuka aplikasi web yang digunakan jutaan pengguna, bekerja bersama developer senior, dan belajar best practice industri.',
        responsibilities: [
            'Membangun komponen UI menggunakan React & TypeScript',
            'Berkolaborasi dengan tim desain untuk implementasi Figma ke kode',
            'Melakukan code review dan perbaikan bug',
            'Menulis unit test untuk komponen yang dibuat',
            'Mendokumentasikan komponen di Storybook',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika / Ilmu Komputer',
            'Menguasai HTML, CSS, JavaScript dasar',
            'Familiar dengan React atau Vue.js',
            'Mampu membaca desain Figma',
            'Komitmen 3 bulan penuh (WFO/Hybrid)',
        ],
    },
    {
        initials: 'PN',
        title: 'Fullstack Intern',
        company: 'PT Nusantara Solusi',
        type: 'Internship',
        open: true,
        location: 'Yogyakarta, DIY',
        email: 'hr@nusantarasolusi.id',
        description:
            'PT Nusantara Solusi membuka kesempatan magang Fullstack bagi mahasiswa yang ingin mengembangkan kemampuan di sisi frontend dan backend secara bersamaan. Kamu akan mengerjakan fitur nyata pada produk SaaS kami yang aktif digunakan pelanggan korporat.',
        responsibilities: [
            'Mengembangkan fitur baru pada platform SaaS (Laravel + React)',
            'Merancang dan membangun REST API endpoint',
            'Mengintegrasikan layanan pihak ketiga (payment, notifikasi)',
            'Berpartisipasi dalam sprint planning dan daily standup',
            'Memperbaiki bug berdasarkan laporan QA',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika semester 5 ke atas',
            'Menguasai salah satu framework backend (Laravel/Express/Django)',
            'Memahami konsep REST API dan database relasional',
            'Familiar dengan Git & GitHub',
            'Mampu bekerja secara mandiri dan dalam tim',
        ],
    },
    {
        initials: 'PS',
        title: 'Data Analyst Intern',
        company: 'PT Sinergi Teknologi',
        type: 'Internship',
        open: true,
        location: 'Bandung, Jawa Barat',
        email: 'internship@sinergiteknologi.com',
        description:
            'Kamu akan bekerja bersama tim Data & Analytics PT Sinergi Teknologi untuk membantu perusahaan mengambil keputusan berbasis data. Posisi ini sangat cocok bagi mahasiswa yang tertarik dengan dunia data science dan business intelligence.',
        responsibilities: [
            'Mengolah dan membersihkan dataset dari berbagai sumber',
            'Membuat visualisasi data menggunakan Tableau / Power BI',
            'Menyusun laporan analitik mingguan untuk manajemen',
            'Mengidentifikasi tren dan pola dari data historis',
            'Mendukung tim dalam eksperimen A/B testing',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika / Statistika / Matematika',
            'Menguasai Python atau R untuk analisis data',
            'Familiar dengan SQL dan database',
            'Memahami dasar statistik deskriptif',
            'Nilai IPK minimal 3.00',
        ],
    },
    {
        initials: 'CC',
        title: 'DevOps Intern',
        company: 'CV Citra Bangun',
        type: 'Studi Independen',
        open: false,
        location: 'Surabaya, Jawa Timur',
        email: 'talent@citrabangun.co.id',
        description:
            'Posisi ini saat ini sudah ditutup. CV Citra Bangun membuka program magang DevOps untuk mahasiswa yang ingin memahami infrastruktur cloud, CI/CD pipeline, dan manajemen server secara hands-on di lingkungan produksi nyata.',
        responsibilities: [
            'Mengelola infrastruktur cloud (AWS / GCP)',
            'Membangun dan memelihara pipeline CI/CD (GitHub Actions / Jenkins)',
            'Memonitor performa server dan aplikasi',
            'Mengotomasi proses deployment menggunakan script',
            'Berkolaborasi dengan tim developer untuk optimasi build',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika / Teknik Informatika',
            'Familiar dengan Linux command line',
            'Mengenal konsep containerisasi (Docker)',
            'Memahami dasar jaringan komputer',
            'Nilai IPK minimal 3.20',
        ],
    },
    {
        initials: 'PB',
        title: 'QA Intern',
        company: 'PT Berkah Abadi',
        type: 'Internship',
        open: true,
        location: 'Semarang, Jawa Tengah',
        email: 'hrd@berkahahabadi.id',
        description:
            'PT Berkah Abadi mencari mahasiswa yang teliti dan berorientasi kualitas untuk bergabung sebagai QA Intern. Kamu akan memastikan produk digital yang kami rilis bebas dari bug dan memenuhi standar kualitas yang ditetapkan.',
        responsibilities: [
            'Membuat dan menjalankan test case manual',
            'Melaporkan bug secara detail di Jira / Trello',
            'Melakukan regression testing setiap sprint',
            'Berkolaborasi dengan developer untuk reproduksi bug',
            'Mempelajari dasar automation testing (Selenium / Cypress)',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika / Sistem Informasi',
            'Teliti dan memiliki perhatian tinggi terhadap detail',
            'Familiar dengan tools manajemen proyek (Jira/Trello)',
            'Memahami siklus pengembangan software (SDLC)',
            'Komunikatif dan mampu bekerja dalam tim',
        ],
    },
    {
        initials: 'PG',
        title: 'Product Management Intern',
        company: 'PT Global Inovasi',
        type: 'Internship',
        open: false,
        location: 'Jakarta Pusat, DKI Jakarta',
        email: 'careers@globalinovasi.id',
        description:
            'Posisi ini saat ini sudah ditutup. PT Global Inovasi membuka program PM Intern untuk mahasiswa yang ingin memahami siklus penuh pengembangan produk digital, mulai dari ideasi, riset pengguna, hingga peluncuran fitur.',
        responsibilities: [
            'Membantu Product Manager menyusun PRD (Product Requirements Document)',
            'Melakukan riset pengguna dan kompetitor',
            'Menganalisis metrik produk (DAU, retention, conversion)',
            'Berkoordinasi dengan tim engineering dan desain',
            'Mempresentasikan temuan kepada stakeholder',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika / Manajemen / Bisnis',
            'Berpikir analitis dan suka memecahkan masalah',
            'Familiar dengan tools seperti Notion, Figma, atau Miro',
            'Memiliki kemampuan komunikasi yang baik',
            'Nilai IPK minimal 3.30',
        ],
    },
];

export default function Welcome() {
    const { data, setData, get, processing, errors } = useForm({ nim: '' });
    const [filter, setFilter] = useState<FilterType>('All');
    const [selectedJob, setSelectedJob] = useState<Job | null>(null);
    const filters: FilterType[] = ['All', 'Internship', 'Studi Independen'];
    const filtered = filter === 'All' ? lowonganData : lowonganData.filter(l => l.type === filter);

    function submit(event: React.FormEvent) {
        event.preventDefault();
        get('/lacak-pengajuan');
    }

    return <>
        <Head title="RAMA | Platform Magang Informatika" />
        <main className="min-h-screen bg-[#fcfbff] text-slate-900">

            {/* ── Navbar ── */}
            <nav className="relative z-50 flex items-center justify-between border-t border-violet-200 bg-white px-7 py-4 shadow-sm md:px-12">
                <Link href="/" className="flex items-center gap-3 font-bold text-violet-900">
                    <img src="/asset/logo-gram.png" alt="RAMA Logo" className="h-8 w-8 object-contain"/>
                    RAMA
                    <small className="border-l pl-3 font-normal text-slate-400">S1 Informatika Amikom</small>
                </Link>
                <div className="flex items-center gap-3 text-sm font-medium">
                    <a href="#lowongan">Lowongan</a>
                    <a
                        href="https://docs.google.com/forms/d/e/1FAIpQLSdYrZkBFmIvKtDYpFpfJOrDUziBsuzo3TAG5bgoJk-oiGRugQ/viewform"
                        target="_blank"
                        rel="noopener noreferrer"
                        className="rounded-full border border-violet-300 px-5 py-2 text-violet-700 transition hover:bg-violet-50"
                    >
                        Buat ID Magang
                    </a>
                    <Link href="/masuk" className="rounded-full bg-violet-800 px-5 py-2 text-white transition hover:bg-violet-900">Masuk</Link>
                </div>
            </nav>

            {/* ── Premium Hero Section ── */}
            <header className="relative flex min-h-[90vh] items-center justify-center overflow-hidden bg-white px-6 py-20 text-center">
                
                {/* Pixel Blast Background Effect */}
                <div className="absolute inset-0 z-0">
                    <Suspense fallback={null}>
                        <PixelBlast
                            variant="square"
                            pixelSize={4}
                            color="#B497CF"
                            patternScale={2}
                            patternDensity={1}
                            pixelSizeJitter={0}
                            enableRipples
                            rippleSpeed={0.4}
                            rippleThickness={0.12}
                            rippleIntensityScale={1.5}
                            liquid={false}
                            liquidStrength={0.12}
                            liquidRadius={1.2}
                            liquidWobbleSpeed={5}
                            speed={0.5}
                            edgeFade={0.25}
                            transparent
                        />
                    </Suspense>
                </div>
                
                <div className="relative z-10">
                    {/* Badge pill */}
                    <div className="mb-6 inline-flex items-center gap-2 rounded-full border border-violet-200 bg-violet-50 px-4 py-1.5 text-xs font-semibold text-violet-700 backdrop-blur-sm shadow-sm">
                        <span className="relative flex h-2 w-2">
                            <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-violet-500 opacity-75"/>
                            <span className="relative inline-flex h-2 w-2 rounded-full bg-violet-600"/>
                        </span>
                        Platform Magang Informatika Amikom Yogyakarta
                    </div>

                    {/* Heading */}
                    <h1 className="mx-auto max-w-3xl text-4xl font-extrabold tracking-tight text-slate-900 md:text-6xl md:leading-tight">
                        Konversi Magang Anda{' '}
                        <span className="relative inline-block">
                            <span className="bg-gradient-to-r from-violet-600 via-purple-600 to-fuchsia-600 bg-clip-text text-transparent">
                                Dengan Mudah
                            </span>
                            {/* underline decoration */}
                            <svg className="absolute -bottom-2 left-0 w-full" viewBox="0 0 300 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 9C50 4 100 2 150 4C200 6 250 8 298 5" stroke="url(#grad)" strokeWidth="3" strokeLinecap="round"/>
                                <defs>
                                    <linearGradient id="grad" x1="0" y1="0" x2="300" y2="0">
                                        <stop stopColor="#7c3aed"/>
                                        <stop offset="1" stopColor="#d946ef"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </span>
                    </h1>

                    <p className="mx-auto mt-6 max-w-xl text-base text-slate-600 md:text-lg">
                        Masukkan NIM untuk melacak status pengajuan Form FIK sebelum ID Magang terbit. Satu platform, semua proses magang.
                    </p>

                    {/* Search bar */}
                    <form onSubmit={submit} className="mx-auto mt-8 flex max-w-2xl overflow-hidden rounded-2xl bg-white p-1.5 shadow-xl ring-1 ring-slate-200 backdrop-blur">
                        <label className="flex flex-1 items-center gap-3 px-4">
                            <Search className="shrink-0 text-slate-400" size={18}/>
                            <input
                                value={data.nim}
                                onChange={e => setData('nim', e.target.value)}
                                className="w-full border-0 bg-transparent py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:ring-0"
                                placeholder="Masukkan NIM Anda... (contoh: 31.11.0001)"
                            />
                        </label>
                        <button
                            disabled={processing}
                            className="rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 px-7 py-2.5 text-sm font-semibold text-white shadow-md transition hover:from-violet-700 hover:to-purple-700 disabled:opacity-60"
                        >
                            Cari Status
                        </button>
                    </form>
                    {errors.nim && <p className="mt-2 text-sm text-red-600">{errors.nim}</p>}

                    {/* Trust stats */}
                    <div className="mx-auto mt-10 flex max-w-md flex-wrap items-center justify-center gap-6">
                        {[
                            { value: '120+', label: 'Mahasiswa Aktif' },
                            { value: '8',    label: 'Tahap Alur' },
                            { value: '100%', label: 'Terdigitalisasi' },
                        ].map(s => (
                            <div key={s.label} className="text-center">
                                <p className="text-2xl font-extrabold text-violet-700">{s.value}</p>
                                <p className="mt-0.5 text-xs text-slate-500">{s.label}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </header>


            {/* ── Section Kelebihan Sistem Kami ── */}
            <section className="bg-white py-16">
                <div className="mx-auto max-w-7xl px-6 md:px-12">
                    <div className="mb-12 text-center">
                        <h2 className="text-3xl font-bold text-slate-900">Kelebihan Sistem Kami</h2>
                        <p className="mt-4 text-slate-500">Platform magang terintegrasi yang didesain untuk kemudahan dan efisiensi semua pihak.</p>
                    </div>

                    <div className="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                        <div className="group flex flex-col items-center text-center">
                            <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 transition-transform group-hover:scale-110 group-hover:bg-violet-600 group-hover:text-white">
                                <RefreshCw size={28} />
                            </div>
                            <h3 className="mb-3 text-lg font-bold text-slate-900">Synchronize</h3>
                            <p className="text-sm leading-relaxed text-slate-500">
                                Mengintegrasikan berbagai sistem kampus Bima, Semar, dan form eksternal lainnya menjadi satu kesatuan platform terpusat.
                            </p>
                        </div>

                        <div className="group flex flex-col items-center text-center">
                            <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 transition-transform group-hover:scale-110 group-hover:bg-violet-600 group-hover:text-white">
                                <Settings2 size={28} />
                            </div>
                            <h3 className="mb-3 text-lg font-bold text-slate-900">Automation Digital</h3>
                            <p className="text-sm leading-relaxed text-slate-500">
                                Proses administrasi terotomatisasi sehingga mahasiswa tidak perlu lagi mengisi ulang data yang sama berulang kali.
                            </p>
                        </div>

                        <div className="group flex flex-col items-center text-center">
                            <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 transition-transform group-hover:scale-110 group-hover:bg-violet-600 group-hover:text-white">
                                <Eye size={28} />
                            </div>
                            <h3 className="mb-3 text-lg font-bold text-slate-900">Transparency</h3>
                            <p className="text-sm leading-relaxed text-slate-500">
                                Transparansi penuh pada setiap tahapan, memungkinkan mahasiswa dan dosen melacak progres kapan saja.
                            </p>
                        </div>

                        <div className="group flex flex-col items-center text-center">
                            <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 transition-transform group-hover:scale-110 group-hover:bg-violet-600 group-hover:text-white">
                                <ShieldCheck size={28} />
                            </div>
                            <h3 className="mb-3 text-lg font-bold text-slate-900">Validation Ease</h3>
                            <p className="text-sm leading-relaxed text-slate-500">
                                Memberikan kemudahan bagi mahasiswa dalam melakukan klaim nilai serta proses konversi SKS secara cepat dan tepat.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {/* ── Section Lowongan ── */}
            <section id="lowongan" className="mx-auto max-w-7xl px-6 py-14">
                <h2 className="mb-6 text-2xl font-bold text-slate-900">Find Here</h2>

                {/* Filter + View All */}
                <div className="mb-8 flex flex-wrap items-center justify-between gap-3">
                    <div className="flex gap-2">
                        {filters.map(f => (
                            <button
                                key={f}
                                onClick={() => setFilter(f)}
                                className={`rounded-full border px-4 py-1.5 text-sm font-medium transition ${
                                    filter === f
                                        ? 'bg-violet-700 text-white border-violet-700'
                                        : 'border-slate-200 bg-white text-slate-700 hover:border-violet-300'
                                }`}
                            >
                                {f}
                            </button>
                        ))}
                    </div>
                    <button className="text-sm font-medium text-violet-700 hover:underline">View all results →</button>
                </div>

                {/* Cards Grid */}
                <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    {filtered.map((job, i) => (
                        <div key={i} className="flex flex-col justify-between rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:shadow-md">
                            <div>
                                <div className="mb-4 flex items-start justify-between">
                                    <span className="grid h-11 w-11 place-items-center rounded-full bg-violet-700 text-sm font-bold text-white">
                                        {job.initials}
                                    </span>
                                    <div className="text-right">
                                        <span className="mb-1 block rounded-full bg-violet-50 px-2.5 py-0.5 text-[11px] font-medium text-violet-600">
                                            {job.type}
                                        </span>
                                        <span className={`flex items-center justify-end gap-1 text-[11px] font-semibold ${job.open ? 'text-green-600' : 'text-red-500'}`}>
                                            <span className={`h-1.5 w-1.5 rounded-full ${job.open ? 'bg-green-500' : 'bg-red-500'}`}/>
                                            {job.open ? 'Open' : 'Closed'}
                                        </span>
                                    </div>
                                </div>
                                <h3 className="text-base font-bold text-slate-900">{job.title}</h3>
                                <p className="mt-1 text-sm text-slate-400">{job.company}</p>
                            </div>
                            <div className="mt-5 flex items-center justify-between">
                                <div>
                                    <p className="text-[10px] font-semibold text-violet-500">Duration</p>
                                    <p className="flex items-center gap-1 text-sm font-bold text-slate-800">
                                        <Clock size={12} className="text-slate-400"/> 3 Months
                                    </p>
                                </div>
                                <div className="flex gap-2">
                                    <button
                                        onClick={() => setSelectedJob(job)}
                                        className="rounded-full border border-slate-200 px-4 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-violet-400 hover:text-violet-700"
                                    >
                                        View Detail
                                    </button>
                                    {job.open ? (
                                        <a
                                            href={APPLY_URL}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="rounded-full bg-violet-700 px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-violet-800"
                                        >
                                            Apply
                                        </a>
                                    ) : (
                                        <button disabled className="cursor-not-allowed rounded-full bg-red-100 px-4 py-1.5 text-xs font-semibold text-red-500">
                                            Closed
                                        </button>
                                    )}
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </section>
        </main>

        {/* ── Modal Detail ── */}
        {selectedJob && (
            <div
                className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
                onClick={() => setSelectedJob(null)}
            >
                <div
                    className="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-3xl bg-white shadow-2xl"
                    onClick={e => e.stopPropagation()}
                >
                    {/* Modal Header */}
                    <div className="sticky top-0 z-10 flex items-start justify-between rounded-t-3xl bg-white px-7 pt-7 pb-5 border-b border-slate-100">
                        <div className="flex items-center gap-4">
                            <span className="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-violet-700 text-lg font-bold text-white">
                                {selectedJob.initials}
                            </span>
                            <div>
                                <div className="mb-1 flex items-center gap-2">
                                    <span className="rounded-full bg-violet-50 px-2.5 py-0.5 text-[11px] font-medium text-violet-600">
                                        {selectedJob.type}
                                    </span>
                                    <span className={`flex items-center gap-1 text-[11px] font-semibold ${selectedJob.open ? 'text-green-600' : 'text-red-500'}`}>
                                        <span className={`h-1.5 w-1.5 rounded-full ${selectedJob.open ? 'bg-green-500' : 'bg-red-500'}`}/>
                                        {selectedJob.open ? 'Open' : 'Closed'}
                                    </span>
                                </div>
                                <h2 className="text-xl font-bold text-slate-900">{selectedJob.title}</h2>
                                <p className="text-sm text-slate-500">{selectedJob.company}</p>
                            </div>
                        </div>
                        <button
                            onClick={() => setSelectedJob(null)}
                            className="ml-4 shrink-0 rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition"
                        >
                            <X size={20}/>
                        </button>
                    </div>

                    {/* Modal Body */}
                    <div className="px-7 py-6 space-y-6">

                        {/* Info Ringkas */}
                        <div className="grid grid-cols-3 gap-3">
                            <div className="rounded-xl bg-slate-50 p-3">
                                <p className="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Duration</p>
                                <p className="mt-1 flex items-center gap-1.5 text-sm font-bold text-slate-800">
                                    <Clock size={13} className="text-violet-500"/> 3 Months
                                </p>
                            </div>
                            <div className="rounded-xl bg-slate-50 p-3">
                                <p className="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Lokasi</p>
                                <p className="mt-1 flex items-center gap-1.5 text-sm font-bold text-slate-800">
                                    <MapPin size={13} className="text-violet-500"/> {selectedJob.location.split(',')[0]}
                                </p>
                            </div>
                            <div className="rounded-xl bg-slate-50 p-3">
                                <p className="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Program</p>
                                <p className="mt-1 flex items-center gap-1.5 text-sm font-bold text-slate-800">
                                    <Briefcase size={13} className="text-violet-500"/> {selectedJob.type === 'Internship' ? 'Magang' : 'Studi Indep.'}
                                </p>
                            </div>
                        </div>

                        {/* Deskripsi */}
                        <div>
                            <h3 className="mb-2 text-sm font-bold text-slate-800">Tentang Posisi Ini</h3>
                            <p className="text-sm leading-relaxed text-slate-600">{selectedJob.description}</p>
                        </div>

                        {/* Tanggung Jawab */}
                        <div>
                            <h3 className="mb-3 text-sm font-bold text-slate-800">Yang Akan Kamu Lakukan</h3>
                            <ul className="space-y-2">
                                {selectedJob.responsibilities.map((item, i) => (
                                    <li key={i} className="flex items-start gap-2.5 text-sm text-slate-600">
                                        <CheckCircle2 size={15} className="mt-0.5 shrink-0 text-violet-500"/>
                                        {item}
                                    </li>
                                ))}
                            </ul>
                        </div>

                        {/* Persyaratan */}
                        <div>
                            <h3 className="mb-3 text-sm font-bold text-slate-800">Persyaratan</h3>
                            <ul className="space-y-2">
                                {selectedJob.requirements.map((item, i) => (
                                    <li key={i} className="flex items-start gap-2.5 text-sm text-slate-600">
                                        <span className="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-violet-400"/>
                                        {item}
                                    </li>
                                ))}
                            </ul>
                        </div>

                        {/* Kontak */}
                        <div className="rounded-2xl border border-violet-100 bg-violet-50 p-4">
                            <h3 className="mb-2 text-sm font-bold text-slate-800">Informasi Kontak</h3>
                            <p className="mb-1 text-xs text-slate-500">Pertanyaan seputar posisi ini dapat dikirim ke:</p>
                            <a
                                href={`mailto:${selectedJob.email}`}
                                className="flex items-center gap-2 text-sm font-semibold text-violet-700 hover:underline"
                            >
                                <Mail size={14}/> {selectedJob.email}
                            </a>
                            <p className="mt-1.5 flex items-center gap-2 text-xs text-slate-500">
                                <MapPin size={12}/> {selectedJob.location}
                            </p>
                        </div>
                    </div>

                    {/* Modal Footer */}
                    <div className="sticky bottom-0 rounded-b-3xl border-t border-slate-100 bg-white px-7 py-5 flex items-center justify-between gap-3">
                        <button
                            onClick={() => setSelectedJob(null)}
                            className="rounded-full border border-slate-200 px-6 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition"
                        >
                            Tutup
                        </button>
                        {selectedJob.open ? (
                            <a
                                href={APPLY_URL}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="rounded-full bg-violet-700 px-8 py-2.5 text-sm font-semibold text-white hover:bg-violet-800 transition"
                            >
                                Apply Sekarang →
                            </a>
                        ) : (
                            <span className="rounded-full bg-slate-100 px-8 py-2.5 text-sm font-semibold text-slate-400 cursor-not-allowed">
                                Pendaftaran Ditutup
                            </span>
                        )}
                    </div>
                </div>
            </div>
        )}
    </>;
}
