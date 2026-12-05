<script setup lang="ts">
import { Head, setLayoutProps } from '@inertiajs/vue3';
import PageHeader from '@/components/PageHeader.vue';
import RoleForm from '@/components/roles/RoleForm.vue';
import { edit, index } from '@/routes/roles';
import type { Role } from '@/types';

const props = defineProps<{
    role: Role;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Roles', href: index() },
        { title: 'Editar rol', href: edit(props.role.id) },
    ],
});
</script>

<template>
    <Head title="Editar rol" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader :title="role.label" description="Datos del rol." />
        <RoleForm :role="role" />
    </div>
</template>
