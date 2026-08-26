<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { CheckCircle2, Clock3, Search, SearchX } from 'lucide-vue-next';
import { formatDateTime } from '@/utils/format';

interface Application {
    nim: string;
    student_name: string;
    fik_status: string;
    id_magang: string | null;
    company_name: string;
    updated_at: string | null;
    activated_at: string | null;
}

const props = defineProps<{
    application?: Application | null;
    nim?: string | null;
    success?: string | null;
    flash?: { success?: string | null; error?: string | null };
}>();

const form = useForm({ nim: props.nim ?? '' });
const activateForm = useForm({ nim: props.nim ?? '' });

const searched = computed(() => filledNim(props.nim));
const hasIssuedId = computed(() => Boolean(props.application?.id_magang));
const isActivated = computed(() => Boolean(props.application?.activated_at));

function filledNim(value?: string | null): boolean {
    return Boolean(value && value.trim().length > 0);
}

function search(): void {
    form.transform((data) => ({ nim: data.nim.trim() })).get('/lacak-pengajuan');
}

function sendActivation(): void {
    activateForm.transform(() => ({ nim: props.application?.nim ?? '' })).post('/lacak-pengajuan/aktivasi');
}

const statusRows = computed(() => [
    ['NIM', props.application?.nim ?? ''],
    ['Nama', props.application?.student_name ?? ''],
    ['Instansi', props.application?.company_name ?? ''],
    ['Status FIK', props.application?.fik_status ?? ''],
    ['ID Magang', props.application?.id_magang ?? 'Belum diterbitkan'],
    ['Terakhir diperbarui', formatDateTime(props.application?.updated_at)],
]);
</script>

<template>
    <Head title="Aktivasi Akun | RAMA" />

    <main class="min-h-screen bg-violet-50 px-6 py-16">
        <div class="mx-auto max-w-2xl rounded-3xl bg-white p-8 shadow-sm ring-1 ring-violet-100">
            <Link href="/" class="text-sm font-semibold text-violet-700">← Kembali ke RAMA</Link>
            <h1 class="mt-6 text-3xl font-bold text-violet-950">Aktivasi Akun</h1>
            <p class="mt-2 text-sm text-slate-500">
                Masukkan NIM untuk memvalidasi apakah NIM Anda sudah memiliki ID Magang.
            </p>

            <form
                class="mt-6 flex overflow-hidden rounded-2xl bg-white p-1.5 ring-1 ring-slate-200"
                @submit.prevent="search"
            >
                <label class="flex flex-1 items-center gap-3 px-4">
                    <Search class="shrink-0 text-slate-400" :size="18" />
                    <input
                        v-model="form.nim"
                        class="w-full border-0 bg-transparent py-2.5 text-sm outline-none placeholder:text-slate-400 focus:ring-0"
                        placeholder="Masukkan NIM Anda... (contoh: 31.11.0001)"
                    />
                </label>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-xl bg-violet-800 px-7 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-900 disabled:opacity-60"
                >
                    Cek Status
                </button>
            </form>
            <p v-if="form.errors.nim" class="mt-2 text-sm text-red-600">{{ form.errors.nim }}</p>

            <div v-if="flash?.success" class="mt-4 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ flash.success }}
            </div>
            <div v-if="flash?.error" class="mt-4 rounded-xl bg-red-50 p-4 text-sm text-red-800">
                {{ flash.error }}
            </div>
            <div v-if="activateForm.errors.nim" class="mt-4 rounded-xl bg-red-50 p-4 text-sm text-red-800">
                {{ activateForm.errors.nim }}
            </div>

            <div v-if="!searched" class="mt-8 rounded-2xl bg-violet-50 p-8 text-center">
                <Search class="mx-auto text-violet-400" :size="36" />
                <p class="mt-3 font-semibold">Cek ketersediaan ID Magang</p>
                <p class="mt-1 text-sm text-slate-500">
                    Akun dapat diaktifkan hanya jika NIM sudah terbit ID Magang dari FIK.
                </p>
            </div>

            <div v-else-if="!application" class="mt-8 rounded-2xl bg-slate-50 p-8 text-center">
                <SearchX class="mx-auto text-slate-400" :size="36" />
                <p class="mt-3 font-semibold">Pengajuan tidak ditemukan</p>
                <p class="mt-1 text-sm text-slate-500">NIM {{ nim ?? '' }} belum tersedia pada data FIK demo.</p>
            </div>

            <div v-else class="mt-8 space-y-5">
                <div class="rounded-2xl p-5" :class="isActivated ? 'bg-blue-50' : hasIssuedId ? 'bg-emerald-50' : 'bg-amber-50'">
                    <div class="flex gap-3">
                        <CheckCircle2 v-if="isActivated" class="text-blue-600" />
                        <CheckCircle2 v-else-if="hasIssuedId" class="text-emerald-600" />
                        <Clock3 v-else class="text-amber-600" />
                        <div>
                            <p class="font-bold" :class="isActivated ? 'text-blue-900' : hasIssuedId ? 'text-emerald-900' : 'text-amber-900'">
                                {{ isActivated ? 'Akun sudah diaktifkan' : hasIssuedId ? 'NIM sudah memiliki ID Magang' : 'Belum memiliki ID Magang' }}
                            </p>
                            <p class="text-sm" :class="isActivated ? 'text-blue-700' : hasIssuedId ? 'text-emerald-700' : 'text-amber-700'">
                                {{
                                    isActivated
                                        ? 'Akun telah aktif. Silakan login menggunakan NIM dan password.'
                                        : hasIssuedId
                                            ? 'Akun dapat diaktifkan. Klik tombol di bawah untuk mengirim link aktivasi ke email Anda.'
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

                <form
                    v-if="hasIssuedId && !isActivated"
                    @submit.prevent="sendActivation"
                >
                    <button
                        type="submit"
                        :disabled="activateForm.processing"
                        class="block w-full rounded-xl bg-violet-800 py-3 text-center font-semibold text-white transition hover:bg-violet-900 disabled:opacity-60"
                    >
                        {{ activateForm.processing ? 'Mengirim email...' : 'Aktivasi Akun' }}
                    </button>
                </form>
                <Link
                    v-if="isActivated"
                    href="/masuk/mahasiswa"
                    class="block w-full rounded-xl bg-slate-300 py-3 text-center font-semibold text-slate-500 cursor-not-allowed"
                    @click.prevent
                >
                    Sudah Aktivasi
                </Link>
            </div>

            <p class="mt-6 flex items-center gap-2 text-xs text-slate-400">
                <Clock3 :size="14" />Data read-only dari mock integrasi FIK.
            </p>
        </div>
    </main>
</template>
