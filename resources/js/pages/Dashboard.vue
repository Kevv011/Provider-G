<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ClipboardList, Package } from '@lucide/vue';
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
import { useHasPermission } from '@/composables/useHasPermission';
import { Permission } from '@/lib/permissions';
import { dashboard } from '@/routes';
import { index as productsIndex } from '@/routes/products';
import { index as purchasePlansIndex } from '@/routes/purchase-plans';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Inicio', href: dashboard() }],
    },
});

const props = defineProps<{
    fiscalYear: number;
    stats: {
        plans: number;
        submitted_plans: number;
        total_amount: string;
        active_products: number;
    } | null;
}>();

const page = usePage();
const { formatCurrency, formatNumber } = useFormatters();
const { hasAnyPermission, hasPermission } = useHasPermission();

const unitName = computed(() => page.props.auth.organizationalUnit?.name);

const cards = computed(() =>
    props.stats
        ? [
              {
                  label: `Costo total ${props.fiscalYear}`,
                  value: formatCurrency(props.stats.total_amount),
              },
              {
                  label: `Planes ${props.fiscalYear}`,
                  value: formatNumber(props.stats.plans),
              },
              {
                  label: 'Planes enviados',
                  value: formatNumber(props.stats.submitted_plans),
              },
              {
                  label: 'Productos habilitados',
                  value: formatNumber(props.stats.active_products),
              },
          ]
        : [],
);
</script>

<template>
    <Head title="Inicio" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="`Hola, ${page.props.auth.user.name}`"
            :description="
                unitName
                    ? `${unitName} · Ejercicio fiscal ${fiscalYear}`
                    : `Resumen del ejercicio fiscal ${fiscalYear}`
            "
        />

        <div
            v-if="cards.length"
            class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
        >
            <Card v-for="card in cards" :key="card.label" class="gap-2">
                <CardHeader>
                    <CardDescription>{{ card.label }}</CardDescription>
                    <CardTitle class="text-2xl tabular-nums">{{
                        card.value
                    }}</CardTitle>
                </CardHeader>
            </Card>
        </div>

        <p v-else class="text-sm text-muted-foreground">
            Tu usuario aún no tiene módulos asignados. Pide a un administrador
            que te otorgue permisos.
        </p>

        <div class="flex flex-wrap gap-3">
            <Button
                v-if="
                    hasAnyPermission([
                        Permission.ViewAllPurchasePlans,
                        Permission.ManageOwnPurchasePlans,
                    ])
                "
                as-child
            >
                <Link :href="purchasePlansIndex()">
                    <ClipboardList aria-hidden="true" />
                    Ver planes de compra
                </Link>
            </Button>
            <Button
                v-if="hasPermission(Permission.ViewProducts)"
                variant="outline"
                as-child
            >
                <Link :href="productsIndex()">
                    <Package aria-hidden="true" />
                    Ver catálogo de productos
                </Link>
            </Button>
        </div>
    </div>
</template>
