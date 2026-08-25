<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Building2, LayoutDashboard, Users } from 'lucide-vue-next';
import SidebarShell from '@/Components/layout/SidebarShell.vue';

const navItems = [
    { href: '/kaprodi', label: 'Ringkasan', icon: LayoutDashboard, exact: true },
    { href: '/kaprodi/mahasiswa', label: 'Mahasiswa', icon: Users },
    { href: '/kaprodi/mitra', label: 'Mitra Magang', icon: Building2 },
];

function logout(): void {
    router.post('/logout');
}
</script>

<template>
    <SidebarShell
        brand-subtitle="Kaprodi"
        brand-href="/kaprodi"
        :nav-items="navItems"
        :show-logos="true"
        wide
        aria-label="Navigasi Kaprodi"
        @logout="logout"
    >
        <slot />
    </SidebarShell>
</template>
