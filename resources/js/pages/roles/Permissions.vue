<script setup lang="ts">
import { Head, Link, setLayoutProps, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import PageHeader from '@/components/PageHeader.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';
import { index } from '@/routes/roles';
import { edit, update } from '@/routes/roles/permissions';
import type { PermissionItem, Role } from '@/types';

const props = defineProps<{
    role: Role;
    permissions: PermissionItem[];
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Roles', href: index() },
        { title: 'Permisos', href: edit(props.role.id) },
    ],
});

const form = useForm({
    permissions: [...(props.role.permissions ?? [])],
});

// Agrupa por módulo (prefijo del nombre).
const modules = computed(() => {
    const groups = new Map<
        string,
        { label: string; permissions: PermissionItem[] }
    >();

    for (const permission of props.permissions) {
        const group = groups.get(permission.module) ?? {
            label: permission.module_label,
            permissions: [],
        };
        group.permissions.push(permission);
        groups.set(permission.module, group);
    }

    return [...groups.entries()].map(([key, group]) => ({ key, ...group }));
});

const isChecked = (name: string): boolean => form.permissions.includes(name);

const toggle = (name: string, checked: boolean | 'indeterminate'): void => {
    form.permissions =
        checked === true
            ? [...new Set([...form.permissions, name])]
            : form.permissions.filter((permission) => permission !== name);
};

const moduleState = (
    permissions: PermissionItem[],
): boolean | 'indeterminate' => {
    const selected = permissions.filter((permission) =>
        isChecked(permission.name),
    ).length;

    if (selected === 0) {
        return false;
    }

    return selected === permissions.length ? true : 'indeterminate';
};

const toggleModule = (
    permissions: PermissionItem[],
    checked: boolean | 'indeterminate',
): void => {
    for (const permission of permissions) {
        toggle(permission.name, checked === true);
    }
};

const submit = (): void => {
    form.submit(update(props.role.id));
};
</script>

<template>
    <Head :title="`Permisos de ${role.label}`" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="`Permisos de ${role.label}`"
            description="Los usuarios con este rol podrán hacer lo que marques aquí."
        >
            <template #actions>
                <Badge variant="secondary" class="tabular-nums"
                    >{{ form.permissions.length }} de
                    {{ permissions.length }} seleccionados</Badge
                >
            </template>
        </PageHeader>

        <form class="space-y-6" @submit.prevent="submit">
            <InputError :message="form.errors.permissions" />

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <Card v-for="module in modules" :key="module.key" class="gap-4">
                    <CardHeader>
                        <div class="flex items-center gap-3">
                            <Checkbox
                                :id="`module-${module.key}`"
                                :model-value="moduleState(module.permissions)"
                                @update:model-value="
                                    (checked) =>
                                        toggleModule(
                                            module.permissions,
                                            checked,
                                        )
                                "
                            />
                            <Label :for="`module-${module.key}`">
                                <CardTitle class="text-base">{{
                                    module.label
                                }}</CardTitle>
                            </Label>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <ul class="space-y-3">
                            <li
                                v-for="permission in module.permissions"
                                :key="permission.id"
                                class="flex items-start gap-3"
                            >
                                <Checkbox
                                    :id="`permission-${permission.id}`"
                                    class="mt-0.5"
                                    :model-value="isChecked(permission.name)"
                                    @update:model-value="
                                        (checked) =>
                                            toggle(permission.name, checked)
                                    "
                                />
                                <Label
                                    :for="`permission-${permission.id}`"
                                    class="grid gap-0.5 font-normal"
                                >
                                    <span>{{ permission.label }}</span>
                                    <span
                                        class="font-mono text-xs text-muted-foreground"
                                        translate="no"
                                        >{{ permission.name }}</span
                                    >
                                </Label>
                            </li>
                        </ul>
                    </CardContent>
                </Card>
            </div>

            <div class="flex items-center gap-3">
                <SubmitButton :processing="form.processing"
                    >Guardar permisos</SubmitButton
                >
                <Button variant="ghost" as-child>
                    <Link :href="index()">Cancelar</Link>
                </Button>
            </div>
        </form>
    </div>
</template>
