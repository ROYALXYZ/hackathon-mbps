<script setup lang="ts">
import StudentShell from '@/Layouts/StudentShell.vue';
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { FileCheck, Send } from 'lucide-vue-next';

interface ClaimItem {
    course: string;
    cpmk: string;
    evidence: string;
}

interface Props {
    internship: { student_name: string; nim: string };
    items: ClaimItem[];
    form: { status: string; data?: { review_note?: string } } | null;
}

const props = defineProps<Props>();

const statusMessage: Record<string, string> = {
    submitted: 'Pengajuan terkirim dan menunggu review DPL.',
    approved: 'Pengajuan konversi disetujui DPL.',
    revision: 'DPL meminta revisi. Perbaiki data sumber lalu ajukan kembali.',
    rejected: 'Pengajuan konversi ditolak DPL.',
};

const claimForm = useForm({});

const status = computed(() => props.form?.status ?? 'draft');
const isEditable = computed(() => status.value === 'draft' || status.value === 'revision');
const statusBannerClass = computed(() => {
    if (status.value === 'approved') return 'bg-emerald-50 text-emerald-700';
    if (status.value === 'submitted') return 'bg-blue-50 text-blue-700';
    return 'bg-amber-50 text-amber-800';
});

function submitClaim(): void {
    claimForm.post('/mahasiswa/form/klaim-nilai');
}
</script>

<template>
    <Head title="Pengajuan Konversi Magang | RAMA" />
    <StudentShell :student-name="internship.student_name" :nim="internship.nim">
        <main class="min-h-screen bg-[#F9F5FF] p-7">
            <div class="mx-auto max-w-4xl">
                <Link href="/mahasiswa/dashboard" class="text-xs font-semibold text-[#702B8C]">← Dashboard</Link>
                <h1 class="mt-4 text-xl font-bold text-[#702B8C]">Pengajuan Konversi Magang</h1>
                <p class="mt-1 text-xs text-slate-500">
                    CPMK dan bukti aktivitas otomatis diambil dari pengajuan yang disetujui dan laporan magang.
                </p>

                <div
                    v-if="items.length === 0"
                    class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800"
                >
                    CPMK yang disetujui atau laporan magang belum tersedia.
                </div>

                <div v-else class="mt-6 space-y-3">
                    <section
                        v-for="(item, index) in items"
                        :key="`${item.course}-${item.cpmk}-${index}`"
                        class="rounded-2xl border border-[#702B8C]/10 bg-white p-5"
                    >
                        <div class="flex items-start gap-3">
                            <FileCheck :size="17" class="mt-0.5 text-[#702B8C]" />
                            <div>
                                <b class="block text-sm">{{ item.cpmk }}</b>
                                <small class="text-slate-500">{{ item.course }}</small>
                            </div>
                        </div>
                        <div class="mt-4 rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-bold text-slate-700">Bukti aktivitas dari laporan magang</p>
                            <p class="mt-2 whitespace-pre-wrap text-sm text-slate-600">{{ item.evidence }}</p>
                        </div>
                    </section>
                </div>

                <button
                    v-if="items.length > 0 && isEditable"
                    :disabled="claimForm.processing"
                    class="mt-6 flex items-center gap-2 rounded-xl bg-[#702B8C] px-6 py-3 text-sm font-semibold text-white disabled:opacity-60"
                    @click="submitClaim"
                >
                    <Send :size="14" />
                    {{ status === 'revision' ? 'Ajukan Ulang Konversi Magang' : 'Ajukan Konversi Magang' }}
                </button>

                <div v-if="statusMessage[status]" class="mt-6 rounded-xl p-4 text-sm font-semibold" :class="statusBannerClass">
                    <p>{{ statusMessage[status] }}</p>
                    <p v-if="form?.data?.review_note" class="mt-2 font-normal">
                        Catatan DPL: {{ form.data.review_note }}
                    </p>
                </div>
            </div>
        </main>
    </StudentShell>
</template>
