<script setup lang="ts">
defineProps<{ label: string; value: string }>();
</script>

<template>
    <div class="rounded-xl bg-[#F9F5FF] p-3">
        <p class="text-[10px] text-slate-500">{{ label }}</p>
        <p class="mt-1 text-xs font-semibold text-slate-800">{{ value }}</p>
    </div>
</template>
