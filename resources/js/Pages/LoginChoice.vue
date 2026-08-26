<script setup lang="ts">
import CanvasDots from '@/Components/CanvasDots.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ChevronRight, ShieldCheck } from 'lucide-vue-next';

const loginOptions = [
    {
        label: 'Mahasiswa',
        description: 'Akses dashboard & proses magang',
        href: '/masuk/mahasiswa',
        icon: 'logo' as const,
    },
    {
        label: 'Admin Prodi / Kaprodi',
        description: 'Review proposal, rilis nilai, monitoring & analitik prodi',
        href: '/login',
        icon: 'shield' as const,
    },
];
</script>

<template>
    <Head title="Masuk | RAMA" />

    <main class="relative grid min-h-screen place-items-center overflow-hidden bg-[linear-gradient(135deg,#062b62,#046b79)] p-6">
        <div class="pointer-events-auto absolute inset-0 z-0">
            <CanvasDots />
            <div
                class="absolute left-1/2 top-1/2 z-0 h-[40rem] w-[40rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-cyan-400/20 blur-[100px] mix-blend-screen"
            />
        </div>

        <Link
            href="/"
            class="absolute left-6 top-6 z-10 inline-flex items-center gap-1.5 text-sm font-medium text-white/70 transition hover:text-white"
        >
            <ArrowLeft :size="15" /> Kembali
        </Link>

        <section class="relative z-10 w-full max-w-lg rounded-3xl bg-white p-8 shadow-2xl">
            <div class="mb-7 text-center">
                <img src="/asset/logo-gram.png" alt="RAMA Logo" class="mx-auto h-16 w-16 object-contain" />
                <h1 class="mt-3 text-3xl font-bold text-violet-900">Masuk ke RAMA</h1>
                <p class="text-slate-500">Pilih peran Anda untuk melanjutkan</p>
            </div>

            <div class="space-y-3">
                <Link
                    v-for="option in loginOptions"
                    :key="option.label"
                    :href="option.href"
                    class="flex items-center gap-4 rounded-2xl border p-4 transition hover:border-violet-400 hover:bg-violet-50"
                >
                    <img
                        v-if="option.icon === 'logo'"
                        src="/asset/logo-gram.png"
                        alt="Logo"
                        class="h-6 w-6 object-contain"
                    />
                    <ShieldCheck v-else class="text-violet-700" />
                    <span class="flex-1">
                        <b>{{ option.label }}</b>
                        <small class="block text-slate-500">{{ option.description }}</small>
                    </span>
                    <ChevronRight />
                </Link>
            </div>

            <Link href="/" class="mt-6 block text-center text-sm text-violet-700 hover:underline">
                Belum punya ID Magang? Lacak status pengajuan
            </Link>
        </section>
    </main>
</template>
