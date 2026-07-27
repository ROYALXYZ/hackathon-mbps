import { Head, Link, useForm } from '@inertiajs/react';
import { CheckCircle2, CircleAlert } from 'lucide-react';
import StudentShell from '@/Layouts/StudentShell';

type Document = { label: string; source: string; available: boolean };

export default function ClaimDocuments({ internship, documents, form }: { internship: { student_name: string; id_magang: string }; documents: Document[]; form: { status: string } | null }) {
    const { post, processing } = useForm({});
    const complete = documents.every((document) => document.available);
    const submitted = form?.status === 'submitted';
    return <><Head title="Dokumen Klaim | RAMA"/><StudentShell studentName={internship.student_name} nim={internship.id_magang}><main className="min-h-screen bg-[#F9F5FF] p-7"><div className="mx-auto max-w-3xl"><Link href="/mahasiswa/onboarding" className="text-sm font-semibold text-violet-700">← Onboarding</Link><h1 className="mt-4 text-3xl font-bold text-violet-950">Melengkapi Dokumen Klaim</h1><p className="mt-2 text-sm text-slate-600">Dokumen diambil otomatis dari data yang sudah tersimpan. Tidak perlu input ulang atau mengirim dokumen ke pihak lain.</p><div className="mt-6 space-y-3">{documents.map((document) => <section key={document.label} className="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm">{document.available ? <CheckCircle2 className="text-emerald-500"/> : <CircleAlert className="text-amber-500"/>}<div><b>{document.label}</b><p className="text-sm text-slate-500">Sumber: {document.source} · {document.available ? 'Tersedia' : 'Belum tersedia'}</p></div></section>)}</div>{submitted ? <p className="mt-6 rounded-xl bg-emerald-50 p-4 font-semibold text-emerald-700">Dokumen tersedia. Lanjut ke klaim nilai DPL.</p> : <button disabled={processing || !complete} onClick={() => post('/mahasiswa/form/dokumen-klaim')} className="mt-6 rounded-xl bg-violet-800 px-5 py-3 font-bold text-white disabled:opacity-50">Lanjut ke Klaim Nilai</button>}</div></main></StudentShell></>;
}
