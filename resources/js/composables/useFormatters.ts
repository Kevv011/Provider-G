const LOCALE = 'es-SV';

const currencyFormatter = new Intl.NumberFormat(LOCALE, {
    style: 'currency',
    currency: 'USD',
});

const numberFormatter = new Intl.NumberFormat(LOCALE, {
    maximumFractionDigits: 2,
});

const dateFormatter = new Intl.DateTimeFormat(LOCALE, { dateStyle: 'medium' });

const dateTimeFormatter = new Intl.DateTimeFormat(LOCALE, {
    dateStyle: 'medium',
    timeStyle: 'short',
});

const toNumber = (value: string | number | null | undefined): number =>
    value === null || value === undefined || value === '' ? 0 : Number(value);

// Formateadores centralizados (frontend-design §4): siempre Intl, nunca formatos manuales.
export function useFormatters() {
    const formatCurrency = (
        value: string | number | null | undefined,
    ): string => currencyFormatter.format(toNumber(value));

    const formatNumber = (value: string | number | null | undefined): string =>
        numberFormatter.format(toNumber(value));

    const formatDate = (value: string | null | undefined): string =>
        value ? dateFormatter.format(new Date(value)) : '—';

    const formatDateTime = (value: string | null | undefined): string =>
        value ? dateTimeFormatter.format(new Date(value)) : '—';

    return {
        formatCurrency,
        formatNumber,
        formatDate,
        formatDateTime,
        toNumber,
    };
}
