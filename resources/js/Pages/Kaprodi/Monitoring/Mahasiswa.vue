<script setup lang="ts">
import KaprodiShell from '@/Layouts/KaprodiShell.vue';
import { Head } from '@inertiajs/vue3';

interface StudentRow {
    id: number;
    name: string;
    nim: string;
    company: string;
    fikStatus: string;
    proposalStatus: string;
    gradeStatus: string;
}

defineProps<{ students: StudentRow[] }>();

const TABLE_HEADERS = ['Mahasiswa', 'Mitra', 'FIK', 'Proposal', 'Nilai'];
</script>

<template>
    <KaprodiShell>
        <Head title="Mahasiswa | RAMA" />

        <main class="p-6 md:p-8">
            <div class="mx-auto max-w-6xl">
                <h1 class="text-2xl font-bold">Mahasiswa Magang</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau status FIK, proposal, dan rilis nilai.</p>

                <section class="mt-6 overflow-x-auto rounded-2xl border border-violet-100 bg-white">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="bg-violet-50 text-violet-950">
                            <tr>
                                <th v-for="header in TABLE_HEADERS" :key="header" class="p-4">{{ header }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="student in students" :key="student.id" class="border-t">
                                <td class="p-4">
                                    <b>{{ student.name }}</b>
                                    <small class="block text-slate-500">{{ student.nim }}</small>
                                </td>
                                <td class="p-4">{{ student.company }}</td>
                                <td class="p-4">
                                    <span class="rounded-full border border-violet-100 bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-800">
                                        {{ student.fikStatus }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="rounded-full border border-violet-100 bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-800">
                                        {{ student.proposalStatus }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="rounded-full border border-violet-100 bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-800">
                                        {{ student.gradeStatus }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-if="students.length === 0" class="p-8 text-center text-sm text-slate-500">
                        Belum ada mahasiswa magang.
                    </p>
                </section>
            </div>
        </main>
    </KaprodiShell>
</template>
