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
    // Solo los disponibles: el backend excluye los ya usados en la unidad y año.
    products: Product[];
    errors: Partial<Record<'product_id' | 'unit_price' | 'quantity', string>>;
    // Si se indica, el producto es fijo (edición) y se muestra como texto.
    lockedProduct?: Product;
}>();

const productId = defineModel<number | null>('productId', { required: true });
const unitPrice = defineModel<string>('unitPrice', { required: true });
const quantity = defineModel<string>('quantity', { required: true });

const { formatCurrency, toNumber } = useFormatters();

const selectedProduct = computed(
    () =>
        props.lockedProduct ??
        props.products.find((product) => product.id === productId.value),
);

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
        <div class="grid min-w-0 gap-2">
            <template v-if="lockedProduct">
                <span class="text-sm font-medium">Producto</span>
                <p
                    class="truncate rounded-md bg-muted px-3 py-2 text-sm"
                    :title="lockedProduct.name"
                >
                    {{ lockedProduct.name }}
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
                        <SelectValue placeholder="Selecciona un producto…" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem
                            v-for="product in products"
                            :key="product.id"
                            :value="product.id"
                        >
                            {{ product.name }}
                            <span class="text-xs text-muted-foreground"
                                >· {{ product.unit_of_measure.label }}</span
                            >
                        </SelectItem>
                    </SelectContent>
                </Select>
            </template>
            <InputError :message="errors.product_id" />
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="grid gap-2">
                <span class="text-sm font-medium" :id="`${idPrefix}-unit`"
                    >Unidad de medida</span
                >
                <p
                    class="rounded-md bg-muted px-3 py-2 text-sm"
                    :aria-labelledby="`${idPrefix}-unit`"
                    aria-live="polite"
                >
                    {{ selectedProduct?.unit_of_measure.label ?? '—' }}
                </p>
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
            <template v-if="selectedProduct && toNumber(quantity) > 0">
                ({{ quantity }}
                {{ selectedProduct.unit_of_measure.label.toLowerCase() }})
            </template>
        </p>
    </div>
</template>
