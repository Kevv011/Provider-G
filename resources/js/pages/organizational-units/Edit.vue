<script setup lang="ts">
import { Head, setLayoutProps } from '@inertiajs/vue3';
import OrganizationalUnitForm from '@/components/organizational-units/OrganizationalUnitForm.vue';
import PageHeader from '@/components/PageHeader.vue';
import { edit, index } from '@/routes/organizational-units';
import type { OrganizationalUnit } from '@/types';

const props = defineProps<{
    organizationalUnit: OrganizationalUnit;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Unidades organizativas', href: index() },
        { title: 'Editar unidad', href: edit(props.organizationalUnit.id) },
    ],
});
</script>

<template>
    <Head title="Editar unidad organizativa" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="organizationalUnit.name"
            description="Actualiza los datos de la unidad organizativa."
        />
        <OrganizationalUnitForm :organizational-unit="organizationalUnit" />
    </div>
</template>
