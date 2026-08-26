<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Database } from 'lucide-vue-next';
import { formatDateTime } from '@/utils/format';

interface Props {
    internship: {
        id_magang: string;
        student_name: string;
        nim: string;
        student_email: string;
        study_program: string;
        internship_type?: string;
        company_name: string;
        company_address?: string;
        semester?: string;
        academic_year?: string;
        fik_status: string;
        dpl_name?: string;
        dpl_email?: string;
        fik_synced_at?: string;
    };
}

const props = defineProps<Props>();

interface FieldGroup {
    title: string;
    fields: Array<[string, string]>;
}

const fieldGroups = computed<FieldGroup[]>(() => [
    {
        title: 'Profil Mahasiswa',
        fields: [
            ['Nama', props.internship.student_name],
            ['NIM', props.internship.nim],
            ['Email', props.internship.student_email],
            ['Program Studi', props.internship.study_program],
        ],
    },
    {
        title: 'Profil Magang',
        fields: [
            ['ID Magang', props.internship.id_magang],
            ['Jenis Magang', props.internship.internship_type ?? '-'],
            ['Instansi', props.internship.company_name],
            ['Alamat Instansi', props.internship.company_address ?? '-'],
            ['Semester', props.internship.semester ?? '-'],
            ['Tahun Akademik', props.internship.academic_year ?? '-'],
        ],
    },
    {
        title: 'Pembimbing',
        fields: [
            ['DPL', props.internship.dpl_name ?? 'Belum ditetapkan'],
            ['Email DPL', props.internship.dpl_email ?? '-'],
        ],
    },
]);

const lastSyncedAt = computed(() => formatDateTime(props.internship.fik_synced_at));
</script>

<template>
    <Head title="Profil Magang | RAMA" />

    <main class="min-h-screen bg-violet-50 p-6 md:p-12">
        <div class="mx-auto max-w-4xl">
            <Link
                href="/mahasiswa/dashboard"
                class="inline-flex items-center gap-2 text-sm font-semibold text-violet-700"
            >
                <ArrowLeft :size="16" />Dashboard
            </Link>

            <div class="mt-6">
                <h1 class="text-3xl font-bold text-violet-950">Profil Magang</h1>
                <p class="mt-1 text-slate-500">Data master terintegrasi dari FIK.</p>
            </div>

            <div class="mt-6 rounded-2xl bg-violet-100 p-4 text-sm text-violet-800">
                <Database class="mr-2 inline" :size="16" />
                <b>Data FIK read-only.</b> Terakhir disinkronkan: {{ lastSyncedAt }}
            </div>

            <div class="mt-6 space-y-5">
                <section v-for="group in fieldGroups" :key="group.title" class="rounded-3xl bg-white p-6 shadow-sm">
                    <h2 class="font-bold">{{ group.title }}</h2>
                    <dl class="mt-4 grid gap-3 md:grid-cols-2">
                        <div v-for="[label, value] in group.fields" :key="label" class="rounded-xl bg-slate-50 p-3">
                            <dt class="text-xs text-slate-500">{{ label }} · Data FIK</dt>
                            <dd class="mt-1 font-semibold">{{ value }}</dd>
                        </div>
                    </dl>
                </section>
            </div>
        </div>
    </main>
</template>
