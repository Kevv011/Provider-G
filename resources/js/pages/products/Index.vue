<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core';
import { ImageOff, Pencil, Plus, Search } from '@lucide/vue';
import { ref, watch } from 'vue';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import PageHeader from '@/components/PageHeader.vue';
import Pagination from '@/components/Pagination.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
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
import { Permission } from '@/lib/permissions';
import { create, destroy, edit, index } from '@/routes/products';
import type { Paginated, Product } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Productos', href: index() }],
    },
});

const props = defineProps<{
    products: Paginated<Product>;
    filters: { search: string };
}>();

const { formatCurrency } = useFormatters();
const { hasPermission } = useHasPermission();
const canManage = hasPermission(Permission.ManageProducts);

// La búsqueda vive en la URL (frontend-design §7).
const search = ref(props.filters.search);

const applySearch = useDebounceFn((value: string) => {
    router.get(index.url(), value ? { search: value } : {}, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}, 300);

watch(search, (value) => applySearch(value.trim()));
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

        <div class="relative max-w-sm">
            <Search
                class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                aria-hidden="true"
            />
            <Input
                v-model="search"
                type="search"
                class="pl-9"
                placeholder="Buscar producto…"
                aria-label="Buscar producto"
            />
        </div>

        <Card class="gap-0 overflow-hidden py-0">
            <div class="overflow-x-auto">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="w-14 pl-4"
                                ><span class="sr-only">Imagen</span></TableHead
                            >
                            <TableHead>Producto</TableHead>
                            <TableHead>Unidad</TableHead>
                            <TableHead class="text-right"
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
                                class="max-w-80 truncate font-medium"
                                :title="product.name"
                            >
                                {{ product.name }}
                            </TableCell>
                            <TableCell>{{
                                product.unit_of_measure.label
                            }}</TableCell>
                            <TableCell class="text-right tabular-nums">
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
                                    filters.search
                                        ? 'Ningún producto coincide con la búsqueda.'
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
