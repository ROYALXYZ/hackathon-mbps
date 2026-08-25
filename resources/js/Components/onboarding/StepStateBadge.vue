<script setup lang="ts">
import { computed } from 'vue';
import type { StepState } from '@/constants/onboarding';

const props = defineProps<{ state?: StepState }>();

const label = computed(() => {
    switch (props.state) {
        case 'done':
            return 'Selesai';
        case 'audit':
            return 'Diaudit';
        case 'revision':
            return 'Revisi';
        default:
            return 'Aktif';
    }
});
</script>

<template>
    <span
        class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700"
    >
        ◉ {{ label }}
    </span>
</template>
