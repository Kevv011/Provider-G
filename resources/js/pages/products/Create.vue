<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/components/PageHeader.vue';
import ProductForm from '@/components/products/ProductForm.vue';
import { create, index } from '@/routes/products';
import type { Option } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Productos', href: index() },
            { title: 'Nuevo producto', href: create() },
        ],
    },
});

defineProps<{
    unitsOfMeasure: Option[];
    imageAccept: string;
}>();
</script>

<template>
    <Head title="Nuevo producto" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Nuevo producto"
            description="Agrega un producto al catálogo habilitado para los planes de compra."
        />
        <ProductForm
            :units-of-measure="unitsOfMeasure"
            :image-accept="imageAccept"
        />
    </div>
</template>
