import { Head, Link, router } from "@inertiajs/react";
import {
    CheckCircle2,
    ChevronRight,
    CircleDot,
    ExternalLink,
} from "lucide-react";
import { useState } from "react";
import StudentShell from "@/Layouts/StudentShell";
type I = { student_name: string; nim: string; id_magang: string; company_name: string; dpl_name?: string };
type P = { status: string; review_note?: string; submitted_at?: string } | null;
type Props = {
    internship: I;
    proposal: P;
    conversionProposal: P;
    workflowForms: Record<string, string>;
    workflowFormDetails: Record<string, { status: string; data?: Record<string, string> }>;
    workflowEvents: Record<string, { status: string; actor?: string; note?: string; occurred_at?: string }>;
    fikStatuses: Record<string, string>;
    flash?: { success?: string; error?: string };
};
type S = {
    n: string;
    t: string;
    d: string;
    href?: string;
    external?: boolean;
    state?: string;
    actionLabel?: string;
    fikStatus?: string;
    detail?: [string, string][];
};
const fik = {
    pengantar: "/mahasiswa/fik/pengantar/form",
    dpl: "/mahasiswa/fik/dpl/form",
    akhir: "/mahasiswa/fik/terima-kasih/form",
};
export default function Onboarding({
    internship,
    proposal,
    conversionProposal,
    workflowForms,
    workflowFormDetails,
    workflowEvents,
    fikStatuses,
    flash,
}: Props) {
    const fikFlowStatus = fikStatuses.pengantar ?? "ID diterima";
    const dplStatus = fikStatuses.dpl ?? "Belum diajukan";
    const defaultStage = fikFlowStatus === "ID diterima" ? 1 : 2;
    const requestedStage = Number(new URLSearchParams(window.location.search).get("stage"));
    const initialStage = Number.isInteger(requestedStage) && requestedStage >= 0 && requestedStage <= 7 ? requestedStage : defaultStage;
    const [active, setActive] = useState(initialStage);
    const ps = proposal?.status ?? "draft";
    const cps = conversionProposal?.status ?? "draft";
    const claimStatus = workflowForms["klaim-nilai"] ?? "draft";
    const claimDocumentStatus = workflowForms["dokumen-klaim"] ?? "draft";
    const proposalReady = ps === "draft" || ps === "revision";
    const detail = (rows: [string, string | undefined][]) => rows.filter(([, value]) => value && value !== "-") as [string, string][];
    const event = (phase: string) => workflowEvents[phase];
    const groups: { t: string; s: S[] }[] = [
        {
            t: "Pengajuan ID Magang",
            s: [
                {
                    n: "1",
                    t: "Buat ID (FIK)",
                    d: "Selesai. Diverifikasi FIK.",
                    state: "done",
                    detail: detail([["Status", "Terverifikasi FIK"], ["NIM", internship.nim]]),
                },
                {
                    n: "2",
                    t: "Dapat ID",
                    d: `Selesai. ID Magang: ${internship.id_magang}`,
                    state: "done",
                    detail: detail([["ID Magang", internship.id_magang], ["Instansi tujuan", internship.company_name]]),
                },
            ],
        },
        {
            t: "Pengajuan Proposal",
            s: [
                {
                    n: "3–4",
                    t: "Buat & Mengajukan Proposal",
                    d: proposalReady
                        ? "Mahasiswa · isi dan kirim proposal 2 halaman."
                        : `Status proposal: ${ps}`,
                    href: proposalReady ? "/mahasiswa/proposal" : undefined,
                    state:
                        ps === "approved"
                            ? "done"
                            : ps === "submitted"
                              ? "audit"
                              : ps === "revision"
                                ? "revision"
                                : "active",
                    detail: ps === "approved" || ps === "submitted" ? detail([["Status", ps === "approved" ? "Disetujui" : "Dikirim untuk audit"], ["Tanggal pengajuan", proposal?.submitted_at ? new Date(proposal.submitted_at).toLocaleDateString("id-ID") : undefined]]) : undefined,
                },
                {
                    n: "5",
                    t: "Review Proposal",
                    d: "Admin Prodi · audit dokumen.",
                    state:
                        ps === "approved" ? "done" : "audit",
                    detail: ps === "approved" ? detail([["Status", "Disetujui Admin Prodi"], ["Catatan review", proposal?.review_note ?? "Tidak ada catatan"]]) : undefined,
                },
                {
                    n: "6",
                    t: "Revisi / ACC",
                    d:
                        ps === "approved"
                            ? "Proposal disetujui Admin Prodi."
                            : ps === "revision"
                              ? (proposal?.review_note ??
                                "Proposal perlu direvisi.")
                              : ps === "submitted"
                                ? "Menunggu keputusan Admin Prodi."
                                : "Belum diajukan.",
                    state:
                        ps === "approved"
                            ? "done"
                            : ps === "revision"
                              ? "revision"
                              : "audit",
                },
            ],
        },
        {
            t: "Pengajuan Surat Pengantar",
            s: [
                {
                    n: "7",
                    t: "Mengajukan Surat Pengantar",
                    d: `Mahasiswa · status FIK: ${fikFlowStatus}`,
                    href: fik.pengantar,
                    fikStatus: fikFlowStatus,
                    state:
                        fikFlowStatus === "Surat dikirim ke Mitra"
                            ? "done"
                             : "active",
                    detail: fikFlowStatus === "Surat dikirim ke Mitra" ? detail([["Status Form FIK", "Terkirim"], ["Instansi tujuan", internship.company_name], ["Tanggal pengiriman", event("pengantar")?.occurred_at ? new Date(event("pengantar")!.occurred_at!).toLocaleDateString("id-ID") : undefined]]) : undefined,
                },
                {
                    n: "8",
                    t: "Respon Mitra",
                    d:
                        fikFlowStatus === "Surat dikirim ke Mitra"
                            ? "Surat balasan Mitra telah diterima."
                            : "Menunggu surat balasan Mitra.",
                    href:
                        fikFlowStatus === "Surat dikirim ke Mitra"
                            ? "/mahasiswa/fik/document"
                            : undefined,
                    state:
                        fikFlowStatus === "Surat dikirim ke Mitra"
                            ? "done"
                            : "audit",
                    actionLabel: "Download Surat Balasan PDF",
                },
            ],
        },
        {
            t: "Pengajuan DPL",
            s: [
                {
                    n: "9",
                    t: "Mengajukan Dospem",
                    d: `Mahasiswa · status FIK: ${dplStatus}`,
                    href: dplStatus === "Belum diajukan" ? fik.dpl : undefined,
                    fikStatus: dplStatus,
                    state: dplStatus === "Belum diajukan" ? "active" : "done",
                },
                {
                    n: "10",
                    t: "Pemberitahuan Dosen",
                    d:
                        dplStatus === "Mahasiswa menerima nama dosen"
                            ? `DPL ditetapkan: ${internship.dpl_name ?? "Dosen Pembimbing Dummy"}`
                            : dplStatus === "Pengajuan dosen ke fakultas"
                              ? "Fakultas sedang menetapkan DPL."
                              : dplStatus === "Form terkirim"
                                ? "Form diterima. Lanjutkan pengajuan ke Fakultas."
                                : "Menunggu form pengajuan Dospem.",
                    href:
                        dplStatus === "Mahasiswa menerima nama dosen"
                            ? "/mahasiswa/fik/dpl/resend"
                            : dplStatus === "Form terkirim" ||
                                dplStatus === "Pengajuan dosen ke fakultas"
                              ? fik.dpl
                              : undefined,
                    fikStatus: dplStatus,
                    actionLabel:
                        dplStatus === "Mahasiswa menerima nama dosen"
                            ? "Kirim ulang email ke DPL"
                            : undefined,
                    state:
                        dplStatus === "Mahasiswa menerima nama dosen"
                            ? "done"
                            : dplStatus === "Belum diajukan"
                              ? "audit"
                              : "active",
                },
            ],
        },
        {
            t: "Pengajuan Rencana Magang",
            s: [
                {
                    n: "11",
                    t: "Mengajukan Rencana Magang (BIMA)",
                    d:
                        cps === "revision"
                            ? "DPL meminta revisi. Perbaiki lalu ajukan kembali."
                            : cps === "rejected"
                              ? "Usulan ditolak DPL. Perbaiki lalu ajukan kembali."
                              : cps === "draft"
                                ? "Mahasiswa · rencana dan konversi."
                                : "Rencana magang sudah diajukan ke DPL.",
                    href: ps === "approved" ? "/mahasiswa/konversi" : undefined,
                    state:
                        cps === "approved" || cps === "submitted"
                            ? "done"
                            : cps === "revision" || cps === "rejected"
                              ? "revision"
                              : "active",
                },
                {
                    n: "12",
                    t: "Review Ajuan (DPL)",
                    d:
                        cps === "submitted"
                            ? "DPL sedang mereview rencana."
                            : ["approved", "revision", "rejected"].includes(cps)
                              ? "Review DPL selesai."
                              : "Menunggu mahasiswa mengajukan rencana.",
                    state:
                        ["approved", "revision", "rejected"].includes(cps)
                            ? "done"
                            : cps === "submitted"
                              ? "active"
                              : "audit",
                },
                {
                    n: "13",
                    t: "Revisi / ACC",
                    d:
                        cps === "approved"
                            ? "Rencana magang disetujui DPL."
                            : cps === "revision"
                              ? (conversionProposal?.review_note ?? "DPL meminta revisi.")
                              : cps === "rejected"
                                ? (conversionProposal?.review_note ?? "Rencana magang ditolak DPL.")
                                : cps === "submitted"
                                  ? "Menunggu keputusan DPL."
                                  : "Belum diajukan.",
                    state:
                        cps === "approved"
                            ? "done"
                            : cps === "revision" || cps === "rejected"
                              ? "revision"
                              : "audit",
                },
            ],
        },
        {
            t: "Proses Magang",
            s: [
                { n: "14", t: "Magang", d: "Mahasiswa · proses berjalan sampai periode magang selesai.", state: "active" },
                {
                    n: "15",
                    t: "Logbook (SEMAR)",
                    d: "Mahasiswa · logbook tetap dapat diakses dan diperbarui selama magang.",
                    href: "/mahasiswa/form/logbook",
                    state: "active",
                },
                {
                    n: "16",
                    t: "Penilaian Mitra",
                    d: workflowForms["penilaian-mitra"] === "completed" ? "Penilaian PIC sudah diterima." : workflowForms["penilaian-mitra"] === "requested" ? "Permintaan terkirim. Menunggu penilaian PIC." : "Minta PIC mengisi penilaian berdasarkan MK dan CPMK usulan.",
                    href: cps === "approved" && workflowForms["penilaian-mitra"] !== "completed" ? "/mahasiswa/penilaian-mitra/request" : undefined,
                    actionLabel: "Minta Penilaian ke PIC",
                    state: workflowForms["penilaian-mitra"] === "completed" ? "done" : "active",
                },
            ],
        },
        {
            t: "Laporan Hasil Magang",
            s: [
                {
                    n: "17",
                    t: "Laporan Magang",
                    d: "Mahasiswa · laporan dan bukti. Dapat diedit kapan saja.",
                    href: "/mahasiswa/laporan",
                    state: "active",
                },
                {
                    n: "18",
                    t: "Surat Ucapan Terima Kasih",
                    d: fikStatuses["terima-kasih"] === "Diterima oleh Mitra"
                        ? "Ucapan terima kasih sudah diterima Mitra."
                        : fikStatuses["terima-kasih"] === "Dikirim ke Mitra"
                          ? "FIK sudah mengirim ucapan terima kasih ke Mitra. Menunggu diterima Mitra."
                          : fikStatuses["terima-kasih"] === "Diterima oleh FIK"
                            ? "Ucapan terima kasih sudah diterima FIK. FIK akan meneruskannya ke Mitra."
                            : fikStatuses["terima-kasih"] === "Dikirim"
                              ? "Ucapan terima kasih sudah dikirim. Menunggu diterima FIK."
                              : "Mahasiswa · kirim ucapan terima kasih ke FIK.",
                    href: fikStatuses["terima-kasih"] === "Diterima oleh Mitra" ? undefined : fik.akhir,
                    fikStatus: fikStatuses["terima-kasih"] ?? "ID diterima",
                    state: fikStatuses["terima-kasih"] === "Diterima oleh Mitra" ? "done" : "active",
                },
            ],
        },
        {
            t: "Pengajuan Konversi Magang",
            s: [
                {
                    n: "19",
                    t: "Melengkapi Dokumen Klaim",
                    d: claimDocumentStatus === "submitted" ? "Dokumen klaim sudah lengkap." : "Mahasiswa · lengkapi dokumen sebelum klaim nilai.",
                    href: "/mahasiswa/form/dokumen-klaim",
                    state: claimDocumentStatus === "submitted" ? "done" : "active",
                },
                {
                    n: "20",
                    t: "Klaim Nilai & Review DPL (BIMA)",
                    d:
                        claimStatus === "approved" ? "Pengajuan konversi disetujui DPL." :
                        claimStatus === "submitted" ? "Pengajuan terkirim. Menunggu review DPL." :
                        claimStatus === "revision" ? "DPL meminta revisi pengajuan." :
                        claimStatus === "rejected" ? "Pengajuan ditolak DPL." :
                        claimDocumentStatus !== "submitted" ? "Lengkapi dokumen klaim no.19 terlebih dahulu." : "Mahasiswa · ajukan klaim konversi.",
                    href: claimDocumentStatus === "submitted" ? "/mahasiswa/form/klaim-nilai" : undefined,
                    state: claimStatus === "approved" ? "done" : claimStatus === "revision" || claimStatus === "rejected" ? "revision" : claimStatus === "submitted" ? "active" : undefined,
                },
                { n: "21", t: "Rilis Nilai", d: "Admin Prodi · rilis." },
            ],
        },
    ];
    const group = groups[active];
    const selectStage = (stage: number) => {
        const url = new URL(window.location.href);
        url.searchParams.set("stage", String(stage));
        window.history.replaceState({}, "", url);
        setActive(stage);
    };
    return (
        <>
            <Head title="Onboarding | RAMA" />
            <StudentShell
                studentName={internship.student_name}
                nim={internship.id_magang}
            >
                <header className="border-b bg-white px-6 py-6">
                    <p className="text-sm text-slate-500">
                        Onboarding Bertahap
                    </p>
                    <h1 className="text-2xl font-bold text-violet-900">
                        Detail Tahap Proses
                    </h1>
                    <button
                        type="button"
                        onClick={() => {
                            if (window.confirm("Reset seluruh progress onboarding demo? Data master mahasiswa tetap aman.")) {
                                router.post("/mahasiswa/onboarding/reset");
                            }
                        }}
                        className="mt-4 rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-700 hover:bg-red-50"
                    >
                        Reset Progress Demo
                    </button>
                </header>
                {(flash?.success || flash?.error) && (
                    <p
                        className={`mx-6 mt-4 rounded-xl px-4 py-3 text-sm font-semibold ${flash.error ? "bg-red-50 text-red-700" : "bg-emerald-50 text-emerald-700"}`}
                    >
                        {flash.error ?? flash.success}
                    </p>
                )}
                <div className="lg:grid lg:grid-cols-[270px_1fr]">
                    <aside className="border-r bg-white p-4">
                        <div className="space-y-1">
                            {groups.map((g, i) => {
                                const completed = g.s.filter(
                                    (step) => step.state === "done",
                                ).length;
                                const complete = completed === g.s.length;
                                return (
                                    <button
                                        key={g.t}
                                         onClick={() => selectStage(i)}
                                        className={`flex w-full items-center gap-3 rounded-xl p-3 text-left ${i === active ? "bg-violet-100 text-violet-900" : "text-slate-600"}`}
                                    >
                                        <span
                                            className={`grid h-7 w-7 place-items-center rounded-full ${complete ? "bg-emerald-500 text-white" : i === active ? "bg-violet-700 text-white" : "bg-slate-100"}`}
                                        >
                                            {complete ? (
                                                <CheckCircle2 size={15} />
                                            ) : (
                                                i + 1
                                            )}
                                        </span>
                                        <span className="flex-1">
                                            <b className="block text-sm">
                                                {g.t}
                                            </b>
                                            <small>
                                                {complete
                                                    ? "Selesai"
                                                    : `${completed}/${g.s.length} sub-tahap selesai`}
                                            </small>
                                        </span>
                                        <ChevronRight size={14} />
                                    </button>
                                );
                            })}
                        </div>
                    </aside>
                    <main className="bg-[#faf7ff] p-6 md:p-10">
                        <div className="mx-auto max-w-3xl">
                            <h2 className="text-3xl font-bold text-violet-950">
                                {group.t}
                            </h2>
                            <div className="mt-8 space-y-4">
                                {group.s.map((s) => (
                                    <article
                                        key={s.n}
                                        className="rounded-2xl border border-emerald-100 bg-white p-5"
                                    >
                                        <div className="flex gap-4">
                                            <Status state={s.state} />
                                            <div className="flex-1">
                                                <div className="flex items-start justify-between gap-3">
                                                    <h3 className="font-bold">
                                                        {s.n}. {s.t}
                                                    </h3>
                                                    <Badge state={s.state} />
                                                </div>
                                                 <p className="mt-1 text-sm leading-6 text-slate-600">
                                                     {s.d}
                                                 </p>
                                                 {s.state === "done" && s.detail && <div className="mt-4 space-y-2">{s.detail.map(([label, value]) => <div key={label} className="flex justify-between gap-4 rounded-xl border border-emerald-100 bg-emerald-50/60 px-3 py-2 text-sm"><span className="text-slate-600">{label}</span><strong className="text-right text-slate-900">{value}</strong></div>)}</div>}
                                                 {s.href &&
                                                     s.href === "/mahasiswa/penilaian-mitra/request" ? (
                                                         <button type="button" onClick={() => router.post(s.href!)} className="mt-4 inline-flex items-center gap-2 rounded-lg bg-violet-800 px-4 py-2 text-sm font-bold text-white">
                                                             {s.actionLabel}
                                                         </button>
                                                     ) : s.href &&
                                                     (s.href ===
                                                    "/mahasiswa/fik/dpl/resend" ? (
                                                        <button
                                                             type="button"
                                                             onClick={() =>
                                                                     router.post(s.href!)
                                                             }
                                                            className="mt-4 inline-flex items-center gap-2 rounded-lg bg-violet-800 px-4 py-2 text-sm font-bold text-white"
                                                        >
                                                            {s.actionLabel}
                                                        </button>
                                                    ) : s.href.startsWith(
                                                          "/mahasiswa/fik/",
                                                      ) &&
                                                      s.href !==
                                                          "/mahasiswa/fik/document" ? (
                                                        s.fikStatus !==
                                                            "Surat dikirim ke Mitra" && (
                                                            <button
                                                                type="button"
                                                                onClick={() =>
                                                                     window.location.assign(s.href!)
                                                                }
                                                                className="mt-4 inline-flex items-center gap-2 rounded-lg bg-violet-800 px-4 py-2 text-sm font-bold text-white"
                                                            >
                                                                Buka Form FIK
                                                            </button>
                                                        )
                                                    ) : s.external ? (
                                                        <a
                                                            href={s.href}
                                                            className="mt-4 inline-flex items-center gap-2 rounded-lg bg-violet-800 px-4 py-2 text-sm font-bold text-white"
                                                        >
                                                            Buka Form FIK{" "}
                                                            <ExternalLink
                                                                size={14}
                                                            />
                                                        </a>
                                                    ) : (
                                                        <Link
                                                            href={s.href}
                                                            className="mt-4 inline-block rounded-lg bg-violet-800 px-4 py-2 text-sm font-bold text-white"
                                                        >
                                                            {s.actionLabel ??
                                                                "Buka Form / Audit Status"}
                                                        </Link>
                                                    ))}
                                            </div>
                                        </div>
                                    </article>
                                ))}
                            </div>
                        </div>
                    </main>
                </div>
            </StudentShell>
        </>
    );
}
function Status({ state }: { state?: string }) {
    return state === "done" ? (
        <CheckCircle2 className="shrink-0 text-emerald-500" />
    ) : (
        <CircleDot
            className={`shrink-0 ${state === "audit" || state === "revision" ? "text-amber-500" : "text-violet-600"}`}
        />
    );
}
function Badge({ state }: { state?: string }) {
    return (
        <span className="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
            ◉{" "}
            {state === "done"
                ? "Selesai"
                : state === "audit"
                  ? "Diaudit"
                  : state === "revision"
                    ? "Revisi"
                    : "Aktif"}
        </span>
    );
}
