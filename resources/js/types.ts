export interface MenuItem { label: string; url: string; newTab: boolean; children: MenuItem[] }
export interface Crumb { label: string; url?: string | null }
export interface Seo { title: string; description: string; canonical: string; breadcrumbs: Crumb[]; noindex: boolean }
export interface Talk { image?: MediaImg | null; id: number; title: string; speaker: string; affiliation: string | null; date: string | null; time: string | null; venue: string | null; category: string; discipline: string | null; abstract: string | null }
export interface Meeting { image?: MediaImg | null; id: number; name: string; kind: string; scope: string | null; start: string | null; end: string | null; url: string | null; description: string | null }
export interface News { image?: MediaImg | null; title: string; date: string | null; kind: string; body: string | null; url: string; external: boolean; isNew: boolean }
export interface Section { id: string; type: string; visible: boolean; data: Record<string, any>; items?: any[] | null }
export interface Paginated<T> { data: T[]; links: { url: string | null; label: string; active: boolean }[]; current_page: number; last_page: number; total: number }
export interface SharedProps {
    site: { name: string; locale: 'en' | 'hi'; contact: { address: string; phone: string }; emblem: Emblem | null };
    menus: Record<'primary' | 'footer' | 'quick', MenuItem[]> | null;
    flash: { success?: string; error?: string; status?: string };
    compliance?: ComplianceFooter | null;
    admin: null | { prefix: string; user: { name: string; email: string; roles: string[] }; nav: { label: string; url: string }[] };
    errors: Record<string, string>;
    [key: string]: unknown;
}

export interface Emblem { url: string; alt: string; width: number; height: number }

/** A library image as rendered on the public site (responsive sources resolved server-side). */
export interface MediaImg {
    id: number | null; src: string | null; srcset: string | null; webp: string | null; avif: string | null;
    width: number | null; height: number | null; alt: string; caption: string | null; credit: string | null; focal: string; color: string | null;
}

/** A library image as seen in the admin portal. */
export interface MediaItem {
    id: number; uuid: string; title: string | null; alt: string | null; is_decorative: boolean; caption: string | null; credit: string | null;
    source: string | null; description: string | null; thumb: string | null; preview: string | null; width: number; height: number; size: number; mime: string;
    category: string | null; category_id: number | null; tags: string[]; is_private: boolean; needs_alt: boolean; focal_x: number; focal_y: number;
    usages: number | null; uploaded_at: string | null; uploader: string | null; embed: string; duplicate?: boolean;
}
export interface MediaCategory { id: number; name: string; system: boolean; count: number }

/** A published compliance-register entry as shown on the public website. */
export interface ComplianceEntry {
    key: string; name: string; short_name: string; issuing_authority: string | null; version: string | null; category: string; description: string | null;
    compliance_status: string; certification_status: string; effective_on: string | null; certified_on: string | null; expires_on: string | null;
    certificate_reference: string | null; certifying_body: string | null; certificate_url: string | null; verification_url: string | null; details_url: string | null;
    last_verified_on: string | null; expired: boolean; badge: MediaImg | null;
}
export type ComplianceFooter = Partial<Record<'compliant' | 'certified' | 'assessed' | 'in_progress', ComplianceEntry[]>>;
