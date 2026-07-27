import { Head, Link, useForm } from '@inertiajs/react';
import { FileCheck, Send } from 'lucide-react';
import StudentShell from '@/Layouts/StudentShell';

type Item = { course: string; cpmk: string; evidence: string };
type Form = { status: string; data?: { review_note?: string } } | null;

export default function ClaimConversion({ internship, items, form }: { internship: { student_name: string; nim: string }; items: Item[]; form: Form }) {
    const { post, processing } = useForm({});
    const status = form?.status ?? 'draft';
    const editable = status === 'draft' || status === 'revision';
    const labels: Record<string, string> = { submitted: 'Pengajuan terkirim dan menunggu review DPL.', approved: 'Pengajuan konversi disetujui DPL.', revision: 'DPL meminta revisi. Perbaiki data sumber lalu ajukan kembali.', rejected: 'Pengajuan konversi ditolak DPL.' };

    return <><Head title="Pengajuan Konversi Magang | RAMA"/><StudentShell studentName={internship.student_name} nim={internship.nim}><main className="min-h-screen bg-[#F9F5FF] p-7"><div className="mx-auto max-w-4xl"><Link href="/mahasiswa/dashboard" className="text-xs font-semibold text-[#702B8C]">← Dashboard</Link><h1 className="mt-4 text-xl font-bold text-[#702B8C]">Pengajuan Konversi Magang</h1><p className="mt-1 text-xs text-slate-500">CPMK dan bukti aktivitas otomatis diambil dari pengajuan yang disetujui dan laporan magang.</p>{items.length === 0 ? <div className="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">CPMK yang disetujui atau laporan magang belum tersedia.</div> : <div className="mt-6 space-y-3">{items.map((item, i) => <section key={`${item.course}-${item.cpmk}-${i}`} className="rounded-2xl border border-[#702B8C]/10 bg-white p-5"><div className="flex items-start gap-3"><FileCheck size={17} className="mt-0.5 text-[#702B8C]"/><div><b className="block text-sm">{item.cpmk}</b><small className="text-slate-500">{item.course}</small></div></div><div className="mt-4 rounded-xl bg-slate-50 p-4"><p className="text-xs font-bold text-slate-700">Bukti aktivitas dari laporan magang</p><p className="mt-2 whitespace-pre-wrap text-sm text-slate-600">{item.evidence}</p></div></section>)}</div>}{items.length > 0 && editable && <button disabled={processing} onClick={() => post('/mahasiswa/form/klaim-nilai')} className="mt-6 flex items-center gap-2 rounded-xl bg-[#702B8C] px-6 py-3 text-sm font-semibold text-white disabled:opacity-60"><Send size={14}/>{status === 'revision' ? 'Ajukan Ulang Konversi Magang' : 'Ajukan Konversi Magang'}</button>}{labels[status] && <div className={`mt-6 rounded-xl p-4 text-sm font-semibold ${status === 'approved' ? 'bg-emerald-50 text-emerald-700' : status === 'submitted' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-800'}`}><p>{labels[status]}</p>{form?.data?.review_note && <p className="mt-2 font-normal">Catatan DPL: {form.data.review_note}</p>}</div>}</div></main></StudentShell></>;
}
