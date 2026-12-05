<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Download, ExternalLink } from '@lucide/vue';
import { computed } from 'vue';
import PageHeader from '@/components/PageHeader.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { useFormatters } from '@/composables/useFormatters';
import { index, preview } from '@/routes/reports';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Reportes', href: index() },
            { title: 'Vista previa', href: preview() },
        ],
    },
});

const props = defineProps<{
    summary: {
        date_from: string;
        date_to: string;
        units: { code: string | null; name: string }[];
        include_drafts: boolean;
        plans_count: number;
        grand_total: string;
    };
    parameters: Record<string, string | number | number[]>;
    pdfUrl: string;
    downloadUrl: string;
}>();

const { formatCurrency, formatDate, formatNumber } = useFormatters();

// Vuelve al formulario con los mismos filtros.
const backHref = computed(() =>
    index.url({ query: props.parameters as Record<string, string> }),
);

const unitsLabel = computed(() =>
    props.summary.units.map((unit) => unit.code ?? unit.name).join(', '),
);
</script>

<template>
    <Head title="Vista previa del reporte" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Vista previa del reporte"
            :description="`Del ${formatDate(summary.date_from)} al ${formatDate(summary.date_to)}.`"
        >
            <template #actions>
                <Button variant="outline" as-child>
                    <Link :href="backHref">
                        <ArrowLeft aria-hidden="true" />
                        Cambiar filtros
                    </Link>
                </Button>
                <!-- Descarga directa: no es una visita Inertia. -->
                <Button as-child>
                    <a :href="downloadUrl">
                        <Download aria-hidden="true" />
                        Descargar PDF
                    </a>
                </Button>
            </template>
        </PageHeader>

        <div class="grid gap-4 sm:grid-cols-3">
            <Card class="gap-2">
                <CardHeader>
                    <CardDescription>Costo total</CardDescription>
                    <CardTitle class="text-2xl tabular-nums">{{
                        formatCurrency(summary.grand_total)
                    }}</CardTitle>
                </CardHeader>
            </Card>
            <Card class="gap-2">
                <CardHeader>
                    <CardDescription>Planes incluidos</CardDescription>
                    <CardTitle class="text-2xl tabular-nums">{{
                        formatNumber(summary.plans_count)
                    }}</CardTitle>
                    <p class="text-sm text-muted-foreground">
                        {{
                            summary.include_drafts
                                ? 'Incluye borradores'
                                : 'Enviados y entregados'
                        }}
                    </p>
                </CardHeader>
            </Card>
            <Card class="gap-2">
                <CardHeader>
                    <CardDescription>Unidades</CardDescription>
                    <CardTitle class="text-base text-pretty" translate="no">{{
                        unitsLabel
                    }}</CardTitle>
                </CardHeader>
            </Card>
        </div>

        <Card class="gap-0 overflow-hidden py-0">
            <iframe
                :src="pdfUrl"
                title="Vista previa del reporte en PDF"
                class="h-[75vh] min-h-[480px] w-full border-0 bg-muted"
            />
        </Card>

        <!-- Algunos navegadores móviles no muestran PDF incrustados. -->
        <p class="text-sm text-muted-foreground sm:hidden">
            ¿No ves el PDF?
            <a
                :href="pdfUrl"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center gap-1 font-medium text-foreground underline underline-offset-4"
            >
                Ábrelo en otra pestaña
                <ExternalLink class="size-3.5" aria-hidden="true" />
            </a>
        </p>
    </div>
</template>
