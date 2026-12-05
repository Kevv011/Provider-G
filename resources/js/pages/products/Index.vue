<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ImageOff, Pencil, Plus } from '@lucide/vue';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import SearchFilter from '@/components/filters/SearchFilter.vue';
import SelectFilter from '@/components/filters/SelectFilter.vue';
import TableFilters from '@/components/filters/TableFilters.vue';
import PageHeader from '@/components/PageHeader.vue';
import Pagination from '@/components/Pagination.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import {
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useFormatters } from '@/composables/useFormatters';
import { useHasPermission } from '@/composables/useHasPermission';
import { useTableFilters } from '@/composables/useTableFilters';
import { Permission } from '@/lib/permissions';
import { create, destroy, edit, index } from '@/routes/products';
import type { Option, Paginated, Product } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Productos', href: index() }],
    },
});

const props = defineProps<{
    products: Paginated<Product>;
    filters: {
        search: string;
        unit_of_measure: string | null;
        status: string | null;
    };
    unitsOfMeasure: Option[];
    statuses: Option[];
}>();

const { formatCurrency } = useFormatters();
const { hasPermission } = useHasPermission();
const canManage = hasPermission(Permission.ManageProducts);

const { filters, hasActiveFilters, reset } = useTableFilters(
    index.url(),
    props.filters,
);
</script>

<template>
    <Head title="Productos" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Productos"
            description="Catálogo de productos habilitados para los planes de compra."
        >
            <template v-if="canManage" #actions>
                <Button as-child>
                    <Link :href="create()">
                        <Plus aria-hidden="true" />
                        Nuevo producto
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <TableFilters :active="hasActiveFilters" @reset="reset">
            <SearchFilter
                id="filter-search"
                v-model="filters.search"
                placeholder="Nombre del producto…"
            />
            <SelectFilter
                id="filter-unit"
                v-model="filters.unit_of_measure"
                label="Unidad de medida"
                all-label="Todas"
                :options="unitsOfMeasure"
            />
            <SelectFilter
                id="filter-status"
                v-model="filters.status"
                label="Estado"
                :options="statuses"
                trigger-class="sm:w-40"
            />
        </TableFilters>

        <Card class="gap-0 overflow-hidden py-0">
            <div class="overflow-x-auto">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="w-14 pl-4"
                                ><span class="sr-only">Imagen</span></TableHead
                            >
                            <TableHead>Producto</TableHead>
                            <TableHead class="hidden sm:table-cell"
                                >Unidad</TableHead
                            >
                            <TableHead class="hidden text-right md:table-cell"
                                >Precio de referencia</TableHead
                            >
                            <TableHead>Estado</TableHead>
                            <TableHead
                                v-if="canManage"
                                class="w-24 pr-4 text-right"
                            >
                                <span class="sr-only">Acciones</span>
                            </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow
                            v-for="product in products.data"
                            :key="product.id"
                        >
                            <TableCell class="pl-4">
                                <div
                                    class="flex size-10 items-center justify-center overflow-hidden rounded-md bg-muted"
                                >
                                    <img
                                        v-if="product.thumb_url"
                                        :src="product.thumb_url"
                                        alt=""
                                        width="40"
                                        height="40"
                                        class="size-full object-cover"
                                    />
                                    <ImageOff
                                        v-else
                                        class="size-4 text-muted-foreground"
                                        aria-hidden="true"
                                    />
                                </div>
                            </TableCell>
                            <TableCell
                                class="max-w-48 truncate font-medium sm:max-w-80"
                                :title="product.name"
                            >
                                {{ product.name }}
                                <!-- En móvil la unidad va bajo el nombre. -->
                                <span
                                    class="block text-xs font-normal text-muted-foreground sm:hidden"
                                    >{{ product.unit_of_measure.label }}</span
                                >
                            </TableCell>
                            <TableCell class="hidden sm:table-cell">{{
                                product.unit_of_measure.label
                            }}</TableCell>
                            <TableCell
                                class="hidden text-right tabular-nums md:table-cell"
                            >
                                {{
                                    product.reference_price
                                        ? formatCurrency(
                                              product.reference_price,
                                          )
                                        : '—'
                                }}
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        product.is_active
                                            ? 'secondary'
                                            : 'outline'
                                    "
                                >
                                    {{
                                        product.is_active
                                            ? 'Habilitado'
                                            : 'Deshabilitado'
                                    }}
                                </Badge>
                            </TableCell>
                            <TableCell v-if="canManage" class="pr-4">
                                <div class="flex justify-end gap-1">
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        as-child
                                    >
                                        <Link
                                            :href="edit(product.id)"
                                            :aria-label="`Editar ${product.name}`"
                                        >
                                            <Pencil aria-hidden="true" />
                                        </Link>
                                    </Button>
                                    <ConfirmDelete
                                        :action="destroy(product.id)"
                                        :title="`¿Eliminar ${product.name}?`"
                                        description="El producto dejará de estar disponible en el catálogo. Los planes que ya lo incluyen lo conservan."
                                        confirm-label="Eliminar producto"
                                        :trigger-label="`Eliminar ${product.name}`"
                                    />
                                </div>
                            </TableCell>
                        </TableRow>
                        <TableEmpty
                            v-if="products.data.length === 0"
                            :colspan="canManage ? 6 : 5"
                        >
                            <span class="text-muted-foreground">
                                {{
                                    hasActiveFilters
                                        ? 'Ningún producto coincide con los filtros.'
                                        : 'Aún no hay productos en el catálogo.'
                                }}
                            </span>
                        </TableEmpty>
                    </TableBody>
                </Table>
            </div>
        </Card>

        <Pagination :meta="products.meta" />
    </div>
</template>
