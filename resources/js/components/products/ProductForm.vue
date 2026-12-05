<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ImageOff } from '@lucide/vue';
import { computed, onBeforeUnmount, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { index, store, update } from '@/routes/products';
import type { Option, Product } from '@/types';

const props = defineProps<{
    product?: Product;
    unitsOfMeasure: Option[];
    // MIME que el servidor puede procesar, ej.: "image/png,image/gif".
    imageAccept: string;
}>();

const form = useForm({
    name: props.product?.name ?? '',
    unit_of_measure: props.product?.unit_of_measure.value ?? '',
    reference_price: props.product?.reference_price ?? '',
    is_active: props.product?.is_active ?? true,
    image: null as File | null,
    remove_image: false,
});

const previewUrl = ref<string | null>(props.product?.image_url ?? null);

const acceptedTypes = computed(() =>
    props.imageAccept ? props.imageAccept.split(',') : [],
);

// Ej.: "PNG o GIF".
const acceptedLabel = computed(() =>
    new Intl.ListFormat('es', { type: 'disjunction' }).format(
        acceptedTypes.value.map((type) =>
            type.replace('image/', '').toUpperCase(),
        ),
    ),
);

const onImageChange = (event: Event): void => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;

    // El selector permite «Todos los archivos»: se descarta lo no compatible.
    if (file && !acceptedTypes.value.includes(file.type)) {
        input.value = '';
        form.setError(
            'image',
            `Formato no compatible. Usa ${acceptedLabel.value}.`,
        );

        return;
    }

    form.clearErrors('image');

    if (previewUrl.value?.startsWith('blob:')) {
        URL.revokeObjectURL(previewUrl.value);
    }

    form.image = file;
    form.remove_image = false;
    previewUrl.value = file
        ? URL.createObjectURL(file)
        : (props.product?.image_url ?? null);
};

const removeImage = (): void => {
    form.image = null;
    form.remove_image = true;
    previewUrl.value = null;
};

onBeforeUnmount(() => {
    if (previewUrl.value?.startsWith('blob:')) {
        URL.revokeObjectURL(previewUrl.value);
    }
});

const submitLabel = computed(() =>
    props.product ? 'Guardar cambios' : 'Crear producto',
);

const submit = (): void => {
    if (props.product) {
        // Los archivos requieren POST con _method (multipart no admite PUT).
        form.transform((data) => ({ ...data, _method: 'put' })).post(
            update.url(props.product.id),
            {
                forceFormData: true,
            },
        );

        return;
    }

    form.post(store.url(), { forceFormData: true });
};
</script>

<template>
    <form class="max-w-2xl space-y-6" @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="name">Nombre</Label>
            <Input
                id="name"
                v-model="form.name"
                required
                autocomplete="off"
                placeholder="Ej.: PAPEL BOND T/CARTA B-20 RESMA…"
                :aria-invalid="!!form.errors.name"
            />
            <InputError :message="form.errors.name" />
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label for="unit_of_measure">Unidad de medida</Label>
                <Select v-model="form.unit_of_measure">
                    <SelectTrigger
                        id="unit_of_measure"
                        class="w-full"
                        :aria-invalid="!!form.errors.unit_of_measure"
                    >
                        <SelectValue placeholder="Selecciona una unidad…" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem
                            v-for="unit in unitsOfMeasure"
                            :key="unit.value"
                            :value="unit.value"
                        >
                            {{ unit.label }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <InputError :message="form.errors.unit_of_measure" />
            </div>

            <div class="grid gap-2">
                <Label for="reference_price">Precio de referencia (USD)</Label>
                <Input
                    id="reference_price"
                    v-model="form.reference_price"
                    inputmode="decimal"
                    autocomplete="off"
                    placeholder="Ej.: 4.50…"
                    class="text-right tabular-nums"
                    :aria-invalid="!!form.errors.reference_price"
                />
                <InputError :message="form.errors.reference_price" />
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="image">Imagen</Label>
            <div class="flex items-center gap-4">
                <div
                    class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-muted shadow-border-sm"
                >
                    <img
                        v-if="previewUrl"
                        :src="previewUrl"
                        alt="Vista previa del producto"
                        width="80"
                        height="80"
                        class="size-full object-cover"
                    />
                    <ImageOff
                        v-else
                        class="size-6 text-muted-foreground"
                        aria-hidden="true"
                    />
                </div>
                <div v-if="acceptedTypes.length > 0" class="grid min-w-0 gap-2">
                    <Input
                        id="image"
                        type="file"
                        :accept="imageAccept"
                        @change="onImageChange"
                    />
                    <p class="text-sm text-muted-foreground">
                        {{ acceptedLabel }}, máximo 2&nbsp;MB.
                    </p>
                    <Button
                        v-if="previewUrl"
                        type="button"
                        variant="link"
                        class="h-auto justify-start p-0 text-destructive"
                        @click="removeImage"
                    >
                        Quitar imagen
                    </Button>
                </div>
                <p v-else class="text-sm text-muted-foreground">
                    El servidor no puede procesar imágenes en este momento.
                </p>
            </div>
            <InputError :message="form.errors.image" />
        </div>

        <div class="flex items-center gap-3">
            <Checkbox id="is_active" v-model="form.is_active" />
            <Label for="is_active" class="font-normal">
                Producto habilitado para los planes de compra
            </Label>
        </div>

        <div class="flex items-center gap-3">
            <SubmitButton :processing="form.processing">{{
                submitLabel
            }}</SubmitButton>
            <Button variant="ghost" as-child>
                <Link :href="index()">Cancelar</Link>
            </Button>
        </div>
    </form>
</template>
