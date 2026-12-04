<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Pencil } from '@lucide/vue';
import { ref } from 'vue';
import PlanItemFields from '@/components/purchase-plans/PlanItemFields.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { update } from '@/routes/purchase-plans/items';
import type { Product, PurchasePlanItem } from '@/types';

const props = defineProps<{
    purchasePlanId: number;
    item: PurchasePlanItem;
    products: Product[];
}>();

const open = ref(false);

const form = useForm({
    product_id: props.item.product_id as number | null,
    unit_price: props.item.unit_price,
    quantity: String(props.item.quantity),
});

const submit = (): void => {
    form.submit(
        update({ purchase_plan: props.purchasePlanId, item: props.item.id }),
        {
            preserveScroll: true,
            onSuccess: () => (open.value = false),
        },
    );
};

// Al reabrir, descarta cambios no guardados.
const onOpenChange = (value: boolean): void => {
    if (value) {
        form.reset();
        form.clearErrors();
    }
};
</script>

<template>
    <Dialog v-model:open="open" @update:open="onOpenChange">
        <DialogTrigger as-child>
            <Button
                variant="ghost"
                size="icon-sm"
                :aria-label="`Editar ${item.product?.name ?? 'producto'}`"
            >
                <Pencil aria-hidden="true" />
            </Button>
        </DialogTrigger>
        <DialogContent class="overscroll-contain sm:max-w-2xl">
            <form class="space-y-6" @submit.prevent="submit">
                <DialogHeader>
                    <DialogTitle>Editar producto del plan</DialogTitle>
                    <DialogDescription
                        >Actualiza el precio unitario o la
                        cantidad.</DialogDescription
                    >
                </DialogHeader>
                <PlanItemFields
                    v-model:product-id="form.product_id"
                    v-model:unit-price="form.unit_price"
                    v-model:quantity="form.quantity"
                    :id-prefix="`item-${item.id}`"
                    :products="products"
                    :used-product-ids="[]"
                    :errors="form.errors"
                    :locked-product-name="item.product?.name ?? 'Producto'"
                />
                <DialogFooter class="gap-2">
                    <DialogClose as-child>
                        <Button type="button" variant="secondary"
                            >Cancelar</Button
                        >
                    </DialogClose>
                    <SubmitButton :processing="form.processing"
                        >Guardar cambios</SubmitButton
                    >
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
