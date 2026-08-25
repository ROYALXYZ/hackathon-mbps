const locale = 'id-ID';

export function formatDate(value?: string | null): string {
    if (!value) {
        return '-';
    }

    return new Date(value).toLocaleDateString(locale, {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
}

export function formatDateTime(value?: string | null): string {
    if (!value) {
        return '-';
    }

    return new Date(value).toLocaleString(locale);
}

export function formatDateRange(start?: string | null, end?: string | null): string {
    return `${formatDate(start)} - ${formatDate(end)}`;
}
