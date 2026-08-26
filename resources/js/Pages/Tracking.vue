<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { CheckCircle2, Clock3, SearchX } from 'lucide-vue-next';
import { formatDateTime } from '@/utils/format';

interface Application {
    nim: string;
    student_name: string;
    fik_status: string;
    id_magang: string | null;
    company_name: string;
    updated_at: string | null;
}

const props = defineProps<{ application?: Application; nim?: string }>();

const hasIssuedId = computed(() => Boolean(props.application?.id_magang));
const statusRows = computed(() => [
    ['Mahasiswa', props.application?.student_name ?? ''],
    ['Instansi', props.application?.company_name ?? ''],
    ['Status FIK', props.application?.fik_status ?? ''],
    ['ID Magang', props.application?.id_magang ?? 'Belum diterbitkan'],
    ['Terakhir diperbarui', formatDateTime(props.application?.updated_at)],
]);
</script>

<template>
    <Head title="Lacak Pengajuan | RAMA" />

    <main class="min-h-screen bg-violet-50 px-6 py-16">
        <div class="mx-auto max-w-2xl rounded-3xl bg-white p-8 shadow-sm ring-1 ring-violet-100">
            <Link href="/" class="text-sm font-semibold text-violet-700">← Kembali ke RAMA</Link>
            <h1 class="mt-6 text-3xl font-bold text-violet-950">Status Pengajuan FIK</h1>

            <div v-if="!application" class="mt-8 rounded-2xl bg-slate-50 p-8 text-center">
                <SearchX class="mx-auto text-slate-400" :size="36" />
                <p class="mt-3 font-semibold">Pengajuan tidak ditemukan</p>
                <p class="mt-1 text-sm text-slate-500">NIM {{ nim ?? '' }} belum tersedia pada data FIK demo.</p>
            </div>

            <div v-else class="mt-8 space-y-5">
                <div class="rounded-2xl p-5" :class="hasIssuedId ? 'bg-emerald-50' : 'bg-amber-50'">
                    <div class="flex gap-3">
                        <CheckCircle2 v-if="hasIssuedId" class="text-emerald-600" />
                        <Clock3 v-else class="text-amber-600" />
                        <div>
                            <p class="font-bold" :class="hasIssuedId ? 'text-emerald-900' : 'text-amber-900'">
                                {{ hasIssuedId ? 'ID Magang sudah diterbitkan' : 'Form FIK sedang diproses' }}
                            </p>
                            <p class="text-sm" :class="hasIssuedId ? 'text-emerald-700' : 'text-amber-700'">
                                {{
                                    hasIssuedId
                                        ? 'Gunakan ID Magang untuk masuk ke RAMA.'
                                        : 'ID Magang belum terbit. Silakan cek kembali secara berkala.'
                                }}
                            </p>
                        </div>
                    </div>
                </div>

                <dl class="divide-y rounded-2xl border text-sm">
                    <div v-for="[label, value] in statusRows" :key="label" class="flex justify-between gap-6 p-4">
                        <dt class="text-slate-500">{{ label }}</dt>
                        <dd class="text-right font-semibold">{{ value }}</dd>
                    </div>
                </dl>

                <Link
                    v-if="hasIssuedId"
                    href="/masuk/mahasiswa"
                    class="block rounded-xl bg-violet-800 py-3 text-center font-semibold text-white"
                >
                    Masuk ke Dashboard RAMA
                </Link>
            </div>

            <p class="mt-6 flex items-center gap-2 text-xs text-slate-400">
                <Clock3 :size="14" />Data read-only dari mock integrasi FIK.
            </p>
        </div>
    </main>
</template>
