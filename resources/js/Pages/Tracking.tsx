import { Head, Link } from '@inertiajs/react';
import { CheckCircle2, Clock3, SearchX } from 'lucide-react';

type Application = { nim: string; student_name: string; status: string; id_magang: string; company_name: string; updated_at: string | null };

export default function Tracking({ application, nim }: { application?: Application; nim?: string }) {
    return <><Head title="Lacak Pengajuan | RAMA"/><main className="min-h-screen bg-violet-50 px-6 py-16"><div className="mx-auto max-w-2xl rounded-3xl bg-white p-8 shadow-sm ring-1 ring-violet-100">
        <Link href="/" className="text-sm font-semibold text-violet-700">← Kembali ke RAMA</Link>
        <h1 className="mt-6 text-3xl font-bold text-violet-950">Status Pengajuan FIK</h1>
        {!application ? <div className="mt-8 rounded-2xl bg-slate-50 p-8 text-center"><SearchX className="mx-auto text-slate-400" size={36}/><p className="mt-3 font-semibold">Pengajuan tidak ditemukan</p><p className="mt-1 text-sm text-slate-500">NIM {nim ?? ''} belum tersedia pada data FIK demo.</p></div> : <div className="mt-8 space-y-5">
            <div className="rounded-2xl bg-emerald-50 p-5"><div className="flex gap-3"><CheckCircle2 className="text-emerald-600"/><div><p className="font-bold text-emerald-900">ID Magang sudah diterbitkan</p><p className="text-sm text-emerald-700">Status FIK: {application.status}</p></div></div></div>
            <dl className="divide-y rounded-2xl border text-sm"><Row label="Mahasiswa" value={application.student_name}/><Row label="Instansi" value={application.company_name}/><Row label="ID Magang" value={application.id_magang}/><Row label="Terakhir diperbarui" value={application.updated_at ? new Date(application.updated_at).toLocaleString('id-ID') : '-'}/></dl>
            <Link href="/masuk/mahasiswa" className="block rounded-xl bg-violet-800 py-3 text-center font-semibold text-white">Masuk ke Dashboard RAMA</Link>
        </div>}
        <p className="mt-6 flex items-center gap-2 text-xs text-slate-400"><Clock3 size={14}/>Data read-only dari mock integrasi FIK.</p>
    </div></main></>;
}
function Row({ label, value }: { label: string; value: string }) { return <div className="flex justify-between gap-6 p-4"><dt className="text-slate-500">{label}</dt><dd className="text-right font-semibold">{value}</dd></div>; }
