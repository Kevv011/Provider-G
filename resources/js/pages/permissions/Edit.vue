<script setup lang="ts">
import { Head, setLayoutProps } from '@inertiajs/vue3';
import PageHeader from '@/components/PageHeader.vue';
import PermissionForm from '@/components/permissions/PermissionForm.vue';
import { edit, index } from '@/routes/permissions';
import type { PermissionItem } from '@/types';

const props = defineProps<{
    permission: PermissionItem;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Permisos', href: index() },
        { title: 'Editar permiso', href: edit(props.permission.id) },
    ],
});
</script>

<template>
    <Head title="Editar permiso" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="permission.name"
            description="Cambia el nombre del permiso. Los roles que lo tienen lo conservan."
        />
        <PermissionForm :permission="permission" />
    </div>
</template>
