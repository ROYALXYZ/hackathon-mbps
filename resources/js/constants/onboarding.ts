import type { Internship } from '@/types';

export type StepState = 'done' | 'active' | 'audit' | 'revision';

export interface OnboardingStep {
    number: string;
    title: string;
    description: string;
    href?: string;
    state?: StepState;
    actionLabel?: string;
    fikStatus?: string;
    detail?: Array<[string, string]>;
}

export interface OnboardingGroup {
    title: string;
    steps: OnboardingStep[];
}

export interface OnboardingContext {
    internship: Pick<Internship, 'student_name' | 'nim' | 'id_magang' | 'company_name' | 'dpl_name'>;
    proposal?: { status?: string; review_note?: string; submitted_at?: string } | null;
    conversionProposal?: { status?: string; review_note?: string } | null;
    workflowForms: Record<string, string>;
    workflowEvents: Record<string, { status: string; actor?: string; note?: string; occurred_at?: string }>;
    fikStatuses: Record<string, string>;
}

const FIK_FORM_PATHS = {
    pengantar: '/mahasiswa/fik/pengantar/form',
    dpl: '/mahasiswa/fik/dpl/form',
    thankYou: '/mahasiswa/fik/terima-kasih/form',
} as const;

const PROPOSAL_DECISION_STATUSES = ['approved', 'revision', 'rejected'] as const;

function isDecisionStatus(status?: string): boolean {
    return PROPOSAL_DECISION_STATUSES.includes(status as (typeof PROPOSAL_DECISION_STATUSES)[number]);
}

function formatDetailDate(value?: string): string | undefined {
    return value ? new Date(value).toLocaleDateString('id-ID') : undefined;
}

function pruneDetail(rows: Array<[string, string | undefined]>): Array<[string, string]> {
    return rows.filter((row): row is [string, string] => Boolean(row[1]) && row[1] !== '-');
}

function buildIdentitySteps(internship: OnboardingContext['internship']): OnboardingStep[] {
    return [
        {
            number: '1',
            title: 'Buat ID (FIK)',
            description: 'Selesai. Diverifikasi FIK.',
            state: 'done',
            detail: pruneDetail([
                ['Status', 'Terverifikasi FIK'],
                ['NIM', internship.nim],
            ]),
        },
        {
            number: '2',
            title: 'Dapat ID',
            description: `Selesai. ID Magang: ${internship.id_magang}`,
            state: 'done',
            detail: pruneDetail([
                ['ID Magang', internship.id_magang],
                ['Instansi tujuan', internship.company_name],
            ]),
        },
    ];
}

function mapProposalState(status: string): StepState {
    switch (status) {
        case 'approved':
            return 'done';
        case 'submitted':
            return 'audit';
        case 'revision':
            return 'revision';
        default:
            return 'active';
    }
}

function buildProposalSteps(
    proposal: OnboardingContext['proposal'],
): OnboardingStep[] {
    const status = proposal?.status ?? 'draft';
    const canEdit = status === 'draft' || status === 'revision';
    const hasDecision = status === 'approved' || status === 'submitted';

    return [
        {
            number: '3–4',
            title: 'Buat & Mengajukan Proposal',
            description: canEdit
                ? 'Mahasiswa · isi dan kirim proposal 2 halaman.'
                : `Status proposal: ${status}`,
            href: canEdit ? '/mahasiswa/proposal' : undefined,
            state: mapProposalState(status),
            detail: hasDecision
                ? pruneDetail([
                      ['Status', status === 'approved' ? 'Disetujui' : 'Dikirim untuk audit'],
                      [
                          'Tanggal pengajuan',
                          proposal?.submitted_at ? formatDetailDate(proposal.submitted_at) : undefined,
                      ],
                  ])
                : undefined,
        },
        {
            number: '5',
            title: 'Review Proposal',
            description: 'Admin Prodi · audit dokumen.',
            state: status === 'approved' ? 'done' : 'audit',
            detail:
                status === 'approved'
                    ? pruneDetail([
                          ['Status', 'Disetujui Admin Prodi'],
                          ['Catatan review', proposal?.review_note || 'Tidak ada catatan'],
                      ])
                    : undefined,
        },
        {
            number: '6',
            title: 'Revisi / ACC',
            description:
                status === 'approved'
                    ? 'Proposal disetujui Admin Prodi.'
                    : status === 'revision'
                      ? (proposal?.review_note ?? 'Proposal perlu direvisi.')
                      : status === 'submitted'
                        ? 'Menunggu keputusan Admin Prodi.'
                        : 'Belum diajukan.',
            state: status === 'approved' ? 'done' : status === 'revision' ? 'revision' : 'audit',
        },
    ];
}

function buildCoverLetterSteps(
    internship: OnboardingContext['internship'],
    context: OnboardingContext,
): OnboardingStep[] {
    const coverLetterStatus = context.fikStatuses.pengantar ?? 'ID diterima';
    const sentToPartner = coverLetterStatus === 'Surat dikirim ke Mitra';

    return [
        {
            number: '7',
            title: 'Mengajukan Surat Pengantar',
            description: `Mahasiswa · status FIK: ${coverLetterStatus}`,
            href: FIK_FORM_PATHS.pengantar,
            fikStatus: coverLetterStatus,
            state: sentToPartner ? 'done' : 'active',
            detail: sentToPartner
                ? pruneDetail([
                      ['Status Form FIK', 'Terkirim'],
                      ['Instansi tujuan', internship.company_name],
                      ['Tanggal pengiriman', formatDetailDate(context.workflowEvents.pengantar?.occurred_at)],
                  ])
                : undefined,
        },
        {
            number: '8',
            title: 'Respon Mitra',
            description: sentToPartner
                ? 'Surat balasan Mitra telah diterima.'
                : 'Menunggu surat balasan Mitra.',
            href: sentToPartner ? '/mahasiswa/fik/document' : undefined,
            state: sentToPartner ? 'done' : 'audit',
            actionLabel: 'Download Surat Balasan PDF',
        },
    ];
}

function buildSupervisorSteps(internship: OnboardingContext['internship'], context: OnboardingContext): OnboardingStep[] {
    const supervisorStatus = context.fikStatuses.dpl ?? 'Belum diajukan';
    const assigned = supervisorStatus === 'Mahasiswa menerima nama dosen';

    return [
        {
            number: '9',
            title: 'Mengajukan Dospem',
            description: `Mahasiswa · status FIK: ${supervisorStatus}`,
            href: supervisorStatus === 'Belum diajukan' ? FIK_FORM_PATHS.dpl : undefined,
            fikStatus: supervisorStatus,
            state: assigned ? 'done' : supervisorStatus === 'Belum diajukan' ? 'active' : 'audit',
        },
        {
            number: '10',
            title: 'Pemberitahuan Dosen',
            description:
                assigned
                    ? `DPL ditetapkan: ${internship.dpl_name ?? 'Dosen Pembimbing Dummy'}`
                    : supervisorStatus === 'Pengajuan dosen ke fakultas'
                      ? 'Fakultas sedang menetapkan DPL.'
                      : supervisorStatus === 'Form terkirim'
                        ? 'Form diterima. Lanjutkan pengajuan ke Fakultas.'
                        : 'Menunggu form pengajuan Dospem.',
            href: assigned
                ? '/mahasiswa/fik/dpl/resend'
                : supervisorStatus === 'Form terkirim' || supervisorStatus === 'Pengajuan dosen ke fakultas'
                  ? FIK_FORM_PATHS.dpl
                  : undefined,
            fikStatus: supervisorStatus,
            actionLabel: assigned ? 'Kirim ulang email ke DPL' : undefined,
            state: assigned ? 'done' : supervisorStatus === 'Belum diajukan' ? 'audit' : 'active',
        },
    ];
}

function buildInternshipPlanSteps(context: OnboardingContext): OnboardingStep[] {
    const conversion = context.conversionProposal;
    const status = conversion?.status ?? 'draft';
    const decided = isDecisionStatus(status);
    const proposalApproved = context.proposal?.status === 'approved';

    return [
        {
            number: '11',
            title: 'Mengajukan Rencana Magang (BIMA)',
            description:
                status === 'revision'
                    ? 'DPL meminta revisi. Perbaiki lalu ajukan kembali.'
                    : status === 'rejected'
                      ? 'Usulan ditolak DPL. Perbaiki lalu ajukan kembali.'
                      : status === 'draft'
                        ? 'Mahasiswa · rencana dan konversi.'
                        : 'Rencana magang sudah diajukan ke DPL.',
            href: proposalApproved ? '/mahasiswa/konversi' : undefined,
            state:
                status === 'approved' || status === 'submitted'
                    ? 'done'
                    : status === 'revision' || status === 'rejected'
                      ? 'revision'
                      : 'active',
        },
        {
            number: '12',
            title: 'Review Ajuan (DPL)',
            description: decided
                ? 'Review DPL selesai.'
                : status === 'submitted'
                  ? 'DPL sedang mereview rencana.'
                  : 'Menunggu mahasiswa mengajukan rencana.',
            state: decided ? 'done' : status === 'submitted' ? 'active' : 'audit',
        },
        {
            number: '13',
            title: 'Revisi / ACC',
            description:
                status === 'approved'
                    ? 'Rencana magang disetujui DPL.'
                    : status === 'revision'
                      ? (conversion?.review_note ?? 'DPL meminta revisi.')
                      : status === 'rejected'
                        ? (conversion?.review_note ?? 'Rencana magang ditolak DPL.')
                        : status === 'submitted'
                          ? 'Menunggu keputusan DPL.'
                          : 'Belum diajukan.',
            state: status === 'approved' ? 'done' : status === 'revision' || status === 'rejected' ? 'revision' : 'audit',
        },
    ];
}

function buildInternshipProcessSteps(context: OnboardingContext): OnboardingStep[] {
    const partnerAssessmentStatus = context.workflowForms['penilaian-mitra'];
    const conversionApproved = context.conversionProposal?.status === 'approved';

    return [
        {
            number: '14',
            title: 'Magang',
            description: 'Mahasiswa · proses berjalan sampai periode magang selesai.',
            state: 'active',
        },
        {
            number: '15',
            title: 'Logbook (SEMAR)',
            description: 'Mahasiswa · logbook tetap dapat diakses dan diperbarui selama magang.',
            href: '/mahasiswa/form/logbook',
            state: 'active',
        },
        {
            number: '16',
            title: 'Penilaian Mitra',
            description:
                partnerAssessmentStatus === 'completed'
                    ? 'Penilaian PIC sudah diterima.'
                    : partnerAssessmentStatus === 'requested'
                      ? 'Permintaan terkirim. Menunggu penilaian PIC.'
                      : 'Minta PIC mengisi penilaian berdasarkan MK dan CPMK usulan.',
            href:
                conversionApproved && partnerAssessmentStatus !== 'completed'
                    ? '/mahasiswa/penilaian-mitra/request'
                    : undefined,
            actionLabel: 'Minta Penilaian ke PIC',
            state: partnerAssessmentStatus === 'completed' ? 'done' : 'active',
        },
    ];
}

function describeThanksProgress(thanksStatus: string): string {
    switch (thanksStatus) {
        case 'Diterima oleh Mitra':
            return 'Ucapan terima kasih sudah diterima Mitra.';
        case 'Dikirim ke Mitra':
            return 'FIK sudah mengirim ucapan terima kasih ke Mitra. Menunggu diterima Mitra.';
        case 'Diterima oleh FIK':
            return 'Ucapan terima kasih sudah diterima FIK. FIK akan meneruskannya ke Mitra.';
        case 'Dikirim':
            return 'Ucapan terima kasih sudah dikirim. Menunggu diterima FIK.';
        default:
            return 'Mahasiswa · kirim ucapan terima kasih ke FIK.';
    }
}

function buildReportSteps(context: OnboardingContext): OnboardingStep[] {
    const thanksStatus = context.fikStatuses['terima-kasih'] ?? 'ID diterima';
    const receivedByPartner = thanksStatus === 'Diterima oleh Mitra';

    return [
        {
            number: '17',
            title: 'Laporan Magang',
            description: 'Mahasiswa · laporan dan bukti. Dapat diedit kapan saja.',
            href: '/mahasiswa/laporan',
            state: 'active',
        },
        {
            number: '18',
            title: 'Surat Ucapan Terima Kasih',
            description: describeThanksProgress(thanksStatus),
            href: receivedByPartner ? undefined : FIK_FORM_PATHS.thankYou,
            fikStatus: thanksStatus,
            state: receivedByPartner ? 'done' : 'active',
        },
    ];
}

function describeClaimProgress(claimStatus: string, documentsSubmitted: boolean): string {
    if (claimStatus === 'approved') return 'Pengajuan konversi disetujui DPL.';
    if (claimStatus === 'submitted') return 'Pengajuan terkirim. Menunggu review DPL.';
    if (claimStatus === 'revision') return 'DPL meminta revisi pengajuan.';
    if (claimStatus === 'rejected') return 'Pengajuan ditolak DPL.';
    if (!documentsSubmitted) return 'Lengkapi dokumen klaim no.19 terlebih dahulu.';

    return 'Mahasiswa · ajukan klaim konversi.';
}

function buildClaimSteps(context: OnboardingContext): OnboardingStep[] {
    const claimStatus = context.workflowForms['klaim-nilai'] ?? 'draft';
    const documentStatus = context.workflowForms['dokumen-klaim'] ?? 'draft';
    const documentsSubmitted = documentStatus === 'submitted';

    return [
        {
            number: '19',
            title: 'Melengkapi Dokumen Klaim',
            description: documentsSubmitted
                ? 'Dokumen klaim sudah lengkap.'
                : 'Mahasiswa · lengkapi dokumen sebelum klaim nilai.',
            href: '/mahasiswa/form/dokumen-klaim',
            state: documentsSubmitted ? 'done' : 'active',
        },
        {
            number: '20',
            title: 'Klaim Nilai & Review DPL (BIMA)',
            description: describeClaimProgress(claimStatus, documentsSubmitted),
            href: documentsSubmitted ? '/mahasiswa/form/klaim-nilai' : undefined,
            state:
                claimStatus === 'approved'
                    ? 'done'
                    : claimStatus === 'revision' || claimStatus === 'rejected'
                      ? 'revision'
                      : claimStatus === 'submitted'
                        ? 'active'
                        : undefined,
        },
        {
            number: '21',
            title: 'Rilis Nilai',
            description: 'Admin Prodi · rilis.',
        },
    ];
}

export function buildOnboardingGroups(context: OnboardingContext): OnboardingGroup[] {
    return [
        { title: 'Pengajuan ID Magang', steps: buildIdentitySteps(context.internship) },
        { title: 'Pengajuan Proposal', steps: buildProposalSteps(context.proposal) },
        { title: 'Pengajuan Surat Pengantar', steps: buildCoverLetterSteps(context.internship, context) },
        { title: 'Pengajuan DPL', steps: buildSupervisorSteps(context.internship, context) },
        { title: 'Pengajuan Rencana Magang', steps: buildInternshipPlanSteps(context) },
        { title: 'Proses Magang', steps: buildInternshipProcessSteps(context) },
        { title: 'Laporan Hasil Magang', steps: buildReportSteps(context) },
        { title: 'Pengajuan Konversi Magang', steps: buildClaimSteps(context) },
    ];
}
