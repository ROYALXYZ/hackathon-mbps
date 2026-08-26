<script setup lang="ts">
import FlashAlert from '@/Components/ui/FlashAlert.vue';
import StudentShell from '@/Layouts/StudentShell.vue';
import { computed } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';

interface Course {
    id: number;
    code: string;
    name: string;
    credits: number;
    outcomes: Array<{ id: number; position: number; description: string }>;
}

interface ConversionItem {
    course_id: string;
    outcome_ids: number[];
    activity: string;
    objective: string;
    hours: string;
}

interface Props {
    internship: { student_name: string; id_magang: string };
    courses: Course[];
    proposal?: {
        status: string;
        items: Array<{
            course_id: number;
            outcome_ids: number[];
            activity: string;
            objective: string;
            hours: number;
        }>;
    };
    approvedProposal?: {
        conversion_rows?: Array<{
            course_id: number;
            outcome_ids: number[];
            activity: string;
            hours: number;
        }>;
    };
}

const props = defineProps<Props>();

const MAX_CREDITS = 20;
const HOURS_PER_CREDIT = 45;

function blankItem(): ConversionItem {
    return { course_id: '', outcome_ids: [], activity: '', objective: '', hours: '' };
}

function initialItems(): ConversionItem[] {
    const source = props.proposal?.items?.length
        ? props.proposal.items.map((item) => ({ ...item, objective: item.objective ?? '' }))
        : props.approvedProposal?.conversion_rows?.map((item) => ({ ...item, objective: '' }));

    return (
        source?.map((item) => ({
            ...item,
            course_id: String(item.course_id),
            hours: String(item.hours),
        })) ?? [blankItem()]
    );
}

const form = useForm({
    action: 'draft',
    items: initialItems() as ConversionItem[],
});

const isLocked = computed(
    () => props.proposal?.status === 'submitted' || props.proposal?.status === 'approved',
);

const totalCredits = computed(() =>
    props.courses
        .filter((course) => form.items.some((item) => Number(item.course_id) === course.id))
        .reduce((sum, course) => sum + course.credits, 0),
);

function courseById(courseId: string): Course | undefined {
    return props.courses.find((course) => course.id === Number(courseId));
}

function minimumHours(course: Course): number {
    return course.credits * HOURS_PER_CREDIT;
}

function updateItem(index: number, patch: Partial<ConversionItem>): void {
    form.items = form.items.map((item, i) => (i === index ? { ...item, ...patch } : item));
}

function toggleOutcome(itemIndex: number, outcomeId: number, checked: boolean): void {
    const item = form.items[itemIndex];
    const nextOutcomeIds = checked
        ? [...item.outcome_ids, outcomeId]
        : item.outcome_ids.filter((id) => id !== outcomeId);

    updateItem(itemIndex, { outcome_ids: nextOutcomeIds });
}

function submit(action: 'draft' | 'submit'): void {
    form.transform((payload) => ({ ...payload, action })).post('/mahasiswa/konversi');
}

function resendEmail(): void {
    router.post('/mahasiswa/konversi/resend');
}
</script>

<template>
    <Head title="Usulan Konversi | RAMA" />
    <StudentShell :student-name="internship.student_name" :nim="internship.id_magang">
        <main class="min-h-screen p-6 md:p-10">
            <div class="mx-auto max-w-4xl">
                <Link href="/mahasiswa/onboarding" class="text-sm font-semibold text-violet-700">← Onboarding</Link>
                <h1 class="mt-4 text-3xl font-bold text-violet-950">Usulan Konversi OBE</h1>
                <p class="mt-2 text-slate-600">
                    {{ internship.id_magang }} · MK, CPMK, dan jam mengikuti proposal yang sudah disetujui Prodi.
                </p>

                <div
                    class="mt-5 rounded-xl p-4 text-sm font-bold"
                    :class="totalCredits > MAX_CREDITS ? 'bg-red-100 text-red-700' : 'bg-violet-100 text-violet-800'"
                >
                    Total usulan: {{ totalCredits }}/20 SKS {{ totalCredits > MAX_CREDITS ? '· Maksimal 20 SKS' : '' }}
                </div>

                <FlashAlert class="mt-4" />

                <form class="mt-6 space-y-5" @submit.prevent="submit('submit')">
                    <section v-for="(item, index) in form.items" :key="index" class="rounded-3xl bg-white p-6 shadow-sm">
                        <h2 class="font-bold">Usulan MK {{ index + 1 }}</h2>

                        <label class="mt-4 block text-sm font-semibold">
                            Mata Kuliah
                            <select :value="item.course_id" disabled class="mt-1 w-full rounded-xl border bg-slate-100 p-3">
                                <option value="">Pilih mata kuliah</option>
                                <option v-for="course in courses" :key="course.id" :value="String(course.id)">
                                    {{ course.code }} · {{ course.name }} ({{ course.credits }} SKS)
                                </option>
                            </select>
                        </label>

                        <fieldset v-if="courseById(item.course_id)" class="mt-4">
                            <legend class="text-sm font-semibold">CPMK yang diklaim</legend>
                            <div class="mt-2 space-y-2">
                                <label
                                    v-for="outcome in courseById(item.course_id)!.outcomes"
                                    :key="outcome.id"
                                    class="flex gap-2 rounded-xl bg-violet-50 p-3 text-sm"
                                >
                                    <input
                                        type="checkbox"
                                        disabled
                                        :checked="item.outcome_ids.includes(outcome.id)"
                                        @change="
                                            toggleOutcome(
                                                index,
                                                outcome.id,
                                                ($event.target as HTMLInputElement).checked,
                                            )
                                        "
                                    />
                                    <span>CPMK {{ outcome.position }}: {{ outcome.description }}</span>
                                </label>
                            </div>
                        </fieldset>

                        <label class="mt-4 block text-sm font-semibold">
                            Aktivitas Magang
                            <textarea
                                :value="item.activity"
                                :readonly="isLocked"
                                class="mt-1 min-h-24 w-full rounded-xl border p-3"
                                :class="{ 'bg-slate-100': isLocked }"
                                @input="
                                    updateItem(index, { activity: ($event.target as HTMLTextAreaElement).value })
                                "
                            />
                        </label>

                        <label class="mt-4 block text-sm font-semibold">
                            Objective / Alasan Kesesuaian
                            <textarea
                                :value="item.objective"
                                :readonly="isLocked"
                                class="mt-1 min-h-24 w-full rounded-xl border p-3"
                                :class="{ 'bg-slate-100': isLocked }"
                                @input="
                                    updateItem(index, { objective: ($event.target as HTMLTextAreaElement).value })
                                "
                            />
                        </label>

                        <label class="mt-4 block text-sm font-semibold">
                            Durasi (jam)
                            <input :value="item.hours" readonly class="mt-1 w-full rounded-xl border bg-slate-100 p-3" />
                        </label>

                        <p
                            v-if="
                                courseById(item.course_id) &&
                                Number(item.hours) > 0 &&
                                Number(item.hours) < minimumHours(courseById(item.course_id)!)
                            "
                            class="mt-2 text-sm font-semibold text-amber-700"
                        >
                            Peringatan: rekomendasi minimal {{ minimumHours(courseById(item.course_id)!) }} jam (45 jam ×
                            {{ courseById(item.course_id)!.credits }} SKS).
                        </p>
                    </section>

                    <p v-if="Object.keys(form.errors).length > 0" class="text-sm text-red-600">
                        Lengkapi seluruh MK, CPMK, aktivitas, alasan, dan durasi.
                    </p>

                    <div class="flex justify-end gap-3">
                        <template v-if="isLocked">
                            <p class="rounded-xl bg-emerald-50 px-5 py-3 font-bold text-emerald-700">
                                {{
                                    proposal?.status === 'approved'
                                        ? 'Usulan disetujui'
                                        : 'Usulan sudah dikirim · Menunggu review DPL'
                                }}
                            </p>
                            <button
                                type="button"
                                class="rounded-xl border border-violet-300 px-5 py-3 font-bold text-violet-800"
                                @click="resendEmail"
                            >
                                Kirim ulang ke DPL
                            </button>
                        </template>
                        <template v-else>
                            <button type="button" class="rounded-xl border px-5 py-3 font-bold" @click="submit('draft')">
                                Simpan Draft
                            </button>
                            <button
                                type="submit"
                                class="rounded-xl bg-violet-800 px-5 py-3 font-bold text-white"
                                :disabled="form.processing || totalCredits > MAX_CREDITS"
                            >
                                Ajukan ke DPL
                            </button>
                        </template>
                    </div>
                </form>
            </div>
        </main>
    </StudentShell>
</template>
