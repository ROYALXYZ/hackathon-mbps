<script setup lang="ts">
import FlashAlert from '@/Components/ui/FlashAlert.vue';
import StudentShell from '@/Layouts/StudentShell.vue';
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { BookOpen, Plus, Save } from 'lucide-vue-next';
import { formatDate } from '@/utils/format';

interface LogEntry {
    tanggal: string;
    kategori: string;
    kegiatan: string;
    hasil: string;
}

interface Props {
    internship: {
        student_name: string;
        nim: string;
        student_email: string;
        id_magang: string;
        company_name: string;
        company_address?: string;
        dpl_name?: string;
        start_date?: string;
        end_date?: string;
    };
    form: { data?: { entries?: LogEntry[] } } | null;
}

const props = defineProps<Props>();

const MIN_ENTRIES_PER_MONTH = 3;

const openEntries = ref<Set<number>>(new Set());

const logForm = useForm({
    action: 'draft',
    entries: (props.form?.data?.entries ?? []) as LogEntry[],
});

const profileFields = computed(() => [
    ['Nama', props.internship.student_name],
    ['NIM', props.internship.nim],
    ['Email', props.internship.student_email],
    ['Lokasi Magang', props.internship.company_name],
    ['Dosen Pendamping', props.internship.dpl_name ?? 'Belum ditetapkan'],
    ['Periode', `${formatDate(props.internship.start_date)} s.d. ${formatDate(props.internship.end_date)}`],
]);

function entryCountInSameMonth(date: string): number {
    return logForm.entries.filter((entry) => entry.tanggal.slice(0, 7) === date.slice(0, 7)).length;
}

function toggleOpen(index: number): void {
    const next = new Set(openEntries.value);
    if (next.has(index)) {
        next.delete(index);
    } else {
        next.add(index);
    }
    openEntries.value = next;
}

function addEntry(): void {
    const fallbackDate = props.internship.start_date ?? new Date().toISOString().slice(0, 10);
    const newIndex = logForm.entries.length;

    logForm.entries = [...logForm.entries, { tanggal: fallbackDate, kategori: '', kegiatan: '', hasil: '' }];
    openEntries.value = new Set(openEntries.value).add(newIndex);
}

function updateEntry(index: number, patch: Partial<LogEntry>): void {
    logForm.clearErrors();
    logForm.entries = logForm.entries.map((entry, i) => (i === index ? { ...entry, ...patch } : entry));
}

function removeEntry(index: number): void {
    logForm.entries = logForm.entries.filter((_, i) => i !== index);
}

function save(): void {
    logForm
        .transform((payload) => ({ action: payload.action, data: { entries: payload.entries } }))
        .post('/mahasiswa/form/logbook', { preserveScroll: true });
}
</script>

<template>
    <Head title="Logbook SEMAR | RAMA" />
    <StudentShell :student-name="internship.student_name" :nim="internship.id_magang">
        <main class="min-h-screen bg-[#F9F5FF] p-5 md:p-8">
            <div class="mx-auto max-w-5xl">
                <Link href="/mahasiswa/onboarding" class="text-sm font-semibold text-violet-700">← Onboarding</Link>

                <header class="mt-4 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-[#702B8C]">Logbook SEMAR</h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Isi minimal 3 catatan setiap bulan selama periode magang. Boleh lebih dari 3.
                        </p>
                    </div>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#4C1D95] px-4 py-2.5 text-sm font-semibold text-white"
                        @click="addEntry"
                    >
                        <Plus :size="16" />Tambah Catatan
                    </button>
                </header>

                <FlashAlert class="mt-4" />

                <section class="mt-6 overflow-hidden rounded-2xl border border-violet-200 bg-white">
                    <h2 class="bg-[#702B8C] px-5 py-3 text-sm font-bold text-white">Profil Mahasiswa</h2>
                    <dl class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div v-for="[label, value] in profileFields" :key="label" class="rounded-xl bg-violet-50 p-3">
                            <dt class="text-xs font-bold text-violet-800">{{ label }}</dt>
                            <dd class="mt-1 text-sm text-slate-700">{{ value }}</dd>
                        </div>
                    </dl>
                </section>

                <div class="mt-6 space-y-4">
                    <section
                        v-for="(entry, index) in logForm.entries"
                        :key="index"
                        class="rounded-2xl border border-violet-100 bg-white shadow-sm"
                    >
                        <div class="flex items-center justify-between gap-3 p-5">
                            <button
                                type="button"
                                class="flex flex-1 items-center gap-2 text-left font-bold text-violet-900"
                                @click="toggleOpen(index)"
                            >
                                <BookOpen :size="17" />Catatan {{ index + 1 }}
                                <span class="ml-2 text-xs font-normal text-slate-500">
                                    {{ entry.tanggal || 'Tanggal belum diisi' }}
                                </span>
                            </button>
                            <button type="button" class="text-sm font-semibold text-red-600" @click="removeEntry(index)">
                                Hapus
                            </button>
                        </div>

                        <div v-if="openEntries.has(index)" class="border-t border-violet-100 p-5">
                            <div class="grid gap-5 md:grid-cols-2">
                                <label class="flex min-w-0 flex-col gap-2 text-sm font-bold text-slate-700">
                                    Tanggal
                                    <input
                                        :value="entry.tanggal"
                                        type="date"
                                        :min="internship.start_date"
                                        :max="internship.end_date"
                                        required
                                        @change="
                                            updateEntry(index, {
                                                tanggal: ($event.target as HTMLInputElement).value,
                                            })
                                        "
                                    />
                                </label>
                                <label class="flex min-w-0 flex-col gap-2 text-sm font-bold text-slate-700">
                                    Kategori aktivitas
                                    <input
                                        :value="entry.kategori"
                                        placeholder="Contoh: Pengembangan sistem"
                                        required
                                        @input="
                                            updateEntry(index, {
                                                kategori: ($event.target as HTMLInputElement).value,
                                            })
                                        "
                                    />
                                </label>
                            </div>

                            <label class="mt-4 flex min-w-0 flex-col gap-2 text-sm font-bold text-slate-700">
                                Kegiatan yang dilakukan
                                <textarea
                                    :value="entry.kegiatan"
                                    class="min-h-28 w-full rounded-xl border p-3"
                                    required
                                    @input="
                                        updateEntry(index, {
                                            kegiatan: ($event.target as HTMLTextAreaElement).value,
                                        })
                                    "
                                />
                            </label>
                            <label class="mt-4 flex min-w-0 flex-col gap-2 text-sm font-bold text-slate-700">
                                Outcome / hasil kegiatan
                                <textarea
                                    :value="entry.hasil"
                                    class="min-h-24 w-full rounded-xl border p-3"
                                    required
                                    @input="
                                        updateEntry(index, {
                                            hasil: ($event.target as HTMLTextAreaElement).value,
                                        })
                                    "
                                />
                            </label>

                            <p
                                class="mt-3 text-xs font-semibold"
                                :class="
                                    entryCountInSameMonth(entry.tanggal) >= MIN_ENTRIES_PER_MONTH
                                        ? 'text-emerald-700'
                                        : 'text-amber-700'
                                "
                            >
                                Bulan ini: {{ entryCountInSameMonth(entry.tanggal) }} catatan · minimum 3
                                {{ entryCountInSameMonth(entry.tanggal) >= MIN_ENTRIES_PER_MONTH ? '✓' : '' }}
                            </p>
                        </div>
                    </section>
                </div>

                <div
                    v-if="!logForm.entries.length"
                    class="mt-6 rounded-2xl border border-dashed border-violet-300 p-10 text-center text-sm text-slate-500"
                >
                    Belum ada catatan. Tambahkan catatan pertama.
                </div>

                <div
                    v-if="Object.keys(logForm.errors).length > 0"
                    class="mt-4 rounded-xl bg-red-50 p-3 text-sm font-semibold text-red-700"
                >
                    <p>Periksa catatan:</p>
                    <ul class="mt-1 list-disc pl-5">
                        <li v-for="(message, index) in Object.values(logForm.errors)" :key="index">{{ message }}</li>
                    </ul>
                </div>

                <button
                    type="button"
                    class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#702B8C] px-5 py-3 font-bold text-white disabled:opacity-50"
                    :disabled="logForm.processing || !logForm.entries.length"
                    @click="save"
                >
                    <Save :size="16" />
                    {{ logForm.processing ? 'Menyimpan...' : 'Simpan Logbook' }}
                </button>
            </div>
        </main>
    </StudentShell>
</template>
