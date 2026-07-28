import { Head, Link, useForm } from "@inertiajs/react";
import { BookOpen, Plus, Save } from "lucide-react";
import StudentShell from "@/Layouts/StudentShell";
import { useState } from "react";

type Internship = {
    student_name: string;
    nim: string;
    student_email: string;
    id_magang: string;
    company_name: string;
    company_address?: string;
    dpl_name?: string;
    start_date?: string;
    end_date?: string;
};
type Entry = { tanggal: string; kategori: string; kegiatan: string; hasil: string };
type Form = { data?: { entries?: Entry[] } } | null;
const emptyEntry = (date: string): Entry => ({ tanggal: date, kategori: "", kegiatan: "", hasil: "" });

export default function Logbook({ internship, form, flash }: { internship: Internship; form: Form; flash?: { success?: string; error?: string } }) {
    const { data, setData, post, processing, errors, clearErrors } = useForm({
        data: { entries: form?.data?.entries ?? [] },
        action: "draft",
    });
    const [openEntries, setOpenEntries] = useState<Set<number>>(new Set());
    const monthCount = (date: string) => data.data.entries.filter((item) => item.tanggal.slice(0, 7) === date.slice(0, 7)).length;
    const add = () => {
        const date = internship.start_date ?? new Date().toISOString().slice(0, 10);
        const index = data.data.entries.length;
        setData("data", { entries: [...data.data.entries, emptyEntry(date)] });
        setOpenEntries((current) => new Set(current).add(index));
    };
    const update = (index: number, patch: Partial<Entry>) => { clearErrors(); setData("data", { entries: data.data.entries.map((item, i) => i === index ? { ...item, ...patch } : item) }); };
    const remove = (index: number) => setData("data", { entries: data.data.entries.filter((_, i) => i !== index) });
    const save = () => post("/mahasiswa/form/logbook", { preserveScroll: true });

    return <><Head title="Logbook SEMAR | RAMA"/><StudentShell studentName={internship.student_name} nim={internship.id_magang}>
        <main className="min-h-screen bg-[#F9F5FF] p-5 md:p-8"><div className="mx-auto max-w-5xl">
            <Link href="/mahasiswa/onboarding" className="text-sm font-semibold text-violet-700">← Onboarding</Link>
            <header className="mt-4 flex flex-wrap items-end justify-between gap-4"><div><h1 className="text-2xl font-bold text-[#702B8C]">Logbook SEMAR</h1><p className="mt-1 text-sm text-slate-500">Isi minimal 3 catatan setiap bulan selama periode magang. Boleh lebih dari 3.</p></div><button type="button" onClick={add} className="inline-flex items-center gap-2 rounded-xl bg-[#4C1D95] px-4 py-2.5 text-sm font-semibold text-white"><Plus size={16}/>Tambah Catatan</button></header>
            {(flash?.success || flash?.error) && <p role="status" className={`mt-4 rounded-xl p-3 text-sm font-semibold ${flash.error ? "bg-red-50 text-red-700" : "bg-emerald-50 text-emerald-700"}`}>{flash.error ?? flash.success}</p>}

            <section className="mt-6 overflow-hidden rounded-2xl border border-violet-200 bg-white"><h2 className="bg-[#702B8C] px-5 py-3 text-sm font-bold text-white">Profil Mahasiswa</h2><dl className="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3">
                {[["Nama", internship.student_name], ["NIM", internship.nim], ["Email", internship.student_email], ["Lokasi Magang", internship.company_name], ["Dosen Pendamping", internship.dpl_name ?? "Belum ditetapkan"], ["Periode", `${formatDate(internship.start_date)} s.d. ${formatDate(internship.end_date)}`]].map(([label, value]) => <div key={label} className="rounded-xl bg-violet-50 p-3"><dt className="text-xs font-bold text-violet-800">{label}</dt><dd className="mt-1 text-sm text-slate-700">{value}</dd></div>)}
            </dl></section>

            <div className="mt-6 space-y-4">{data.data.entries.map((entry, index) => { const open = openEntries.has(index); return <section key={index} className="rounded-2xl border border-violet-100 bg-white shadow-sm">
                <div className="flex items-center justify-between gap-3 p-5"><button type="button" onClick={() => setOpenEntries((current) => { const next = new Set(current); next.has(index) ? next.delete(index) : next.add(index); return next; })} className="flex flex-1 items-center gap-2 text-left font-bold text-violet-900"><BookOpen size={17}/>Catatan {index + 1}<span className="ml-2 text-xs font-normal text-slate-500">{entry.tanggal || "Tanggal belum diisi"}</span></button><button type="button" onClick={() => remove(index)} className="text-sm font-semibold text-red-600">Hapus</button></div>
                {open && <div className="border-t border-violet-100 p-5"><div className="grid gap-5 md:grid-cols-2"><Field label="Tanggal"><input type="date" min={internship.start_date} max={internship.end_date} value={entry.tanggal} onChange={(e) => update(index, { tanggal: e.target.value })} className="input" required/></Field><Field label="Kategori aktivitas"><input value={entry.kategori} onChange={(e) => update(index, { kategori: e.target.value })} placeholder="Contoh: Pengembangan sistem" className="input" required/></Field></div>
                <Field label="Kegiatan yang dilakukan"><textarea value={entry.kegiatan} onChange={(e) => update(index, { kegiatan: e.target.value })} className="input min-h-28 w-full" required/></Field>
                <Field label="Outcome / hasil kegiatan"><textarea value={entry.hasil} onChange={(e) => update(index, { hasil: e.target.value })} className="input min-h-24 w-full" required/></Field>
                <p className={`mt-3 text-xs font-semibold ${monthCount(entry.tanggal) >= 3 ? "text-emerald-700" : "text-amber-700"}`}>Bulan ini: {monthCount(entry.tanggal)} catatan · minimum 3 {monthCount(entry.tanggal) >= 3 ? "✓" : ""}</p></div>}
            </section>; })}</div>
            {!data.data.entries.length && <div className="mt-6 rounded-2xl border border-dashed border-violet-300 p-10 text-center text-sm text-slate-500">Belum ada catatan. Tambahkan catatan pertama.</div>}
            {Object.keys(errors).length > 0 && <div className="mt-4 rounded-xl bg-red-50 p-3 text-sm font-semibold text-red-700"><p>Periksa catatan:</p><ul className="mt-1 list-disc pl-5">{Object.values(errors).map((message, index) => <li key={index}>{message}</li>)}</ul></div>}
            <button type="button" disabled={processing || !data.data.entries.length} onClick={save} className="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#702B8C] px-5 py-3 font-bold text-white disabled:opacity-50"><Save size={16}/>{processing ? "Menyimpan..." : "Simpan Logbook"}</button>
        </div></main>
    </StudentShell></>;
}

function Field({ label, children }: { label: string; children: React.ReactNode }) { return <label className="mt-4 flex min-w-0 flex-col gap-2 text-sm font-bold text-slate-700">{label}{children}</label>; }
function formatDate(value?: string) { return value ? new Date(value).toLocaleDateString("id-ID", { day: "2-digit", month: "short", year: "numeric" }) : "-"; }
