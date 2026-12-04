<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import OrganizationalUnitForm from '@/components/organizational-units/OrganizationalUnitForm.vue';
import PageHeader from '@/components/PageHeader.vue';
import { create, index } from '@/routes/organizational-units';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Unidades organizativas', href: index() },
            { title: 'Nueva unidad', href: create() },
        ],
    },
});
</script>

<template>
    <Head title="Nueva unidad organizativa" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Nueva unidad organizativa"
            description="Registra una unidad que reportará necesidades de compra."
        />
        <OrganizationalUnitForm />
    </div>
</template>
