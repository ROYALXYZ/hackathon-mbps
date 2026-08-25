<script setup lang="ts">
import StudentShell from '@/Layouts/StudentShell.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Props {
    internship: {
        student_name: string;
        id_magang: string;
        nim: string;
        student_email: string;
        company_name: string;
        company_address: string;
        pic_name: string;
        study_program: string;
        semester: string;
        academic_year: string;
        start_date: string;
        end_date: string;
        dpl_name?: string;
    };
    formKey: string;
    schema: [string, string[]];
    owner: string;
    form?: { data: Record<string, string>; status: string } | null;
}

const props = defineProps<Props>();

const [title, fields] = props.schema;

type PrefillRule = [(field: string) => boolean, () => string];

const prefillRules: PrefillRule[] = [
    [(field) => field.toLowerCase().includes('nim'), () => props.internship.nim],
    [
        (field) => field.toLowerCase() === 'nama' || field.toLowerCase().includes('mahasiswa'),
        () => props.internship.student_name,
    ],
    [
        (field) => field.toLowerCase().includes('email') && field.toLowerCase().includes('mahasiswa'),
        () => props.internship.student_email ?? '',
    ],
    [(field) => field.toLowerCase().includes('id magang'), () => props.internship.id_magang],
    [
        (field) => field.toLowerCase().includes('instansi') || field.toLowerCase().includes('mitra'),
        () => props.internship.company_name,
    ],
    [(field) => field.toLowerCase().includes('alamat'), () => props.internship.company_address],
    [(field) => field.toLowerCase().includes('pic'), () => props.internship.pic_name ?? ''],
    [(field) => field.toLowerCase().includes('dpl'), () => props.internship.dpl_name ?? ''],
    [(field) => field.toLowerCase().includes('program studi'), () => props.internship.study_program],
    [(field) => field.toLowerCase().includes('semester'), () => props.internship.semester],
    [(field) => field.toLowerCase().includes('tahun akademik'), () => props.internship.academic_year],
    [(field) => field.toLowerCase().includes('mulai'), () => props.internship.start_date],
    [(field) => field.toLowerCase().includes('berakhir'), () => props.internship.end_date],
];

function prefill(field: string): string {
    const matchedRule = prefillRules.find(([predicate]) => predicate(field));
    return matchedRule ? matchedRule[1]() : '';
}

const form = useForm({
    action: 'draft',
    values: Object.fromEntries(fields.map((field) => [field, props.form?.data?.[field] ?? prefill(field)])) as Record<string, string>,
});

function updateField(field: string, value: string): void {
    form.values = { ...form.values, [field]: value };
}

function save(action: 'draft' | 'submit'): void {
    form
        .transform((payload) => ({ action: payload.action, data: payload.values }))
        .post(`/mahasiswa/form/${props.formKey}`);
}
</script>

<template>
    <Head :title="`${title} | RAMA`" />
    <StudentShell :student-name="internship.student_name" :nim="internship.id_magang">
        <main class="min-h-screen p-6 md:p-10">
            <div class="mx-auto max-w-3xl">
                <Link href="/mahasiswa/onboarding" class="text-sm font-semibold text-violet-700">← Onboarding</Link>
                <h1 class="mt-4 text-3xl font-bold text-violet-950">{{ title }}</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Form ini diisi oleh <b>{{ owner }}</b> · ID Magang: {{ internship.id_magang }}
                </p>

                <form class="mt-6 rounded-2xl bg-white p-6 shadow-sm" @submit.prevent="save('submit')">
                    <div class="grid gap-4 md:grid-cols-2">
                        <label v-for="field in fields" :key="field" class="text-sm font-bold">
                            {{ field }}
                            <input
                                :value="form.values[field] ?? ''"
                                class="mt-1 w-full rounded-xl border p-3 font-normal"
                                @input="
                                    updateField(field, ($event.target as HTMLInputElement).value)
                                "
                            />
                        </label>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button type="button" class="rounded-xl border px-4 py-3 font-bold" @click="save('draft')">
                            Simpan Draft
                        </button>
                        <button
                            type="submit"
                            class="rounded-xl bg-violet-800 px-4 py-3 font-bold text-white"
                            :disabled="form.processing"
                        >
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </StudentShell>
</template>
