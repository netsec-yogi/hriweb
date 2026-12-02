import { inject, provide, reactive } from 'vue';
import { api } from '@/admin-api';
import type { MediaItem } from '@/types';

/** Shared cache of library summaries for the current editor, so image fields show thumbnails instantly. */
const KEY = Symbol('mediaMap');
export type MediaMap = Record<number, MediaItem>;

export function provideMediaMap(initial: MediaMap = {}): MediaMap {
    const map = reactive<MediaMap>({ ...initial });
    provide(KEY, map);
    return map;
}

export function useMediaMap(prefix: string) {
    const map = inject<MediaMap>(KEY, reactive<MediaMap>({}));
    const pending = new Set<number>();
    async function ensure(ids: number[]) {
        const missing = ids.filter((i) => i && !map[i] && !pending.has(i));
        if (!missing.length) return;
        missing.forEach((i) => pending.add(i));
        const r = await api<Record<number, MediaItem>>(`${prefix}/media/lookup?ids=${missing.join(',')}`).catch(() => ({}) as Record<number, MediaItem>);
        Object.assign(map, r);
    }
    const put = (items: MediaItem[]) => items.forEach((m) => (map[m.id] = m));
    return { map, ensure, put };
}
