import { Head, Link } from "@inertiajs/react";
import { ArrowRight, CheckCircle2, Clock3 } from "lucide-react";
import StudentShell from "@/Layouts/StudentShell";

type Event = { note?: string; occurred_at: string; actor_name?: string };
type Grade = { course_code: string; course_name: string; final_score: number; letter: string };
type Release = { status: string; data: { grades: Grade[]; released_at: string } } | null;
type Internship = { id_magang: string; nim: string; student_name: string; company_name: string; dpl_name?: string; start_date?: string; end_date?: string; workflow_events: Event[] };
type Proposal = { status: string } | null;
const steps = ["Pengajuan ID Magang", "Pengajuan Proposal", "Pengajuan Surat Pengantar", "Pengajuan DPL", "Pengajuan Rencana Magang", "Proses Magang", "Laporan Hasil Magang", "Pengajuan Konversi Magang"];

export default function StudentDashboard({ internship, release, proposal, fikStatuses, workflowForms }: { internship: Internship; release: Release; proposal: Proposal; fikStatuses: Record<string, string | null>; workflowForms: Record<string, string> }) {
    const released = release?.status === "released";
    const proposalDone = proposal?.status === "approved";
    const proposalSubmitted = ["submitted", "approved"].includes(proposal?.status ?? "");
    const pengantarDone = fikStatuses.pengantar === "surat_dikirim_ke_mitra";
    const dplDone = fikStatuses.dpl === "mahasiswa_menerima_nama_dosen";
    const planDone = workflowForms["klaim-nilai"] === "approved";
    const doneStates = [true, proposalDone, pengantarDone, dplDone, planDone, workflowForms["penilaian-mitra"] === "completed", Boolean(workflowForms["laporan-magang"]), released];
    const done = doneStates.filter(Boolean).length;
    const events = internship.workflow_events.slice(0, 4);

    return <><Head title="Dashboard Mahasiswa | RAMA"/><StudentShell studentName={internship.student_name} nim={internship.nim}><main className="min-h-screen bg-[#F9F5FF] p-6 md:p-7"><div className="mx-auto max-w-6xl space-y-5">
        <header><p className="text-xs font-medium text-slate-500">Dashboard Mahasiswa</p><h1 className="mt-1 text-xl font-bold text-[#702B8C]">Selamat datang, {internship.student_name.split(" ")[0]}!</h1></header>
        {released && <section className="rounded-2xl border border-emerald-200 bg-emerald-50 p-5"><div className="flex items-center gap-3"><CheckCircle2 className="text-emerald-600"/><div><h2 className="font-bold text-emerald-900">Nilai konversi telah dirilis</h2><p className="text-xs text-emerald-700">Rilis Admin Prodi · {formatDate(release.data.released_at)}</p></div></div><div className="mt-4 grid gap-3 sm:grid-cols-2">{release.data.grades.map((grade) => <div key={grade.course_code} className="rounded-xl bg-white p-4"><p className="text-xs text-slate-500">{grade.course_code} · {grade.course_name}</p><p className="mt-1 font-bold text-emerald-800">{grade.final_score} · {grade.letter}</p></div>)}</div></section>}
        <section className="rounded-2xl border border-[#702B8C]/10 bg-white p-5"><p className="mb-4 text-xs font-semibold uppercase tracking-widest text-slate-500">Profil Magang</p><div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">{[["Nama", internship.student_name], ["NIM", internship.nim], ["ID Magang", internship.id_magang], ["Instansi", internship.company_name], ["Periode", `${formatDate(internship.start_date)} - ${formatDate(internship.end_date)}`], ["DPL", internship.dpl_name ?? "Belum ditetapkan"]].map(([label, value]) => <Info key={label} label={label} value={value}/>)}</div></section>
        <section className="rounded-2xl border border-[#702B8C]/10 bg-white p-5"><div className="mb-5 flex items-center justify-between"><h2 className="text-sm font-semibold">Progres Onboarding</h2><span className="rounded-full bg-[#702B8C]/10 px-2.5 py-1 font-mono text-xs font-bold text-[#702B8C]">{done}/{steps.length} Selesai</span></div><div className="grid grid-cols-4 gap-4 lg:grid-cols-8">{steps.map((step, index) => <div key={step} className="text-center"><span className={`mx-auto grid h-8 w-8 place-items-center rounded-full text-xs font-bold ${doneStates[index] ? "bg-emerald-500 text-white" : "bg-slate-100 text-slate-400"}`}>{doneStates[index] ? "✓" : index + 1}</span><p className="mt-2 text-[10px] text-slate-600">{step}</p></div>)}</div><p className="mt-5 text-xs text-slate-500">{proposalSubmitted ? `Proposal ${proposal?.status === "approved" ? "disetujui" : "sedang diaudit"}.` : "Proposal belum diajukan."} {pengantarDone ? "Surat pengantar sudah dikirim ke Mitra." : "Surat pengantar belum selesai."}</p><Link href="/mahasiswa/onboarding" className="mt-3 inline-flex items-center gap-2 text-xs font-bold text-violet-700">Buka detail onboarding <ArrowRight size={13}/></Link></section>
        <section className="rounded-2xl border border-[#702B8C]/10 bg-white p-5"><h2 className="text-sm font-semibold">Aktivitas Terbaru</h2><div className="mt-4 space-y-3">{events.map((event, index) => <div key={index} className="flex gap-3 rounded-xl bg-violet-50 p-3"><Clock3 size={15} className="mt-0.5 text-violet-600"/><div><p className="text-xs font-semibold">{event.note ?? "Pembaruan workflow"}</p><p className="mt-1 text-[10px] text-slate-500">{event.actor_name ?? "Sistem"} · {formatDate(event.occurred_at)}</p></div></div>)}</div></section>
    </div></main></StudentShell></>;
}

function Info({ label, value }: { label: string; value: string }) { return <div className="rounded-xl bg-[#F9F5FF] p-3"><p className="text-[10px] text-slate-500">{label}</p><p className="mt-1 text-xs font-semibold text-slate-800">{value}</p></div>; }
function formatDate(value?: string) { return value ? new Date(value).toLocaleDateString("id-ID", { day: "2-digit", month: "short", year: "numeric" }) : "-"; }
