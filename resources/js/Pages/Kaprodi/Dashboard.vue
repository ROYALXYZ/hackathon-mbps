<script setup lang="ts">
import KaprodiShell from '@/Layouts/KaprodiShell.vue';
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { Building2, CheckCircle2, Clock3, GraduationCap, Users } from 'lucide-vue-next';

interface Props {
    summary: {
        students: number;
        fikApproved: number;
        pendingProposals: number;
        releasedGrades: number;
    };
    topPartners: Array<{ name: string; students: number; approved: number }>;
}

const props = defineProps<Props>();

const summaryCards = [
    { icon: Users, label: 'Mahasiswa Magang', value: () => props.summary.students },
    { icon: CheckCircle2, label: 'FIK Disetujui', value: () => props.summary.fikApproved },
    { icon: Clock3, label: 'Proposal Menunggu', value: () => props.summary.pendingProposals },
    { icon: GraduationCap, label: 'Nilai Dirilis', value: () => props.summary.releasedGrades },
];

const pendingGradeReleases = computed(() => Math.max(0, props.summary.students - props.summary.releasedGrades));

const attentionItems = computed(() => [
    { label: 'Proposal menunggu review Prodi', value: props.summary.pendingProposals },
    { label: 'Nilai belum dirilis', value: pendingGradeReleases.value },
]);
</script>

<template>
    <KaprodiShell>
        <Head title="Ringkasan Kaprodi | RAMA" />

        <main class="p-6 md:p-8">
            <div class="mx-auto max-w-6xl">
                <header>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#702B8C]">Kaprodi · S1 Informatika</p>
                    <h1 class="mt-2 text-2xl font-bold text-slate-950">Ringkasan Konversi Magang</h1>
                    <p class="mt-1 text-sm text-slate-500">Status yang perlu dipantau hari ini.</p>
                </header>

                <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div v-for="card in summaryCards" :key="card.label" class="rounded-2xl border border-violet-100 bg-white p-5">
                        <component :is="card.icon" :size="18" class="text-[#702B8C]" />
                        <b class="mt-5 block font-mono text-3xl text-slate-950">{{ card.value() }}</b>
                        <span class="text-xs text-slate-500">{{ card.label }}</span>
                    </div>
                </div>

                <div class="mt-6 grid gap-5 lg:grid-cols-[1.4fr_1fr]">
                    <section class="rounded-2xl border border-violet-100 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="font-semibold">Perlu Perhatian</h2>
                                <p class="text-xs text-slate-500">Antrian yang belum selesai.</p>
                            </div>
                            <Link href="/kaprodi/mahasiswa" class="text-xs font-semibold text-[#702B8C]">
                                Lihat mahasiswa
                            </Link>
                        </div>
                        <div class="mt-5 divide-y">
                            <div v-for="item in attentionItems" :key="item.label" class="flex items-center justify-between py-4">
                                <span class="text-sm text-slate-700">{{ item.label }}</span>
                                <b class="font-mono text-xl text-[#702B8C]">{{ item.value }}</b>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-violet-100 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <h2 class="font-semibold">Mitra Teratas</h2>
                            <Link href="/kaprodi/mitra" class="text-xs font-semibold text-[#702B8C]">Semua mitra</Link>
                        </div>
                        <div class="mt-4 space-y-3">
                            <div v-for="partner in topPartners" :key="partner.name" class="flex items-center gap-3">
                                <span class="grid h-9 w-9 place-items-center rounded-lg bg-violet-50 text-[#702B8C]">
                                    <Building2 :size="16" />
                                </span>
                                <span class="min-w-0 flex-1">
                                    <b class="block truncate text-sm">{{ partner.name }}</b>
                                    <small class="text-slate-500">{{ partner.students }} mahasiswa</small>
                                </span>
                            </div>
                            <p v-if="topPartners.length === 0" class="text-sm text-slate-500">Belum ada mitra magang.</p>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </KaprodiShell>
</template>
