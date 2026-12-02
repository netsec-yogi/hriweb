const tz = 'Asia/Kolkata';
export const fmtDate = (d?: string | null, opts: Intl.DateTimeFormatOptions = { day: 'numeric', month: 'long', year: 'numeric' }) =>
    d ? new Intl.DateTimeFormat('en-IN', { timeZone: tz, ...opts }).format(new Date(d.length === 10 ? d + 'T00:00:00+05:30' : d)) : '';
export const fmtDateTime = (d?: string | null) => fmtDate(d, { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
export const dayParts = (d?: string | null) => d ? { day: fmtDate(d, { day: '2-digit' }), month: fmtDate(d, { month: 'short' }), weekday: fmtDate(d, { weekday: 'short' }) } : null;
export const fileSize = (n: number) => n > 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(n / 1024)) + ' KB';
export const isExternal = (u: string) => /^https?:\/\//.test(u);
