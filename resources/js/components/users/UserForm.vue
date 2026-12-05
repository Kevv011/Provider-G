<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { index, store, update } from '@/routes/users';
import type { Option, OrganizationalUnit, UserAccount } from '@/types';

const props = defineProps<{
    user?: UserAccount;
    roles: Option[];
    organizationalUnits: OrganizationalUnit[];
    requesterRole: string;
}>();

// reka-ui no admite value vacío: «sin unidad» usa un centinela.
const NO_UNIT = 'none';

const form = useForm({
    name: props.user?.name ?? '',
    email: props.user?.email ?? '',
    password: '',
    password_confirmation: '',
    role: props.user?.roles?.[0]?.value ?? '',
    organizational_unit_id: props.user?.organizational_unit_id ?? null,
});

const unitValue = computed({
    get: () =>
        form.organizational_unit_id === null
            ? NO_UNIT
            : String(form.organizational_unit_id),
    set: (value: unknown) => {
        form.organizational_unit_id = value === NO_UNIT ? null : Number(value);
    },
});

const requiresUnit = computed(() => form.role === props.requesterRole);

const submit = (): void => {
    const options = {
        onFinish: () => form.reset('password', 'password_confirmation'),
    };

    if (props.user) {
        form.submit(update(props.user.id), options);

        return;
    }

    form.submit(store(), options);
};
</script>

<template>
    <form class="max-w-2xl space-y-6" @submit.prevent="submit">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label for="name">Nombre</Label>
                <Input
                    id="name"
                    v-model="form.name"
                    required
                    autocomplete="off"
                    placeholder="Ej.: María López…"
                    :aria-invalid="!!form.errors.name"
                />
                <InputError :message="form.errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Correo electrónico</Label>
                <Input
                    id="email"
                    v-model="form.email"
                    type="email"
                    required
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="Ej.: maria@provider.com…"
                    :aria-invalid="!!form.errors.email"
                />
                <InputError :message="form.errors.email" />
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label for="role">Rol</Label>
                <Select v-model="form.role">
                    <SelectTrigger
                        id="role"
                        class="w-full"
                        :aria-invalid="!!form.errors.role"
                    >
                        <SelectValue placeholder="Selecciona un rol…" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem
                            v-for="role in roles"
                            :key="role.value"
                            :value="role.value"
                        >
                            {{ role.label }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <InputError :message="form.errors.role" />
            </div>

            <div class="grid gap-2">
                <Label for="organizational_unit_id">
                    Unidad organizativa
                    <span
                        v-if="!requiresUnit"
                        class="font-normal text-muted-foreground"
                        >(opcional)</span
                    >
                </Label>
                <Select v-model="unitValue">
                    <SelectTrigger
                        id="organizational_unit_id"
                        class="w-full min-w-0"
                        :aria-invalid="!!form.errors.organizational_unit_id"
                    >
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem :value="NO_UNIT">Sin unidad</SelectItem>
                        <SelectItem
                            v-for="unit in organizationalUnits"
                            :key="unit.id"
                            :value="String(unit.id)"
                        >
                            {{ unit.name }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <InputError :message="form.errors.organizational_unit_id" />
            </div>
        </div>

        <fieldset class="grid gap-4 sm:grid-cols-2">
            <legend class="mb-4 text-sm text-muted-foreground sm:col-span-2">
                {{
                    user
                        ? 'Deja la contraseña vacía para conservar la actual.'
                        : 'El usuario podrá cambiarla desde su perfil.'
                }}
            </legend>
            <div class="grid gap-2">
                <Label for="password">Contraseña</Label>
                <PasswordInput
                    id="password"
                    v-model="form.password"
                    :required="!user"
                    autocomplete="new-password"
                    :aria-invalid="!!form.errors.password"
                />
                <InputError :message="form.errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Confirmar contraseña</Label>
                <PasswordInput
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    :required="!user"
                    autocomplete="new-password"
                />
            </div>
        </fieldset>

        <div class="flex items-center gap-3">
            <SubmitButton :processing="form.processing">
                {{ user ? 'Guardar cambios' : 'Crear usuario' }}
            </SubmitButton>
            <Button variant="ghost" as-child>
                <Link :href="index()">Cancelar</Link>
            </Button>
        </div>
    </form>
</template>
