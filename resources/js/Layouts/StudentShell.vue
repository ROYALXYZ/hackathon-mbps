<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { BookOpen, ClipboardList, FileCheck, GitBranch, LayoutDashboard, UserRound } from 'lucide-vue-next';
import SidebarShell from '@/Components/layout/SidebarShell.vue';

const navItems = [
    { href: '/mahasiswa/dashboard', label: 'Dashboard', icon: LayoutDashboard, exact: true },
    { href: '/mahasiswa/onboarding', label: 'Onboarding', icon: ClipboardList },
    { href: '/mahasiswa/konversi', label: 'Usulan Konversi', icon: GitBranch },
    { href: '/mahasiswa/form/klaim-nilai', label: 'Klaim Konversi', icon: FileCheck },
    { href: '/mahasiswa/form/logbook', label: 'Logbook Harian', icon: BookOpen },
];

defineProps<{ studentName: string; nim: string }>();

function logout(): void {
    router.post('/mahasiswa/logout');
}
</script>

<template>
    <SidebarShell
        brand-subtitle="Amikom"
        brand-href="/mahasiswa/dashboard"
        :nav-items="navItems"
        aria-label="Navigasi Mahasiswa"
        @logout="logout"
    >
        <template #footer>
            <Link
                href="/mahasiswa/profil"
                class="flex items-center gap-2.5 rounded-lg px-3 py-2 hover:bg-[#702B8C]/60"
            >
                <span class="grid h-7 w-7 place-items-center rounded-full bg-[#D8B4FE]/25 text-[#D8B4FE]">
                    <UserRound :size="13" />
                </span>
                <span class="min-w-0 flex-1">
                    <b class="block truncate text-xs text-white">{{ studentName }}</b>
                    <small class="block truncate text-[10px] text-white/40">Profil & Pengaturan</small>
                </span>
            </Link>
        </template>

        <slot />
    </SidebarShell>
</template>
