<script setup lang="ts">
import StudentShell from '@/Layouts/StudentShell.vue';
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Trash2 } from 'lucide-vue-next';

interface Course {
    id: number;
    code: string;
    name: string;
    credits: number;
    outcomes: Array<{ id: number; position: number; description: string }>;
}

interface ConversionRow {
    course_id: string;
    outcome_ids: number[];
    activity: string;
    hours: string;
}

interface Props {
    internship: {
        student_name: string;
        id_magang: string;
        nim: string;
        student_email: string;
        company_name: string;
        company_address: string;
        pic_name: string;
        pic_title: string;
        internship_type: string;
    };
    proposal?: {
        duration_months?: number;
        pic_email?: string;
        pic_phone?: string;
        student_phone?: string;
        reason?: string;
        description?: string;
        skills?: string;
        conversion_rows?: ConversionRow[];
    };
    courses: Course[];
}

const props = defineProps<Props>();

const MAX_CONVERSION_CREDITS = 20;

function blankRow(): ConversionRow {
    return { course_id: '', outcome_ids: [], activity: '', hours: '' };
}

const form = useForm({
    duration_months: String(props.proposal?.duration_months ?? ''),
    pic_email: props.proposal?.pic_email ?? '',
    pic_phone: props.proposal?.pic_phone ?? '',
    student_phone: props.proposal?.student_phone ?? '',
    reason: props.proposal?.reason ?? '',
    description: props.proposal?.description ?? '',
    skills: props.proposal?.skills ?? '',
    conversion_rows: (props.proposal?.conversion_rows as ConversionRow[]) ?? [blankRow()],
    cv: null as File | null,
});

const readOnlyFields = computed(() => [
    ['Nama Program Kegiatan', props.internship.internship_type],
    ['Tempat Kegiatan', props.internship.company_name],
    ['Alamat Instansi', props.internship.company_address],
    ['PIC', props.internship.pic_name],
    ['Jabatan PIC', props.internship.pic_title],
    ['Program yang Diikuti', props.internship.internship_type],
    ['Nama Mahasiswa', props.internship.student_name],
    ['NIM', props.internship.nim],
    ['KRS', 'Tersedia · Data FIK'],
    ['Transkrip Nilai', 'Tersedia · Data FIK'],
]);

function courseById(courseId: string): Course | undefined {
    return props.courses.find((course) => course.id === Number(courseId));
}

const totalCredits = computed(() =>
    form.conversion_rows.reduce((sum, row) => sum + (courseById(row.course_id)?.credits ?? 0), 0),
);

function updateRow(index: number, patch: Partial<ConversionRow>): void {
    form.conversion_rows = form.conversion_rows.map((row, i) => (i === index ? { ...row, ...patch } : row));
}

function addRow(): void {
    form.conversion_rows = [...form.conversion_rows, blankRow()];
}

function removeRow(index: number): void {
    if (form.conversion_rows.length > 1) {
        form.conversion_rows = form.conversion_rows.filter((_, i) => i !== index);
    }
}

function toggleOutcome(index: number, outcomeId: number, checked: boolean): void {
    const row = form.conversion_rows[index];
    const nextOutcomeIds = checked
        ? [...row.outcome_ids, outcomeId]
        : row.outcome_ids.filter((id) => id !== outcomeId);

    updateRow(index, { outcome_ids: nextOutcomeIds });
}

function submit(action: 'draft' | 'preview' | 'submit'): void {
    form.transform((payload) => ({ ...payload, action })).post('/mahasiswa/proposal');
}
</script>

<template>
    <Head title="Proposal Magang | RAMA" />
    <StudentShell :student-name="internship.student_name" :nim="internship.id_magang">
        <main class="min-h-screen bg-[#F9F5FF] p-6 md:p-10">
            <div class="mx-auto max-w-4xl">
                <Link href="/mahasiswa/onboarding" class="text-sm font-semibold text-violet-700">← Onboarding</Link>
                <h1 class="mt-4 text-3xl font-bold text-violet-950">Buat & Ajukan Proposal</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Satu form, dua halaman dokumen. CPMK dipilih dari katalog kurikulum.
                </p>

                <form class="mt-6 space-y-5" @submit.prevent="submit('preview')">
                    <section class="rounded-2xl bg-white p-6 shadow-sm">
                        <h2 class="font-bold">Halaman 1 · Deskripsi / Rencana Kegiatan</h2>
                        <div class="mt-4 grid gap-3 md:grid-cols-2">
                            <p
                                v-for="[label, value] in readOnlyFields"
                                :key="label"
                                class="rounded-xl bg-violet-50 p-3 text-sm"
                            >
                                <small>{{ label }} · Data FIK</small><br />
                                <b>{{ value }}</b>
                            </p>
                        </div>

                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <label class="text-sm font-bold">
                                Durasi (bulan)
                                <input v-model="form.duration_months" class="mt-1 w-full rounded-xl border p-3" />
                            </label>
                            <label class="text-sm font-bold">
                                Email PIC
                                <input v-model="form.pic_email" class="mt-1 w-full rounded-xl border p-3" />
                            </label>
                            <label class="text-sm font-bold">
                                No. Handphone PIC
                                <input v-model="form.pic_phone" class="mt-1 w-full rounded-xl border p-3" />
                            </label>
                            <label class="text-sm font-bold">
                                No. Handphone Mahasiswa
                                <input v-model="form.student_phone" class="mt-1 w-full rounded-xl border p-3" />
                            </label>
                        </div>

                        <label class="mt-4 block text-sm font-bold">
                            Alasan
                            <textarea v-model="form.reason" class="mt-1 min-h-20 w-full rounded-xl border p-3" />
                        </label>
                        <label class="mt-4 block text-sm font-bold">
                            Deskripsi
                            <textarea v-model="form.description" class="mt-1 min-h-20 w-full rounded-xl border p-3" />
                        </label>
                        <label class="mt-4 block text-sm font-bold">
                            Keahlian yang Dilakukan
                            <textarea v-model="form.skills" class="mt-1 min-h-20 w-full rounded-xl border p-3" />
                        </label>

                        <label class="mt-4 block text-sm font-bold">
                            CV / Curriculum Vitae
                            <input
                                type="file"
                                accept=".pdf,.doc,.docx"
                                class="mt-1 block w-full rounded-xl border p-3"
                                @change="(event: Event) => (form.cv = (event.target as HTMLInputElement).files?.[0] ?? null)"
                            />
                        </label>
                    </section>

                    <section class="rounded-2xl bg-white p-6 shadow-sm">
                        <h2 class="font-bold">Halaman 2 · Mata Kuliah yang Diajukan</h2>
                        <p class="mt-1 text-sm text-slate-600">
                            Pilih mata kuliah dan satu atau lebih CPMK dari katalog. Total maksimal 20 SKS.
                        </p>

                        <div
                            v-for="(row, index) in form.conversion_rows"
                            :key="index"
                            class="mt-5 rounded-xl border p-4"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-sm font-bold">Usulan Mata Kuliah {{ index + 1 }}</h3>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-2.5 py-1.5 text-xs font-bold text-red-600 disabled:cursor-not-allowed disabled:opacity-40"
                                    :disabled="form.conversion_rows.length === 1"
                                    :title="
                                        form.conversion_rows.length === 1
                                            ? 'Minimal satu mata kuliah harus tersedia'
                                            : 'Hapus mata kuliah'
                                    "
                                    @click="removeRow(index)"
                                >
                                    <Trash2 :size="14" />Hapus
                                </button>
                            </div>

                            <label class="mt-4 block text-sm font-bold">
                                Mata Kuliah
                                <select
                                    :value="row.course_id"
                                    class="mt-1 w-full rounded-xl border p-3"
                                    @change="
                                        updateRow(index, {
                                            course_id: ($event.target as HTMLSelectElement).value,
                                            outcome_ids: [],
                                        })
                                    "
                                >
                                    <option value="">Pilih mata kuliah</option>
                                    <option v-for="course in courses" :key="course.id" :value="String(course.id)">
                                        {{ course.code }} · {{ course.name }} ({{ course.credits }} SKS)
                                    </option>
                                </select>
                            </label>

                            <fieldset v-if="courseById(row.course_id)" class="mt-4">
                                <legend class="text-sm font-bold">CPMK yang dicapai</legend>
                                <div class="mt-2 space-y-2">
                                    <label
                                        v-for="outcome in courseById(row.course_id)!.outcomes"
                                        :key="outcome.id"
                                        class="flex cursor-pointer gap-2 rounded-xl bg-violet-50 p-3 text-xs font-normal"
                                    >
                                        <input
                                            type="checkbox"
                                            :checked="row.outcome_ids.includes(outcome.id)"
                                            @change="
                                                toggleOutcome(
                                                    index,
                                                    outcome.id,
                                                    ($event.target as HTMLInputElement).checked,
                                                )
                                            "
                                        />
                                        <span>CPMK {{ outcome.position }} · {{ outcome.description }}</span>
                                    </label>
                                </div>
                            </fieldset>

                            <label class="mt-4 block text-sm font-bold">
                                Kegiatan project lapangan yang berhubungan
                                <textarea
                                    :value="row.activity"
                                    class="mt-1 min-h-20 w-full rounded-xl border p-3"
                                    @input="
                                        updateRow(index, {
                                            activity: ($event.target as HTMLTextAreaElement).value,
                                        })
                                    "
                                />
                            </label>

                            <label class="mt-4 block text-sm font-bold">
                                SKS/JP / Durasi (jam)
                                <input
                                    :value="row.hours"
                                    class="mt-1 w-full rounded-xl border p-3"
                                    @input="
                                        updateRow(index, { hours: ($event.target as HTMLInputElement).value })
                                    "
                                />
                            </label>
                        </div>

                        <p
                            class="mt-4 font-bold"
                            :class="totalCredits > MAX_CONVERSION_CREDITS ? 'text-red-600' : 'text-violet-800'"
                        >
                            Jumlah SKS yang diajukan: {{ totalCredits }}/20
                        </p>
                        <button type="button" class="mt-3 rounded-lg border px-4 py-2 text-sm font-bold" @click="addRow">
                            + Tambah Mata Kuliah
                        </button>
                    </section>

                    <p v-if="Object.values(form.errors).length" class="text-sm text-red-600">
                        {{ Object.values(form.errors)[0] }}
                    </p>

                    <div class="flex gap-3">
                        <button type="button" class="rounded-xl border px-4 py-3 font-bold" @click="submit('draft')">
                            Simpan Draft
                        </button>
                        <button
                            type="submit"
                            class="rounded-xl bg-violet-800 px-5 py-3 font-bold text-white"
                            :disabled="form.processing || totalCredits > MAX_CONVERSION_CREDITS"
                        >
                            Preview 2 Halaman
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </StudentShell>
</template>
