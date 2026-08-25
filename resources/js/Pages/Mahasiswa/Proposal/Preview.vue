<script setup lang="ts">
import StudentShell from '@/Layouts/StudentShell.vue';
import { computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Printer } from 'lucide-vue-next';

interface Props {
    internship: {
        student_name: string;
        nim: string;
        company_name: string;
        company_address?: string;
        internship_type?: string;
    };
    proposal: {
        conversion_rows?: Array<{
            course: string;
            credits: number;
            activity: string;
            hours: number;
            cpmk?: string;
        }>;
        duration_months?: number;
        reason?: string;
        description?: string;
        skills?: string;
    } | null;
}

const props = defineProps<Props>();

const conversionRows = computed(() => props.proposal?.conversion_rows ?? []);
const totalCredits = computed(() => conversionRows.value.reduce((sum, row) => sum + row.credits, 0));

const identityRows = computed(() => [
    ['Nama Program Kegiatan', props.internship.internship_type ?? '-'],
    ['Tempat Kegiatan', props.internship.company_name],
    ['Alamat Instansi', props.internship.company_address ?? '-'],
    ['Durasi Pelaksanaan', `${props.proposal?.duration_months ?? '-'} bulan`],
]);

const narrativeBlocks = computed(() => [
    { title: 'ALASAN', value: props.proposal?.reason },
    { title: 'DESKRIPSI KEGIATAN', value: props.proposal?.description },
    { title: 'KEAHLIAN YANG DILAKUKAN', value: props.proposal?.skills },
]);

const isSubmitting = ref(false);

function print(): void {
    window.print();
}

function sendToFaculty(): void {
    isSubmitting.value = true;
    router.post('/mahasiswa/proposal', { action: 'submit' }, { onFinish: () => (isSubmitting.value = false) });
}
</script>

<template>
    <Head title="Preview Proposal | RAMA" />

    <main class="min-h-screen bg-slate-200 p-5 print:bg-white">
        <div class="mx-auto mb-5 flex max-w-[210mm] justify-between print:hidden">
            <Link href="/mahasiswa/proposal" class="rounded-xl bg-white px-4 py-3 font-bold">← Edit</Link>
            <div class="flex gap-3">
                <button type="button" class="rounded-xl bg-white px-4 py-3 font-bold" @click="print">
                    <Printer :size="16" />
                </button>
                <button
                    type="button"
                    :disabled="isSubmitting"
                    class="rounded-xl bg-violet-800 px-4 py-3 font-bold text-white"
                    @click="sendToFaculty"
                >
                    Kirim ke Prodi
                </button>
            </div>
        </div>

        <article class="mx-auto max-w-[210mm] overflow-hidden bg-white p-[18mm] text-[11px] leading-tight shadow print:shadow-none">
            <header class="border-b border-black pb-4">
                <b>Universitas Amikom Yogyakarta</b><br />
                Fakultas Ilmu Komputer<br />
                Program Studi S1 Informatika
            </header>

            <h2 class="mt-6 border border-sky-400 bg-emerald-500 p-2 text-center font-bold">
                DESKRIPSI / RENCANA KEGIATAN
            </h2>

            <table class="w-full table-fixed border-collapse border border-sky-400">
                <tbody>
                    <tr v-for="[label, value] in identityRows" :key="label">
                        <td class="w-[42%] break-words border border-sky-400 p-1 italic">{{ label }}</td>
                        <td class="break-words border border-sky-400 p-1">{{ value }}</td>
                    </tr>
                </tbody>
            </table>

            <section v-for="block in narrativeBlocks" :key="block.title" class="mt-4">
                <h3 class="border border-sky-400 bg-emerald-500 p-1 font-bold">{{ block.title }}</h3>
                <p class="min-h-20 whitespace-pre-wrap break-words border border-t-0 border-sky-400 p-2">
                    {{ block.value || '-' }}
                </p>
            </section>

            <div class="mt-8 break-before-page">
                <p class="mb-1 italic">
                    Tuliskan Mata Kuliah yang diajukan untuk disetarakan/dikonversi dari kegiatan project lapangan
                </p>
                <table class="w-full table-fixed border-collapse border border-sky-400 break-words">
                    <thead>
                        <tr class="bg-slate-100">
                            <th class="w-[6%] border border-sky-400 p-1">No.</th>
                            <th class="w-[22%] border border-sky-400 p-1">Nama Mata Kuliah</th>
                            <th class="w-[8%] border border-sky-400 p-1">SKS</th>
                            <th class="w-[48%] border border-sky-400 p-1">Kegiatan project lapangan yang berhubungan</th>
                            <th class="w-[16%] border border-sky-400 p-1">SKS/JP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(row, index) in conversionRows" :key="index" class="align-top">
                            <td class="border border-sky-400 p-1 text-center">{{ index + 1 }}</td>
                            <td class="border border-sky-400 p-1">{{ row.course }}</td>
                            <td class="border border-sky-400 p-1 text-center">{{ row.credits }}</td>
                            <td class="border border-sky-400 p-1">
                                {{ row.activity }}
                                <br /><small>CPMK: {{ row.cpmk || '-' }}</small>
                            </td>
                            <td class="border border-sky-400 p-1 text-center">{{ row.hours }}</td>
                        </tr>
                        <tr>
                            <th colspan="2" class="border border-sky-400 p-1 text-left">Jumlah SKS yang diajukan</th>
                            <th class="border border-sky-400 p-1 text-center">{{ totalCredits }}</th>
                            <th colspan="2" class="border border-sky-400 p-1" />
                        </tr>
                    </tbody>
                </table>

                <p class="mt-6 min-h-24 whitespace-pre-wrap">
                    <br /><br />Kota, Tgl Bulan Tahun<br />Mahasiswa Peserta Program<br /><br /><br />
                    <b>{{ internship.student_name }}</b><br />
                    {{ internship.nim }}
                </p>
            </div>
        </article>
    </main>
</template>
