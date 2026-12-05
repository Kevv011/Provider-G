<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/components/PageHeader.vue';
import PermissionForm from '@/components/permissions/PermissionForm.vue';
import { create, index } from '@/routes/permissions';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Permisos', href: index() },
            { title: 'Nuevo permiso', href: create() },
        ],
    },
});
</script>

<template>
    <Head title="Nuevo permiso" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Nuevo permiso"
            description="Un permiso nuevo no tiene efecto hasta que el código lo verifique; asígnalo a roles para preparar accesos."
        />
        <PermissionForm />
    </div>
</template>
