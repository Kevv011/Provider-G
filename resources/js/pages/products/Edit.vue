<script setup lang="ts">
import { Head, setLayoutProps } from '@inertiajs/vue3';
import PageHeader from '@/components/PageHeader.vue';
import ProductForm from '@/components/products/ProductForm.vue';
import { edit, index } from '@/routes/products';
import type { Option, Product } from '@/types';

const props = defineProps<{
    product: Product;
    unitsOfMeasure: Option[];
    imageAccept: string;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Productos', href: index() },
        { title: 'Editar producto', href: edit(props.product.id) },
    ],
});
</script>

<template>
    <Head title="Editar producto" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="product.name"
            description="Actualiza los datos del producto."
        />
        <ProductForm
            :product="product"
            :units-of-measure="unitsOfMeasure"
            :image-accept="imageAccept"
        />
    </div>
</template>
