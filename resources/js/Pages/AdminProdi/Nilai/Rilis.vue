<script setup lang="ts">
import AdminShell from '@/Layouts/AdminShell.vue';
import { Head, router } from '@inertiajs/vue3';

interface Grade {
    course_code: string;
    course_name: string;
    credits: number;
    cpmk: string[];
    objective: string;
    duration: number;
    partner_score: number | null;
    dpl_score: number | null;
    final_score: number | null;
    letter: string | null;
}

interface StudentGrade {
    id: number;
    student_name: string;
    nim: string;
    id_magang: string;
    grades: Grade[];
    release: { status: string } | null;
}

defineProps<{ students: StudentGrade[] }>();

const TABLE_HEADERS = [
    'Kode Matkul',
    'Nama Matkul',
    'SKS',
    'CPMK',
    'Objective',
    'Durasi',
    'Mitra 70%',
    'DPL 30%',
    'Nilai Angka',
    'Nilai Huruf',
];

function isReleased(student: StudentGrade): boolean {
    return student.release?.status === 'released';
}

function hasCompleteGrades(student: StudentGrade): boolean {
    return !student.grades.some((grade) => grade.final_score === null);
}

function releaseGrades(studentId: number): void {
    router.post(`/admin/nilai/${studentId}/rilis`);
}
</script>

<template>
    <AdminShell>
        <Head title="Rilis Nilai | RAMA" />

        <main class="p-6 md:p-8">
            <div class="mx-auto max-w-7xl">
                <h1 class="text-2xl font-bold text-violet-950">Rilis Nilai Konversi</h1>
                <p class="text-sm text-slate-600">Nilai akhir per mata kuliah = 70% Mitra + 30% DPL.</p>

                <section v-for="student in students" :key="student.id" class="mt-6 overflow-hidden rounded-2xl bg-white">
                    <header class="flex flex-wrap justify-between gap-4 p-5">
                        <div>
                            <b>{{ student.student_name }}</b>
                            <p class="text-sm text-slate-500">{{ student.nim }} · {{ student.id_magang }}</p>
                        </div>

                        <div v-if="isReleased(student)" class="flex items-center gap-3">
                            <b class="text-emerald-700">Sudah dirilis</b>
                            <a
                                :href="`/admin/nilai/${student.id}/export`"
                                target="_blank"
                                rel="noreferrer"
                                class="rounded-xl bg-violet-800 px-4 py-2 text-sm font-semibold text-white"
                            >
                                Export PDF
                            </a>
                        </div>
                        <button
                            v-else
                            type="button"
                            :disabled="!hasCompleteGrades(student)"
                            class="rounded-xl bg-violet-800 px-4 py-2 text-white disabled:opacity-40"
                            @click="releaseGrades(student.id)"
                        >
                            Rilis Nilai
                        </button>
                    </header>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-xs">
                            <thead class="bg-violet-50">
                                <tr>
                                    <th v-for="header in TABLE_HEADERS" :key="header" class="p-3">{{ header }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="grade in student.grades" :key="grade.course_code" class="border-t align-top">
                                    <td class="p-3 font-bold">{{ grade.course_code }}</td>
                                    <td class="p-3">{{ grade.course_name }}</td>
                                    <td class="p-3">{{ grade.credits }}</td>
                                    <td class="max-w-xs p-3">
                                        <div v-for="cpmk in grade.cpmk" :key="cpmk">{{ cpmk }}</div>
                                    </td>
                                    <td class="p-3">{{ grade.objective }}</td>
                                    <td class="p-3">{{ grade.duration }} jam</td>
                                    <td class="p-3">{{ grade.partner_score ?? '-' }}</td>
                                    <td class="p-3">{{ grade.dpl_score ?? '-' }}</td>
                                    <td class="p-3 font-bold">{{ grade.final_score ?? '-' }}</td>
                                    <td class="p-3 text-lg font-bold">{{ grade.letter ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </AdminShell>
</template>
