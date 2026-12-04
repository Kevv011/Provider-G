<script setup lang="ts">
import { Head, setLayoutProps } from '@inertiajs/vue3';
import { computed } from 'vue';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import PageHeader from '@/components/PageHeader.vue';
import AddPlanItem from '@/components/purchase-plans/AddPlanItem.vue';
import EditPlanItem from '@/components/purchase-plans/EditPlanItem.vue';
import PlanStatusBadge from '@/components/purchase-plans/PlanStatusBadge.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableFooter,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useFormatters } from '@/composables/useFormatters';
import { destroy, index, show } from '@/routes/purchase-plans';
import { destroy as destroyItem } from '@/routes/purchase-plans/items';
import type { Product, PurchasePlan } from '@/types';

const props = defineProps<{
    purchasePlan: PurchasePlan;
    canUpdate: boolean;
    products: Product[];
}>();

const { formatCurrency, formatDateTime, formatNumber } = useFormatters();

const title = computed(
    () =>
        `Plan ${props.purchasePlan.fiscal_year} · ${props.purchasePlan.organizational_unit?.name ?? ''}`,
);

setLayoutProps({
    breadcrumbs: [
        { title: 'Planes de compra', href: index() },
        {
            title: `Plan ${props.purchasePlan.fiscal_year}`,
            href: show(props.purchasePlan.id),
        },
    ],
});

const items = computed(() => props.purchasePlan.items ?? []);
const usedProductIds = computed(() =>
    items.value.map((item) => item.product_id),
);
</script>

<template>
    <Head :title="title" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader :title="title">
            <template #actions>
                <PlanStatusBadge :status="purchasePlan.status" />
                <ConfirmDelete
                    v-if="canUpdate"
                    :action="destroy(purchasePlan.id)"
                    :title="`¿Eliminar el plan ${purchasePlan.fiscal_year}?`"
                    description="Se eliminarán el plan y todos sus productos. Esta acción no se puede deshacer."
                    confirm-label="Eliminar plan"
                    trigger-label="Eliminar plan"
                >
                    <template #trigger>
                        <Button variant="outline" class="text-destructive"
                            >Eliminar plan</Button
                        >
                    </template>
                </ConfirmDelete>
            </template>
        </PageHeader>

        <div class="grid gap-4 sm:grid-cols-3">
            <Card class="gap-2">
                <CardHeader>
                    <CardDescription>Costo total del plan</CardDescription>
                    <CardTitle class="text-2xl tabular-nums" aria-live="polite">
                        {{ formatCurrency(purchasePlan.total_amount) }}
                    </CardTitle>
                </CardHeader>
            </Card>
            <Card class="gap-2">
                <CardHeader>
                    <CardDescription>Productos</CardDescription>
                    <CardTitle class="text-2xl tabular-nums">{{
                        formatNumber(items.length)
                    }}</CardTitle>
                </CardHeader>
            </Card>
            <Card class="gap-2">
                <CardHeader>
                    <CardDescription>Creado por</CardDescription>
                    <CardTitle class="truncate text-base">{{
                        purchasePlan.creator?.name ?? '—'
                    }}</CardTitle>
                    <p class="text-sm text-muted-foreground">
                        {{ formatDateTime(purchasePlan.created_at) }}
                    </p>
                </CardHeader>
            </Card>
        </div>

        <Card v-if="canUpdate">
            <CardHeader>
                <CardTitle class="text-base">Agregar producto</CardTitle>
                <CardDescription
                    >Cada producto solo puede aparecer una vez en el
                    plan.</CardDescription
                >
            </CardHeader>
            <CardContent>
                <AddPlanItem
                    :purchase-plan-id="purchasePlan.id"
                    :products="products"
                    :used-product-ids="usedProductIds"
                />
            </CardContent>
        </Card>

        <Card class="gap-0 overflow-hidden py-0">
            <div class="overflow-x-auto">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="pl-4">Producto</TableHead>
                            <TableHead>Unidad</TableHead>
                            <TableHead class="text-right"
                                >Precio unitario</TableHead
                            >
                            <TableHead class="text-right">Cantidad</TableHead>
                            <TableHead class="text-right"
                                >Costo total</TableHead
                            >
                            <TableHead v-if="canUpdate" class="w-24 pr-4"
                                ><span class="sr-only"
                                    >Acciones</span
                                ></TableHead
                            >
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="item in items" :key="item.id">
                            <TableCell
                                class="max-w-80 truncate pl-4 font-medium"
                                :title="item.product?.name"
                            >
                                {{ item.product?.name }}
                            </TableCell>
                            <TableCell>{{
                                item.product?.unit_of_measure.label
                            }}</TableCell>
                            <TableCell class="text-right tabular-nums">{{
                                formatCurrency(item.unit_price)
                            }}</TableCell>
                            <TableCell class="text-right tabular-nums">{{
                                formatNumber(item.quantity)
                            }}</TableCell>
                            <TableCell
                                class="text-right font-medium tabular-nums"
                                >{{ formatCurrency(item.total) }}</TableCell
                            >
                            <TableCell v-if="canUpdate" class="pr-4">
                                <div class="flex justify-end gap-1">
                                    <EditPlanItem
                                        :purchase-plan-id="purchasePlan.id"
                                        :item="item"
                                        :products="products"
                                    />
                                    <ConfirmDelete
                                        :action="
                                            destroyItem({
                                                purchase_plan: purchasePlan.id,
                                                item: item.id,
                                            })
                                        "
                                        :title="`¿Quitar ${item.product?.name} del plan ${purchasePlan.fiscal_year}?`"
                                        description="La línea se eliminará del plan."
                                        confirm-label="Quitar producto"
                                        :trigger-label="`Quitar ${item.product?.name}`"
                                    />
                                </div>
                            </TableCell>
                        </TableRow>
                        <TableEmpty
                            v-if="items.length === 0"
                            :colspan="canUpdate ? 6 : 5"
                        >
                            <span class="text-muted-foreground">
                                Aún no hay productos en este plan.{{
                                    canUpdate
                                        ? ' Agrega el primero arriba.'
                                        : ''
                                }}
                            </span>
                        </TableEmpty>
                    </TableBody>
                    <TableFooter v-if="items.length > 0">
                        <TableRow>
                            <TableCell :colspan="4" class="pl-4 font-semibold"
                                >Total del plan</TableCell
                            >
                            <TableCell
                                class="text-right font-semibold tabular-nums"
                            >
                                {{ formatCurrency(purchasePlan.total_amount) }}
                            </TableCell>
                            <TableCell v-if="canUpdate" />
                        </TableRow>
                    </TableFooter>
                </Table>
            </div>
        </Card>
    </div>
</template>
