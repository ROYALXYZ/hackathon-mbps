import { Head, Link } from "@inertiajs/react";
import {
    AlertCircle,
    Award,
    CheckCircle2,
    Download,
    FileCheck,
    GitBranch,
    Users,
} from "lucide-react";
type I = {
    id: number;
    student_name: string;
    nim: string;
    company_name: string;
    fik_status: string;
    proposal?: { status: string };
};
type S = { internships: number; approved: number; pending_proposals: number };
export default function AdminDashboard({
    summary,
    internships,
}: {
    summary: S;
    internships: I[];
}) {
    const cards = [
        [Users, "Total Mahasiswa Magang", summary.internships, "bg-[#702B8C]"],
        [
            FileCheck,
            "Proposal Perlu Review",
            summary.pending_proposals,
            "bg-amber-500",
        ],
        [GitBranch, "Konversi Belum Final", 0, "bg-violet-500"],
        [Award, "Rata-rata Nilai Rilis", "-", "bg-emerald-500"],
    ] as const;
    return (
        <>
            <Head title="Dashboard Admin Prodi | RAMA" />
            <main className="min-h-screen bg-[#F9F5FF] p-6 md:p-8">
                <div className="mx-auto max-w-7xl">
                    <header className="flex items-start justify-between border-b border-[#702B8C]/10 pb-5">
                        <div>
                            <p className="text-[11px] text-slate-500">
                                Admin Prodi · S1 Informatika Amikom
                            </p>
                            <h1 className="mt-1 text-xl font-bold text-[#702B8C]">
                                Dashboard Admin Prodi
                            </h1>
                            <p className="mt-1 text-xs text-slate-500">
                                Semester Genap 2025/2026 · Monitoring proses
                            </p>
                        </div>
                        <button className="flex items-center gap-2 rounded-xl bg-[#702B8C] px-4 py-2.5 text-xs font-semibold text-white">
                            <Download size={13} />
                            Export Rekap
                        </button>
                    </header>
                    <nav className="mt-4 flex gap-5 border-b border-[#702B8C]/10 text-xs font-semibold">
                        <Link
                            href="/admin"
                            className="border-b-2 border-[#702B8C] pb-3 text-[#702B8C]"
                        >
                            Monitoring Proses
                        </Link>
                        <Link
                            href="/admin/proposals"
                            className="pb-3 text-slate-500"
                        >
                            Verifikasi Proposal{" "}
                            <span className="ml-1 rounded-full bg-amber-100 px-1.5 text-amber-700">
                                {summary.pending_proposals}
                            </span>
                        </Link>
                        <span className="pb-3 text-slate-400">
                            Finalisasi Konversi
                        </span>
                        <Link href="/admin/nilai" className="pb-3 text-slate-500">
                            Rilis Nilai Akhir
                        </Link>
                    </nav>
                    <div className="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        {cards.map(([Icon, label, value, color]) => (
                            <div
                                key={label}
                                className="rounded-2xl border border-[#702B8C]/10 bg-white p-5"
                            >
                                <span
                                    className={`grid h-10 w-10 place-items-center rounded-xl ${color}`}
                                >
                                    <Icon size={17} className="text-white" />
                                </span>
                                <b className="mt-4 block font-mono text-2xl">
                                    {value}
                                </b>
                                <p className="mt-1 text-[11px] text-slate-500">
                                    {label}
                                </p>
                            </div>
                        ))}
                    </div>
                    <section className="mt-6 rounded-2xl border border-[#702B8C]/10 bg-white p-5">
                        <h2 className="text-sm font-semibold">
                            Progress Seluruh Mahasiswa
                        </h2>
                        <div className="mt-5 space-y-3">
                            {internships.map((item) => (
                                <div
                                    key={item.id}
                                    className="grid gap-2 border-b border-slate-100 pb-3 text-xs md:grid-cols-[1fr_1fr_140px_120px]"
                                >
                                    <div>
                                        <b>{item.student_name}</b>
                                        <small className="ml-2 text-slate-500">
                                            {item.nim}
                                        </small>
                                    </div>
                                    <span>{item.company_name}</span>
                                    <Badge value={item.fik_status} />
                                    <Badge
                                        value={
                                            item.proposal?.status ??
                                            "Belum diajukan"
                                        }
                                    />
                                </div>
                            ))}
                        </div>
                    </section>
                    <div className="mt-4 grid gap-4 md:grid-cols-3">
                        <Alert
                            label="Proposal pending"
                            value={summary.pending_proposals}
                            color="text-amber-600"
                        />
                        <Alert
                            label="FIK disetujui"
                            value={summary.approved}
                            color="text-emerald-600"
                        />
                        <Alert
                            label="Mahasiswa aktif"
                            value={summary.internships}
                            color="text-[#702B8C]"
                        />
                    </div>
                </div>
            </main>
        </>
    );
}
function Badge({ value }: { value: string }) {
    return (
        <span className="w-fit rounded-full border border-slate-200 bg-slate-50 px-2 py-1 text-[10px] font-semibold text-slate-600">
            {value}
        </span>
    );
}
function Alert({
    label,
    value,
    color,
}: {
    label: string;
    value: number;
    color: string;
}) {
    return (
        <div className="flex items-center justify-between rounded-xl border border-[#702B8C]/10 bg-white p-4">
            <span className="text-xs text-slate-500">{label}</span>
            <b className={`font-mono text-xl ${color}`}>{value}</b>
        </div>
    );
}
