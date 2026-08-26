<script setup lang="ts">
defineProps<{ value: string; tone?: 'violet' | 'neutral' }>();
</script>

<template>
    <span
        class="w-fit rounded-full border px-2.5 py-1 text-[10px] font-semibold"
        :class="
            tone === 'violet'
                ? 'border-violet-100 bg-violet-50 text-violet-800'
                : 'border-slate-200 bg-slate-50 text-slate-600'
        "
    >
        <slot>{{ value }}</slot>
    </span>
</template>
