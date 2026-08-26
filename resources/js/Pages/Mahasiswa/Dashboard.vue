<script setup lang="ts">
import InfoItem from '@/Components/ui/InfoItem.vue';
import StudentShell from '@/Layouts/StudentShell.vue';
import { formatDate, formatDateRange } from '@/utils/format';
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, CheckCircle2, Clock3 } from 'lucide-vue-next';

interface Grade {
    course_code: string;
    course_name: string;
    final_score: number;
    letter: string;
}

interface Props {
    internship: {
        id_magang: string;
        nim: string;
        student_name: string;
        company_name: string;
        dpl_name?: string;
        start_date?: string;
        end_date?: string;
        workflow_events: Array<{ note?: string; occurred_at: string; actor_name?: string }>;
    };
    release: { status: string; data: { grades: Grade[]; released_at: string } } | null;
    proposal: { status: string } | null;
    fikStatuses: Record<string, string | null>;
    workflowForms: Record<string, string>;
}

const props = defineProps<Props>();

const ONBOARDING_STEPS = [
    'Pengajuan ID Magang',
    'Pengajuan Proposal',
    'Pengajuan Surat Pengantar',
    'Pengajuan DPL',
    'Pengajuan Rencana Magang',
    'Proses Magang',
    'Laporan Hasil Magang',
    'Pengajuan Konversi Magang',
];

const isReleased = computed(() => props.release?.status === 'released');

const stepCompletionStates = computed(() => [
    true,
    props.proposal?.status === 'approved',
    props.fikStatuses.pengantar === 'surat_dikirim_ke_mitra',
    props.fikStatuses.dpl === 'mahasiswa_menerima_nama_dosen',
    props.workflowForms['klaim-nilai'] === 'approved',
    props.workflowForms['penilaian-mitra'] === 'completed',
    Boolean(props.workflowForms['laporan-magang']),
    isReleased.value,
]);

const completedCount = computed(() => stepCompletionStates.value.filter(Boolean).length);

const recentEvents = computed(() => (props.internship.workflow_events ?? []).slice(0, 4));

const firstName = computed(() => props.internship.student_name.split(' ')[0]);

const profileFields = computed(() => [
    ['Nama', props.internship.student_name],
    ['NIM', props.internship.nim],
    ['ID Magang', props.internship.id_magang],
    ['Instansi', props.internship.company_name],
    ['Periode', formatDateRange(props.internship.start_date, props.internship.end_date)],
    ['DPL', props.internship.dpl_name ?? 'Belum ditetapkan'],
]);

const proposalProgressText = computed(() => {
    if (!props.proposal || !['submitted', 'approved'].includes(props.proposal.status)) {
        return 'Proposal belum diajukan.';
    }

    return props.proposal.status === 'approved' ? 'Proposal disetujui.' : 'Proposal sedang diaudit.';
});

const coverLetterProgressText = computed(() =>
    props.fikStatuses.pengantar === 'surat_dikirim_ke_mitra'
        ? 'Surat pengantar sudah dikirim ke Mitra.'
        : 'Surat pengantar belum selesai.',
);
</script>

<template>
    <Head title="Dashboard Mahasiswa | RAMA" />
    <StudentShell :student-name="internship.student_name" :nim="internship.nim">
        <main class="min-h-screen bg-[#F9F5FF] p-6 md:p-7">
            <div class="mx-auto max-w-6xl space-y-5">
                <header>
                    <p class="text-xs font-medium text-slate-500">Dashboard Mahasiswa</p>
                    <h1 class="mt-1 text-xl font-bold text-[#702B8C]">Selamat datang, {{ firstName }}!</h1>
                </header>

                <section v-if="isReleased && release" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                    <div class="flex items-center gap-3">
                        <CheckCircle2 class="text-emerald-600" />
                        <div>
                            <h2 class="font-bold text-emerald-900">Nilai konversi telah dirilis</h2>
                            <p class="text-xs text-emerald-700">
                                Rilis Admin Prodi · {{ formatDate(release.data.released_at) }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div v-for="grade in release.data.grades" :key="grade.course_code" class="rounded-xl bg-white p-4">
                            <p class="text-xs text-slate-500">{{ grade.course_code }} · {{ grade.course_name }}</p>
                            <p class="mt-1 font-bold text-emerald-800">{{ grade.final_score }} · {{ grade.letter }}</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-[#702B8C]/10 bg-white p-5">
                    <p class="mb-4 text-xs font-semibold uppercase tracking-widest text-slate-500">Profil Magang</p>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <InfoItem v-for="[label, value] in profileFields" :key="label" :label="label" :value="value" />
                    </div>
                </section>

                <section class="rounded-2xl border border-[#702B8C]/10 bg-white p-5">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 class="text-sm font-semibold">Progres Onboarding</h2>
                        <span class="rounded-full bg-[#702B8C]/10 px-2.5 py-1 font-mono text-xs font-bold text-[#702B8C]">
                            {{ completedCount }}/{{ ONBOARDING_STEPS.length }} Selesai
                        </span>
                    </div>
                    <div class="grid grid-cols-4 gap-4 lg:grid-cols-8">
                        <div v-for="(step, index) in ONBOARDING_STEPS" :key="step" class="text-center">
                            <span
                                class="mx-auto grid h-8 w-8 place-items-center rounded-full text-xs font-bold"
                                :class="
                                    stepCompletionStates[index]
                                        ? 'bg-emerald-500 text-white'
                                        : 'bg-slate-100 text-slate-400'
                                "
                            >
                                {{ stepCompletionStates[index] ? '✓' : index + 1 }}
                            </span>
                            <p class="mt-2 text-[10px] text-slate-600">{{ step }}</p>
                        </div>
                    </div>
                    <p class="mt-5 text-xs text-slate-500">
                        {{ proposalProgressText }}
                        {{ coverLetterProgressText }}
                    </p>
                    <Link
                        href="/mahasiswa/onboarding"
                        class="mt-3 inline-flex items-center gap-2 text-xs font-bold text-violet-700"
                    >
                        Buka detail onboarding <ArrowRight :size="13" />
                    </Link>
                </section>

                <section class="rounded-2xl border border-[#702B8C]/10 bg-white p-5">
                    <h2 class="text-sm font-semibold">Aktivitas Terbaru</h2>
                    <div class="mt-4 space-y-3">
                        <div v-for="(event, index) in recentEvents" :key="index" class="flex gap-3 rounded-xl bg-violet-50 p-3">
                            <Clock3 :size="15" class="mt-0.5 text-violet-600" />
                            <div>
                                <p class="text-xs font-semibold">{{ event.note ?? 'Pembaruan workflow' }}</p>
                                <p class="mt-1 text-[10px] text-slate-500">
                                    {{ event.actor_name ?? 'Sistem' }} · {{ formatDate(event.occurred_at) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </StudentShell>
</template>
