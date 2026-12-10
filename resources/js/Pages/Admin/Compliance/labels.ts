/** Shared wording and colours for compliance statuses (text always accompanies colour). */
export const tone: Record<string, string> = {
    compliant: 'bg-[#e3f0e5] text-success', certified: 'bg-[#e3f0e5] text-success', assessed: 'bg-[#e3f0e5] text-success',
    in_progress: 'bg-[#fff4d6] text-[#6b4e00]', assessment_in_progress: 'bg-[#fff4d6] text-[#6b4e00]', partial: 'bg-[#fff4d6] text-[#6b4e00]',
    not_verified: 'bg-paper text-ink-muted', none: 'bg-paper text-ink-muted', not_assessed: 'bg-paper text-ink-muted',
    implemented: 'bg-[#e3f0e5] text-success', not_applicable: 'bg-paper text-ink-muted',
    gap: 'bg-[#fbe4e1] text-alert', withdrawn: 'bg-[#fbe4e1] text-alert', expired: 'bg-[#fbe4e1] text-alert',
    pass: 'bg-[#e3f0e5] text-success', warn: 'bg-[#fff4d6] text-[#6b4e00]', fail: 'bg-[#fbe4e1] text-alert', error: 'bg-[#fbe4e1] text-alert', skip: 'bg-paper text-ink-muted',
};
export const tag = 'inline-block rounded-sm px-1.5 py-0.5 text-xs font-medium';
export const date = (s?: string | null) => (s ? new Date(s).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }) : '—');
export const when = (s?: string | null) => (s ? new Date(s.replace(' ', 'T')).toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' }) : '—');
