<script setup lang="ts">
import { CheckCircle2, CircleDot } from 'lucide-vue-next';
import type { StepState } from '@/constants/onboarding';

defineProps<{ state?: StepState }>();
</script>

<template>
    <CheckCircle2 v-if="state === 'done'" class="shrink-0 text-emerald-500" />
    <CircleDot
        v-else
        class="shrink-0"
        :class="state === 'audit' || state === 'revision' ? 'text-amber-500' : 'text-violet-600'"
    />
</template>
