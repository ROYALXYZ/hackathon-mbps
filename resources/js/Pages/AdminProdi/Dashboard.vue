<script setup lang="ts">
import AdminShell from '@/Layouts/AdminShell.vue';
import { Head } from '@inertiajs/vue3';
import { Award, Download, FileCheck, GitBranch, Users } from 'lucide-vue-next';

interface InternshipSummary {
    id: number;
    student_name: string;
    nim: string;
    company_name: string;
    fik_status: string;
    proposal?: { status: string };
}

interface Props {
    summary: {
        internships: number;
        approved: number;
        pending_proposals: number;
    };
    internships: InternshipSummary[];
}

defineProps<Props>();

const summaryCards = [
    { icon: Users, label: 'Total Mahasiswa Magang', valueKey: 'internships', colorClass: 'bg-[#702B8C]' },
    { icon: FileCheck, label: 'Proposal Perlu Review', valueKey: 'pending_proposals', colorClass: 'bg-amber-500' },
    { icon: GitBranch, label: 'Konversi Belum Final', valueKey: null, staticValue: 0, colorClass: 'bg-violet-500' },
    { icon: Award, label: 'Rata-rata Nilai Rilis', valueKey: null, staticValue: '-', colorClass: 'bg-emerald-500' },
] as const;

const alertCards = [
    { label: 'Proposal pending', valueKey: 'pending_proposals', colorClass: 'text-amber-600' },
    { label: 'FIK disetujui', valueKey: 'approved', colorClass: 'text-emerald-600' },
    { label: 'Mahasiswa aktif', valueKey: 'internships', colorClass: 'text-[#702B8C]' },
] as const;
</script>

<template>
    <AdminShell>
        <Head title="Dashboard Admin Prodi | RAMA" />

        <main class="p-6 md:p-8">
            <div class="mx-auto max-w-7xl">
                <header class="flex items-start justify-between border-b border-[#702B8C]/10 pb-5">
                    <div>
                        <p class="text-[11px] text-slate-500">Admin Prodi · S1 Informatika Amikom</p>
                        <h1 class="mt-1 text-xl font-bold text-[#702B8C]">Dashboard Admin Prodi</h1>
                        <p class="mt-1 text-xs text-slate-500">Semester Genap 2025/2026 · Monitoring proses</p>
                    </div>
                    <button
                        type="button"
                        class="flex items-center gap-2 rounded-xl bg-[#702B8C] px-4 py-2.5 text-xs font-semibold text-white"
                    >
                        <Download :size="13" />
                        Export Rekap
                    </button>
                </header>

                <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="card in summaryCards"
                        :key="card.label"
                        class="rounded-2xl border border-[#702B8C]/10 bg-white p-5"
                    >
                        <span class="grid h-10 w-10 place-items-center rounded-xl" :class="card.colorClass">
                            <component :is="card.icon" :size="17" class="text-white" />
                        </span>
                        <b class="mt-4 block font-mono text-2xl">
                            {{ card.valueKey ? summary[card.valueKey] : card.staticValue }}
                        </b>
                        <p class="mt-1 text-[11px] text-slate-500">{{ card.label }}</p>
                    </div>
                </div>

                <section class="mt-6 rounded-2xl border border-[#702B8C]/10 bg-white p-5">
                    <h2 class="text-sm font-semibold">Progress Seluruh Mahasiswa</h2>
                    <div class="mt-5 space-y-3">
                        <div
                            v-for="item in internships"
                            :key="item.id"
                            class="grid gap-2 border-b border-slate-100 pb-3 text-xs md:grid-cols-[1fr_1fr_140px_120px]"
                        >
                            <div>
                                <b>{{ item.student_name }}</b>
                                <small class="ml-2 text-slate-500">{{ item.nim }}</small>
                            </div>
                            <span>{{ item.company_name }}</span>
                            <span class="w-fit rounded-full border border-slate-200 bg-slate-50 px-2 py-1 text-[10px] font-semibold text-slate-600">
                                {{ item.fik_status }}
                            </span>
                            <span class="w-fit rounded-full border border-slate-200 bg-slate-50 px-2 py-1 text-[10px] font-semibold text-slate-600">
                                {{ item.proposal?.status ?? 'Belum diajukan' }}
                            </span>
                        </div>
                    </div>
                </section>

                <div class="mt-4 grid gap-4 md:grid-cols-3">
                    <div
                        v-for="alert in alertCards"
                        :key="alert.label"
                        class="flex items-center justify-between rounded-xl border border-[#702B8C]/10 bg-white p-4"
                    >
                        <span class="text-xs text-slate-500">{{ alert.label }}</span>
                        <b class="font-mono text-xl" :class="alert.colorClass">{{ summary[alert.valueKey] }}</b>
                    </div>
                </div>
            </div>
        </main>
    </AdminShell>
</template>
