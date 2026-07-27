import { Head, Link, useForm } from '@inertiajs/react';
import { GraduationCap, Search } from 'lucide-react';

export default function Welcome() {
    const { data, setData, get, processing, errors } = useForm({ nim: '' });

    function submit(event: React.FormEvent) {
        event.preventDefault();
        get('/lacak-pengajuan');
    }

    return <>
        <Head title="RAMA | Platform Magang Informatika" />
        <main className="min-h-screen bg-[#fcfbff] text-slate-900">
            <nav className="flex items-center justify-between border-t border-violet-200 bg-white px-7 py-4 md:px-12">
                <Link href="/" className="flex items-center gap-3 font-bold text-violet-900"><span className="rounded-xl bg-violet-800 p-2 text-white"><GraduationCap size={18}/></span> RAMA <small className="border-l pl-3 font-normal text-slate-400">S1 Informatika Amikom</small></Link>
                <div className="flex items-center gap-5 text-sm font-medium"><a href="#lowongan">Lowongan</a><Link href="/masuk" className="rounded-full bg-violet-800 px-5 py-2 text-white">Masuk</Link></div>
            </nav>
            <section className="bg-[radial-gradient(circle_at_50%_70%,#ddd0ff,transparent_42%),linear-gradient(110deg,#f7f0ff,#eee7ff)] px-6 py-24 text-center md:py-28">
                <p className="text-xs font-bold tracking-[.18em] text-violet-600">PLATFORM MAGANG RAMA</p>
                <h1 className="mx-auto mt-5 max-w-xl text-4xl font-bold tracking-tight text-violet-900 md:text-5xl">Konversi Magang Anda Dengan Mudah</h1>
                <p className="mt-4 text-slate-500">Masukkan NIM untuk melacak status pengajuan Form FIK sebelum ID Magang terbit.</p>
                <form onSubmit={submit} className="mx-auto mt-8 flex max-w-2xl rounded-2xl bg-white p-1 shadow-lg ring-1 ring-violet-100">
                    <label className="flex flex-1 items-center gap-3 px-4"><Search className="text-slate-400" size={18}/><input value={data.nim} onChange={e => setData('nim', e.target.value)} className="w-full bg-transparent py-3 outline-none" placeholder="Masukkan NIM Anda..." /></label>
                    <button disabled={processing} className="rounded-xl bg-violet-800 px-8 font-semibold text-white">Cari</button>
                </form>
                {errors.nim && <p className="mt-2 text-sm text-red-600">{errors.nim}</p>}
                <p className="mt-3 text-xs text-slate-400">Contoh demo: <b>31.11.0001</b></p>
            </section>
            <section id="lowongan" className="mx-auto max-w-7xl px-6 py-14"><h2 className="text-2xl font-bold">Find Here</h2><p className="mt-2 text-slate-500">Fitur lowongan akan hadir setelah workflow magang inti selesai.</p></section>
        </main>
    </>;
}
