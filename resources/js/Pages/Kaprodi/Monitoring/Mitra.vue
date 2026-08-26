<script setup lang="ts">
import KaprodiShell from '@/Layouts/KaprodiShell.vue';
import { Head } from '@inertiajs/vue3';
import { Building2 } from 'lucide-vue-next';

interface Partner {
    name: string;
    students: number;
    approved: number;
}

defineProps<{ partners: Partner[] }>();
</script>

<template>
    <KaprodiShell>
        <Head title="Mitra Magang | RAMA" />

        <main class="p-6 md:p-8">
            <div class="mx-auto max-w-6xl">
                <h1 class="text-2xl font-bold">Mitra Magang</h1>
                <p class="mt-1 text-sm text-slate-500">Sebaran mahasiswa pada instansi mitra.</p>

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <article
                        v-for="partner in partners"
                        :key="partner.name"
                        class="rounded-2xl border border-violet-100 bg-white p-5"
                    >
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-violet-50 text-[#702B8C]">
                            <Building2 :size="18" />
                        </span>
                        <h2 class="mt-4 font-semibold">{{ partner.name }}</h2>
                        <div class="mt-4 flex gap-8 text-sm">
                            <p>
                                <b class="block font-mono text-2xl">{{ partner.students }}</b>
                                <span class="text-slate-500">Mahasiswa</span>
                            </p>
                            <p>
                                <b class="block font-mono text-2xl">{{ partner.approved }}</b>
                                <span class="text-slate-500">FIK disetujui</span>
                            </p>
                        </div>
                    </article>

                    <p v-if="partners.length === 0" class="text-sm text-slate-500">Belum ada mitra magang.</p>
                </div>
            </div>
        </main>
    </KaprodiShell>
</template>
