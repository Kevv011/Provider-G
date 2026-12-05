<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { FileText } from '@lucide/vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import { Button } from '@/components/ui/button';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { useHasPermission } from '@/composables/useHasPermission';
import { Permission } from '@/lib/permissions';
import { index as reportsIndex } from '@/routes/reports';
import type { BreadcrumbItem } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const { hasPermission } = useHasPermission();
const canViewReports = hasPermission(Permission.ViewReports);
</script>

<template>
    <header
        class="flex h-16 shrink-0 items-center gap-2 border-b border-sidebar-border/70 px-6 transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-12 md:px-4"
    >
        <div class="flex min-w-0 items-center gap-2">
            <SidebarTrigger class="-ml-1" />
            <template v-if="breadcrumbs && breadcrumbs.length > 0">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </template>
        </div>

        <!-- Acceso rápido a reportes; en móvil solo el ícono. -->
        <Button
            v-if="canViewReports"
            variant="outline"
            size="sm"
            class="ml-auto shrink-0"
            as-child
        >
            <Link :href="reportsIndex()" aria-label="Reportes">
                <FileText aria-hidden="true" />
                <span class="hidden sm:inline">Reportes</span>
            </Link>
        </Button>
    </header>
</template>
