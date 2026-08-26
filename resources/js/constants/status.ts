export const workflowStatusLabel: Record<string, string> = {
    draft: 'Draft',
    submitted: 'Dikirim',
    revision: 'Revisi',
    approved: 'Disetujui',
    rejected: 'Ditolak',
    released: 'Dirilis',
};

export function statusLabel(status?: string | null): string {
    if (!status || status === 'Belum diajukan') {
        return 'Belum diajukan';
    }

    return workflowStatusLabel[status] ?? status;
}
