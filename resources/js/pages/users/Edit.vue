<script setup lang="ts">
import { Head, setLayoutProps } from '@inertiajs/vue3';
import PageHeader from '@/components/PageHeader.vue';
import UserForm from '@/components/users/UserForm.vue';
import { edit, index } from '@/routes/users';
import type { Option, OrganizationalUnit, UserAccount } from '@/types';

const props = defineProps<{
    user: UserAccount;
    roles: Option[];
    organizationalUnits: OrganizationalUnit[];
    requesterRole: string;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Usuarios', href: index() },
        { title: 'Editar usuario', href: edit(props.user.id) },
    ],
});
</script>

<template>
    <Head title="Editar usuario" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="user.name"
            description="Actualiza los datos, el rol o la unidad del usuario."
        />
        <UserForm
            :user="user"
            :roles="roles"
            :organizational-units="organizationalUnits"
            :requester-role="requesterRole"
        />
    </div>
</template>
