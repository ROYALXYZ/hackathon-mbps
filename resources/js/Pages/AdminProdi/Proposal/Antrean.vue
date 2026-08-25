<script setup lang="ts">
import AdminShell from '@/Layouts/AdminShell.vue';
import { Head, Link } from '@inertiajs/vue3';
import { formatDateTime } from '@/utils/format';

interface ProposalQueueItem {
    id: number;
    submitted_at: string;
    internship: {
        student_name: string;
        nim: string;
        company_name: string;
    };
}

defineProps<{ proposals: ProposalQueueItem[] }>();
</script>

<template>
    <AdminShell>
        <Head title="Proposal Masuk | RAMA" />

        <main class="p-6 md:p-10">
            <div class="mx-auto max-w-6xl">
                <p class="text-sm font-semibold text-violet-700">ADMIN / PRODI</p>
                <h1 class="mt-2 text-3xl font-bold text-violet-950">Review Proposal Magang</h1>
                <p class="mt-1 text-slate-500">Proposal yang menunggu keputusan Prodi.</p>

                <section class="mt-8 overflow-x-auto rounded-3xl bg-white shadow-sm">
                    <table class="w-full min-w-[680px] text-left text-sm">
                        <thead class="bg-violet-100 text-violet-900">
                            <tr>
                                <th class="p-4">Mahasiswa</th>
                                <th class="p-4">Instansi</th>
                                <th class="p-4">Diajukan</th>
                                <th class="p-4" />
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="proposal in proposals" :key="proposal.id" class="border-t">
                                <td class="p-4">
                                    <b>{{ proposal.internship.student_name }}</b>
                                    <small class="block text-slate-500">{{ proposal.internship.nim }}</small>
                                </td>
                                <td class="p-4">{{ proposal.internship.company_name }}</td>
                                <td class="p-4">{{ formatDateTime(proposal.submitted_at) }}</td>
                                <td class="p-4 text-right">
                                    <Link
                                        :href="`/admin/proposals/${proposal.id}`"
                                        class="rounded-xl bg-violet-800 px-4 py-2 font-semibold text-white"
                                    >
                                        Review
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-if="proposals.length === 0" class="p-8 text-center text-slate-500">
                        Tidak ada proposal yang menunggu review.
                    </p>
                </section>
            </div>
        </main>
    </AdminShell>
</template>
