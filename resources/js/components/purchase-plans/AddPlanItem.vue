<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import PlanItemFields from '@/components/purchase-plans/PlanItemFields.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { store } from '@/routes/purchase-plans/items';
import type { Product } from '@/types';

const props = defineProps<{
    purchasePlanId: number;
    products: Product[];
    usedProductIds: number[];
}>();

const form = useForm({
    product_id: null as number | null,
    unit_price: '',
    quantity: '',
});

const submit = (): void => {
    form.post(store.url(props.purchasePlanId), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <form class="space-y-4" @submit.prevent="submit">
        <PlanItemFields
            v-model:product-id="form.product_id"
            v-model:unit-price="form.unit_price"
            v-model:quantity="form.quantity"
            id-prefix="new-item"
            :products="products"
            :used-product-ids="usedProductIds"
            :errors="form.errors"
        />
        <SubmitButton :processing="form.processing">
            <Plus aria-hidden="true" />
            Agregar producto
        </SubmitButton>
    </form>
</template>
