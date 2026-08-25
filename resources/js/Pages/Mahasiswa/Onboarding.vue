<script setup lang="ts">
import StepAction from '@/Components/onboarding/StepAction.vue';
import StepStateBadge from '@/Components/onboarding/StepStateBadge.vue';
import StepStatusIcon from '@/Components/onboarding/StepStatusIcon.vue';
import FlashAlert from '@/Components/ui/FlashAlert.vue';
import { buildOnboardingGroups } from '@/constants/onboarding';
import StudentShell from '@/Layouts/StudentShell.vue';
import { computed, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { CheckCircle2, ChevronRight } from 'lucide-vue-next';

interface Props {
    internship: {
        student_name: string;
        nim: string;
        id_magang: string;
        company_name: string;
        dpl_name?: string;
    };
    proposal?: { status: string; review_note?: string; submitted_at?: string } | null;
    conversionProposal?: { status: string; review_note?: string } | null;
    workflowForms: Record<string, string>;
    workflowFormDetails: Record<string, { status: string; data?: Record<string, string> }>;
    workflowEvents: Record<string, { status: string; actor?: string; note?: string; occurred_at?: string }>;
    fikStatuses: Record<string, string>;
}

const props = defineProps<Props>();

const groups = computed(() =>
    buildOnboardingGroups({
        internship: props.internship,
        proposal: props.proposal,
        conversionProposal: props.conversionProposal,
        workflowForms: props.workflowForms,
        workflowEvents: props.workflowEvents,
        fikStatuses: props.fikStatuses,
    }),
);
const activeStage = ref(resolveInitialStage());

function resolveInitialStage(): number {
    const coverLetterStatus = props.fikStatuses.pengantar ?? 'ID diterima';
    const defaultStage = coverLetterStatus === 'ID diterima' ? 1 : 2;
    const requestedStage = Number(new URLSearchParams(window.location.search).get('stage'));

    return Number.isInteger(requestedStage) && requestedStage >= 0 && requestedStage <= 7
        ? requestedStage
        : defaultStage;
}

const activeGroup = computed(() => groups.value[activeStage.value]);

function completedStepCount(groupIndex: number): number {
    return groups.value[groupIndex].steps.filter((step) => step.state === 'done').length;
}

function isGroupComplete(groupIndex: number): boolean {
    return completedStepCount(groupIndex) === groups.value[groupIndex].steps.length;
}

function selectStage(stage: number): void {
    const url = new URL(window.location.href);
    url.searchParams.set('stage', String(stage));
    window.history.replaceState({}, '', url);
    activeStage.value = stage;
}

function resetProgress(): void {
    if (window.confirm('Reset seluruh progress onboarding demo? Data master mahasiswa tetap aman.')) {
        router.post('/mahasiswa/onboarding/reset');
    }
}
</script>

<template>
    <Head title="Onboarding | RAMA" />
    <StudentShell :student-name="internship.student_name" :nim="internship.id_magang">
        <header class="border-b bg-white px-6 py-6">
            <p class="text-sm text-slate-500">Onboarding Bertahap</p>
            <h1 class="text-2xl font-bold text-violet-900">Detail Tahap Proses</h1>
            <button
                type="button"
                class="mt-4 rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-700 hover:bg-red-50"
                @click="resetProgress"
            >
                Reset Progress Demo
            </button>
        </header>

        <FlashAlert class="mx-6 mt-4" />

        <div class="lg:grid lg:grid-cols-[270px_1fr]">
            <aside class="border-r bg-white p-4">
                <div class="space-y-1">
                    <button
                        v-for="(group, index) in groups"
                        :key="group.title"
                        type="button"
                        class="flex w-full items-center gap-3 rounded-xl p-3 text-left"
                        :class="index === activeStage ? 'bg-violet-100 text-violet-900' : 'text-slate-600'"
                        @click="selectStage(index)"
                    >
                        <span
                            class="grid h-7 w-7 place-items-center rounded-full"
                            :class="
                                isGroupComplete(index)
                                    ? 'bg-emerald-500 text-white'
                                    : index === activeStage
                                      ? 'bg-violet-700 text-white'
                                      : 'bg-slate-100'
                            "
                        >
                            <CheckCircle2 v-if="isGroupComplete(index)" :size="15" />
                            <template v-else>{{ index + 1 }}</template>
                        </span>
                        <span class="flex-1">
                            <b class="block text-sm">{{ group.title }}</b>
                            <small>
                                {{
                                    isGroupComplete(index)
                                        ? 'Selesai'
                                        : `${completedStepCount(index)}/${group.steps.length} sub-tahap selesai`
                                }}
                            </small>
                        </span>
                        <ChevronRight :size="14" />
                    </button>
                </div>
            </aside>

            <main class="bg-[#faf7ff] p-6 md:p-10">
                <div class="mx-auto max-w-3xl">
                    <h2 class="text-3xl font-bold text-violet-950">{{ activeGroup.title }}</h2>

                    <div class="mt-8 space-y-4">
                        <article
                            v-for="step in activeGroup.steps"
                            :key="step.number"
                            class="rounded-2xl border border-emerald-100 bg-white p-5"
                        >
                            <div class="flex gap-4">
                                <StepStatusIcon :state="step.state" />
                                <div class="flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <h3 class="font-bold">{{ step.number }}. {{ step.title }}</h3>
                                        <StepStateBadge :state="step.state" />
                                    </div>
                                    <p class="mt-1 text-sm leading-6 text-slate-600">{{ step.description }}</p>

                                    <div v-if="step.state === 'done' && step.detail" class="mt-4 space-y-2">
                                        <div
                                            v-for="[label, value] in step.detail"
                                            :key="label"
                                            class="flex justify-between gap-4 rounded-xl border border-emerald-100 bg-emerald-50/60 px-3 py-2 text-sm"
                                        >
                                            <span class="text-slate-600">{{ label }}</span>
                                            <strong class="text-right text-slate-900">{{ value }}</strong>
                                        </div>
                                    </div>

                                    <StepAction
                                        v-if="step.href"
                                        :href="step.href"
                                        :label="step.actionLabel"
                                        :fik-status="step.fikStatus"
                                    />
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </main>
        </div>
    </StudentShell>
</template>
