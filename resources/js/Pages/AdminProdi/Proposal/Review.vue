<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Props {
    proposal: {
        id: number;
        document_name?: string;
        cv_path?: string;
        internship: {
            student_name: string;
            nim: string;
            student_email: string;
            company_name: string;
        };
    };
}

const props = defineProps<Props>();

const reviewForm = useForm({ decision: 'approved', review_note: '' });

function review(decision: 'approved' | 'revision' | 'rejected'): void {
    reviewForm.transform((payload) => ({ ...payload, decision })).post(`/admin/proposals/${props.proposal.id}/review`);
}
</script>

<template>
    <Head title="Review Proposal | RAMA" />

    <main class="min-h-screen bg-violet-50 p-6 md:p-12">
        <div class="mx-auto max-w-3xl">
            <Link href="/admin/proposals" class="text-sm font-semibold text-violet-700">← Antrean proposal</Link>
            <h1 class="mt-5 text-3xl font-bold text-violet-950">Review Proposal</h1>

            <section class="mt-6 rounded-3xl bg-white p-6 shadow-sm">
                <p class="font-bold">{{ proposal.internship.student_name }} · {{ proposal.internship.nim }}</p>
                <p class="mt-1 text-slate-600">{{ proposal.internship.company_name }}</p>

                <div class="mt-5 flex flex-wrap gap-3">
                    <a
                        v-if="proposal.document_name"
                        :href="`/admin/proposals/${proposal.id}/document`"
                        class="rounded-xl bg-violet-800 px-5 py-3 font-bold text-white"
                    >
                        Unduh Proposal DOC
                    </a>
                    <p v-else class="text-red-600">Proposal tidak tersedia.</p>

                    <a
                        v-if="proposal.cv_path"
                        :href="`/admin/proposals/${proposal.id}/cv`"
                        class="rounded-xl border border-violet-300 px-5 py-3 font-bold text-violet-800"
                    >
                        Unduh CV Mahasiswa
                    </a>
                    <p v-else class="text-amber-700">CV belum tersedia.</p>
                </div>

                <p class="mt-4 text-sm text-slate-500">KRS berjalan dan transkrip nilai tersedia dari data FIK.</p>
            </section>

            <section class="mt-6 rounded-3xl bg-white p-6 shadow-sm">
                <label class="font-semibold">
                    Catatan untuk Mahasiswa
                    <textarea
                        v-model="reviewForm.review_note"
                        class="mt-3 min-h-28 w-full rounded-xl border p-3"
                        placeholder="Wajib bila revisi atau tolak."
                    />
                </label>

                <div class="mt-5 flex flex-wrap gap-3">
                    <button
                        type="button"
                        :disabled="reviewForm.processing"
                        class="rounded-xl bg-emerald-600 px-5 py-3 font-semibold text-white"
                        @click="review('approved')"
                    >
                        ACC Proposal
                    </button>
                    <button
                        type="button"
                        :disabled="reviewForm.processing"
                        class="rounded-xl bg-amber-500 px-5 py-3 font-semibold text-white"
                        @click="review('revision')"
                    >
                        Minta Revisi
                    </button>
                    <button
                        type="button"
                        :disabled="reviewForm.processing"
                        class="rounded-xl bg-red-600 px-5 py-3 font-semibold text-white"
                        @click="review('rejected')"
                    >
                        Tolak
                    </button>
                </div>
            </section>
        </div>
    </main>
</template>
