<script setup lang="ts">
import StudentShell from '@/Layouts/StudentShell.vue';
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { CheckCircle2, CircleAlert } from 'lucide-vue-next';

interface ClaimDocument {
    label: string;
    source: string;
    available: boolean;
}

interface Props {
    internship: { student_name: string; id_magang: string };
    documents: ClaimDocument[];
    form: { status: string } | null;
}

const props = defineProps<Props>();

const claimForm = useForm({});

const isComplete = computed(() => props.documents.every((document) => document.available));
const isSubmitted = computed(() => props.form?.status === 'submitted');
</script>

<template>
    <Head title="Dokumen Klaim | RAMA" />
    <StudentShell :student-name="internship.student_name" :nim="internship.id_magang">
        <main class="min-h-screen bg-[#F9F5FF] p-7">
            <div class="mx-auto max-w-3xl">
                <Link href="/mahasiswa/onboarding" class="text-sm font-semibold text-violet-700">← Onboarding</Link>
                <h1 class="mt-4 text-3xl font-bold text-violet-950">Melengkapi Dokumen Klaim</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Dokumen diambil otomatis dari data yang sudah tersimpan. Tidak perlu input ulang atau mengirim
                    dokumen ke pihak lain.
                </p>

                <div class="mt-6 space-y-3">
                    <section
                        v-for="document in documents"
                        :key="document.label"
                        class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm"
                    >
                        <CheckCircle2 v-if="document.available" class="text-emerald-500" />
                        <CircleAlert v-else class="text-amber-500" />
                        <div>
                            <b>{{ document.label }}</b>
                            <p class="text-sm text-slate-500">
                                Sumber: {{ document.source }} ·
                                {{ document.available ? 'Tersedia' : 'Belum tersedia' }}
                            </p>
                        </div>
                    </section>
                </div>

                <p v-if="isSubmitted" class="mt-6 rounded-xl bg-emerald-50 p-4 font-semibold text-emerald-700">
                    Dokumen tersedia. Lanjut ke klaim nilai DPL.
                </p>
                <button
                    v-else
                    :disabled="claimForm.processing || !isComplete"
                    class="mt-6 rounded-xl bg-violet-800 px-5 py-3 font-bold text-white disabled:opacity-50"
                    @click="claimForm.post('/mahasiswa/form/dokumen-klaim')"
                >
                    Lanjut ke Klaim Nilai
                </button>
            </div>
        </main>
    </StudentShell>
</template>
