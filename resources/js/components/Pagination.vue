<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from '@lucide/vue';
import { computed } from 'vue';
import { useFormatters } from '@/composables/useFormatters';
import type { Paginated } from '@/types';

const props = defineProps<{
    meta: Paginated<unknown>['meta'];
}>();

const { formatNumber } = useFormatters();

// Laravel incluye «Anterior» y «Siguiente» como primer y último enlace.
const previous = computed(() => props.meta.links[0]);
const next = computed(() => props.meta.links[props.meta.links.length - 1]);
const pages = computed(() => props.meta.links.slice(1, -1));
</script>

<template>
    <nav
        v-if="meta.last_page > 1"
        class="flex flex-col items-center justify-between gap-3 sm:flex-row"
        aria-label="Paginación"
    >
        <p class="text-sm text-muted-foreground tabular-nums">
            {{ formatNumber(meta.from) }}–{{ formatNumber(meta.to) }} de
            {{ formatNumber(meta.total) }}
        </p>

        <ul class="flex flex-wrap items-center justify-center gap-1">
            <li>
                <Link
                    v-if="previous?.url"
                    :href="previous.url"
                    preserve-scroll
                    class="inline-flex size-9 items-center justify-center rounded-md transition-colors hover:bg-accent focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                    aria-label="Página anterior"
                >
                    <ChevronLeft class="size-4" aria-hidden="true" />
                </Link>
            </li>
            <li v-for="link in pages" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    :aria-current="link.active ? 'page' : undefined"
                    :class="[
                        'inline-flex size-9 items-center justify-center rounded-md text-sm tabular-nums transition-colors focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none',
                        link.active
                            ? 'bg-primary text-primary-foreground'
                            : 'hover:bg-accent',
                    ]"
                >
                    {{ link.label }}
                </Link>
                <span
                    v-else
                    class="inline-flex size-9 items-center justify-center text-sm text-muted-foreground"
                    >…</span
                >
            </li>
            <li>
                <Link
                    v-if="next?.url"
                    :href="next.url"
                    preserve-scroll
                    class="inline-flex size-9 items-center justify-center rounded-md transition-colors hover:bg-accent focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none"
                    aria-label="Página siguiente"
                >
                    <ChevronRight class="size-4" aria-hidden="true" />
                </Link>
            </li>
        </ul>
    </nav>
</template>
