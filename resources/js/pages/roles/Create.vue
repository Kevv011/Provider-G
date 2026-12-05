<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/components/PageHeader.vue';
import RoleForm from '@/components/roles/RoleForm.vue';
import { create, index } from '@/routes/roles';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Roles', href: index() },
            { title: 'Nuevo rol', href: create() },
        ],
    },
});
</script>

<template>
    <Head title="Nuevo rol" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Nuevo rol"
            description="Después de crearlo podrás asignarle permisos."
        />
        <RoleForm />
    </div>
</template>
