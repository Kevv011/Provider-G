<script setup lang="ts">
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { useFormatters } from '@/composables/useFormatters';
import type { Product } from '@/types';

// Campos compartidos por "agregar" y "editar" línea del plan.
const props = defineProps<{
    idPrefix: string;
    products: Product[];
    usedProductIds: number[];
    errors: Partial<Record<'product_id' | 'unit_price' | 'quantity', string>>;
    // Si se indica, el producto es fijo (edición) y se muestra como texto.
    lockedProductName?: string;
}>();

const productId = defineModel<number | null>('productId', { required: true });
const unitPrice = defineModel<string>('unitPrice', { required: true });
const quantity = defineModel<string>('quantity', { required: true });

const { formatCurrency, toNumber } = useFormatters();

const subtotal = computed(
    () => toNumber(unitPrice.value) * toNumber(quantity.value),
);

// Sugiere el precio de referencia si el campo está vacío.
const onProductChange = (value: unknown): void => {
    const product = props.products.find((item) => item.id === value);

    if (product?.reference_price && unitPrice.value === '') {
        unitPrice.value = product.reference_price;
    }
};
</script>

<template>
    <div class="space-y-4">
        <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_10rem_8rem]">
            <div class="grid min-w-0 gap-2">
                <template v-if="lockedProductName">
                    <span class="text-sm font-medium">Producto</span>
                    <p
                        class="truncate rounded-md bg-muted px-3 py-2 text-sm"
                        :title="lockedProductName"
                    >
                        {{ lockedProductName }}
                    </p>
                </template>
                <template v-else>
                    <Label :for="`${idPrefix}-product`">Producto</Label>
                    <Select
                        v-model="productId"
                        @update:model-value="onProductChange"
                    >
                        <SelectTrigger
                            :id="`${idPrefix}-product`"
                            class="w-full min-w-0"
                            :aria-invalid="!!errors.product_id"
                        >
                            <SelectValue
                                placeholder="Selecciona un producto…"
                            />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="product in products"
                                :key="product.id"
                                :value="product.id"
                                :disabled="usedProductIds.includes(product.id)"
                            >
                                {{ product.name }}
                                <span
                                    v-if="usedProductIds.includes(product.id)"
                                    class="text-xs text-muted-foreground"
                                    >· Ya agregado</span
                                >
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </template>
                <InputError :message="errors.product_id" />
            </div>

            <div class="grid gap-2">
                <Label :for="`${idPrefix}-unit-price`">Precio unitario</Label>
                <Input
                    :id="`${idPrefix}-unit-price`"
                    v-model="unitPrice"
                    inputmode="decimal"
                    autocomplete="off"
                    placeholder="Ej.: 4.50…"
                    class="text-right tabular-nums"
                    :aria-invalid="!!errors.unit_price"
                />
                <InputError :message="errors.unit_price" />
            </div>

            <div class="grid gap-2">
                <Label :for="`${idPrefix}-quantity`">Cantidad</Label>
                <Input
                    :id="`${idPrefix}-quantity`"
                    v-model="quantity"
                    inputmode="numeric"
                    autocomplete="off"
                    placeholder="Ej.: 25…"
                    class="text-right tabular-nums"
                    :aria-invalid="!!errors.quantity"
                />
                <InputError :message="errors.quantity" />
            </div>
        </div>

        <p class="text-sm text-muted-foreground" aria-live="polite">
            Subtotal:
            <span class="font-medium text-foreground tabular-nums">{{
                formatCurrency(subtotal)
            }}</span>
        </p>
    </div>
</template>
