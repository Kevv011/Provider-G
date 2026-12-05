<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/components/PageHeader.vue';
import UserForm from '@/components/users/UserForm.vue';
import { create, index } from '@/routes/users';
import type { Option, OrganizationalUnit } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Usuarios', href: index() },
            { title: 'Nuevo usuario', href: create() },
        ],
    },
});

defineProps<{
    roles: Option[];
    organizationalUnits: OrganizationalUnit[];
    requesterRole: string;
}>();
</script>

<template>
    <Head title="Nuevo usuario" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Nuevo usuario"
            description="El usuario queda verificado y accede con el rol que le asignes."
        />
        <UserForm
            :roles="roles"
            :organizational-units="organizationalUnits"
            :requester-role="requesterRole"
        />
    </div>
</template>
