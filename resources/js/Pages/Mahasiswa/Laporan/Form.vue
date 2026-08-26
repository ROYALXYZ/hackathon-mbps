<script setup lang="ts">
import StudentShell from '@/Layouts/StudentShell.vue';
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

interface ConversionItem {
    course?: { code: string; name: string; credits: number };
    activity?: string;
    objective?: string;
    hours?: number;
}

interface Props {
    internship: {
        student_name: string;
        nim: string;
        id_magang: string;
        student_email: string;
        company_name: string;
        company_address?: string;
        dpl_name?: string;
        start_date?: string;
        end_date?: string;
        study_program: string;
    };
    report?: { data?: Record<string, string> } | null;
    reused: {
        logbook: Array<{ tanggal: string; kegiatan: string; hasil: string }>;
        partnerAssessment?: { items?: ConversionItem[] };
        conversionItems: ConversionItem[];
    };
}

const props = defineProps<Props>();

const savedData = computed(() => props.report?.data ?? {});

const form = useForm({
    attendance_evidence: savedData.value.attendance_evidence ?? '',
    photos: [] as File[],
    certificate: null as File | null,
    summary: savedData.value.summary ?? '',
    conclusion: savedData.value.conclusion ?? '',
    action: 'draft',
});

const automaticFields = computed(() => [
    ['Nama', props.internship.student_name],
    ['NIM', props.internship.nim],
    ['Program Studi', props.internship.study_program],
    ['Instansi', props.internship.company_name],
    ['Periode', `${props.internship.start_date ?? '-'} s.d. ${props.internship.end_date ?? '-'}`],
    ['DPL', props.internship.dpl_name ?? '-'],
]);

function submit(action: 'draft' | 'preview'): void {
    form.transform((payload) => ({ ...payload, action })).post('/mahasiswa/laporan', { forceFormData: true });
}
</script>

<template>
    <Head title="Laporan Magang | RAMA" />
    <StudentShell :student-name="internship.student_name" :nim="internship.id_magang">
        <main class="min-h-screen bg-[#F9F5FF] p-6 md:p-10">
            <div class="mx-auto max-w-4xl">
                <Link href="/mahasiswa/onboarding" class="text-sm font-semibold text-violet-700">← Onboarding</Link>
                <h1 class="mt-4 text-3xl font-bold text-violet-950">Laporan Magang</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Data profil, kegiatan, konversi, dan penilaian otomatis digunakan dari RAMA.
                </p>

                <section class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
                    <h2 class="font-bold text-violet-900">Data Otomatis</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div v-for="[label, value] in automaticFields" :key="label" class="rounded-xl bg-violet-50 p-3 text-sm">
                            <small class="text-slate-500">{{ label }} · otomatis</small><br />
                            <b>{{ value }}</b>
                        </div>
                    </div>
                </section>

                <section class="mt-5 rounded-2xl bg-white p-6 shadow-sm">
                    <h2 class="font-bold text-violet-900">Data Kegiatan Otomatis</h2>
                    <p class="mt-1 text-sm text-slate-500">Bersumber dari logbook dan usulan konversi.</p>

                    <div class="mt-4 space-y-3">
                        <div v-for="(entry, index) in reused.logbook" :key="index" class="rounded-xl border p-3 text-sm">
                            <b>{{ entry.tanggal }}</b>
                            <p>{{ entry.kegiatan }}</p>
                            <p class="text-slate-500">Outcome: {{ entry.hasil }}</p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2">
                        <div v-for="(item, index) in reused.conversionItems" :key="index" class="rounded-xl border p-3 text-sm">
                            <b>{{ item.course?.code }} · {{ item.course?.name }}</b>
                            <p>{{ item.activity }}</p>
                            <p class="text-slate-500">Objective: {{ item.objective ?? '-' }} · {{ item.hours }} jam</p>
                        </div>
                    </div>
                </section>

                <form class="mt-5 rounded-2xl bg-white p-6 shadow-sm" @submit.prevent="submit('preview')">
                    <h2 class="font-bold text-violet-900">Lengkapi Laporan</h2>

                    <label class="mt-4 block text-sm font-bold">
                        Bukti presensi / kehadiran (URL)
                        <input
                            :value="form.attendance_evidence"
                            type="url"
                            required
                            class="mt-1 w-full rounded-xl border p-3 font-normal"
                            @input="
                                form.attendance_evidence = ($event.target as HTMLInputElement).value
                            "
                        />
                        <small v-if="form.errors.attendance_evidence" class="text-red-600">
                            {{ form.errors.attendance_evidence }}
                        </small>
                    </label>

                    <label class="mt-4 block text-sm font-bold">
                        Bukti dokumentasi foto (bisa beberapa)
                        <input
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                            class="mt-1 w-full rounded-xl border p-3 font-normal"
                            @change="
                                (event: Event) =>
                                    (form.photos = Array.from((event.target as HTMLInputElement).files ?? []))
                            "
                        />
                        <small v-if="form.errors.photos" class="text-red-600">{{ form.errors.photos }}</small>
                    </label>

                    <label class="mt-4 block text-sm font-bold">
                        Bukti sertifikat (PDF atau gambar)
                        <input
                            type="file"
                            accept="application/pdf,image/jpeg,image/png,image/webp"
                            class="mt-1 w-full rounded-xl border p-3 font-normal"
                            @change="
                                (event: Event) =>
                                    (form.certificate = (event.target as HTMLInputElement).files?.[0] ?? null)
                            "
                        />
                        <small v-if="form.errors.certificate" class="text-red-600">{{ form.errors.certificate }}</small>
                    </label>

                    <label class="mt-4 block text-sm font-bold">
                        Ringkasan kegiatan
                        <textarea
                            :value="form.summary"
                            required
                            class="mt-1 min-h-28 w-full rounded-xl border p-3 font-normal"
                            @input="form.summary = ($event.target as HTMLTextAreaElement).value"
                        />
                        <small v-if="form.errors.summary" class="text-red-600">{{ form.errors.summary }}</small>
                    </label>

                    <label class="mt-4 block text-sm font-bold">
                        Kesimpulan
                        <textarea
                            :value="form.conclusion"
                            required
                            class="mt-1 min-h-28 w-full rounded-xl border p-3 font-normal"
                            @input="form.conclusion = ($event.target as HTMLTextAreaElement).value"
                        />
                        <small v-if="form.errors.conclusion" class="text-red-600">{{ form.errors.conclusion }}</small>
                    </label>

                    <div class="mt-6 flex gap-3">
                        <button type="button" class="rounded-xl border px-4 py-3 font-bold" @click="submit('draft')">
                            Simpan Draft
                        </button>
                        <button
                            type="submit"
                            class="rounded-xl bg-violet-800 px-4 py-3 font-bold text-white"
                            :disabled="form.processing"
                        >
                            Preview PDF / DOCX
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </StudentShell>
</template>
