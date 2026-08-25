<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { FileCheck, GraduationCap, LayoutDashboard } from 'lucide-vue-next';
import SidebarShell from '@/Components/layout/SidebarShell.vue';

const navItems = [
    { href: '/admin', label: 'Monitoring Proses', icon: LayoutDashboard, exact: true },
    { href: '/admin/proposals', label: 'Verifikasi Proposal', icon: FileCheck },
    { href: '/admin/nilai', label: 'Rilis Nilai Akhir', icon: GraduationCap },
];

function logout(): void {
    router.post('/logout');
}
</script>

<template>
    <SidebarShell
        brand-subtitle="Admin Prodi"
        brand-href="/admin"
        :nav-items="navItems"
        :show-logos="true"
        wide
        aria-label="Navigasi Admin Prodi"
        @logout="logout"
    >
        <slot />
    </SidebarShell>
</template>
