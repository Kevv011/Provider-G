import { router } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core';
import { computed, reactive, watch } from 'vue';

export type FilterValue = string | number | null;

const isActive = (value: FilterValue): boolean =>
    value !== null && value !== '';

// Filtros de tabla sincronizados con la URL (frontend-design §7). Cambiar un filtro vuelve a la página 1.
export function useTableFilters<T extends Record<string, FilterValue>>(
    url: string,
    initial: T,
) {
    const filters = reactive({ ...initial }) as T;

    const apply = useDebounceFn(() => {
        router.get(
            url,
            Object.fromEntries(
                Object.entries(filters).filter(([, value]) => isActive(value)),
            ),
            { preserveState: true, preserveScroll: true, replace: true },
        );
    }, 300);

    watch(() => ({ ...filters }), apply);

    const hasActiveFilters = computed(() =>
        Object.values(filters).some(isActive),
    );

    const reset = (): void => {
        for (const key of Object.keys(filters) as (keyof T)[]) {
            filters[key] = (
                typeof filters[key] === 'string' ? '' : null
            ) as T[keyof T];
        }
    };

    return { filters, hasActiveFilters, reset };
}
