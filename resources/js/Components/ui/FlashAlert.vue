<script setup lang="ts">
import { useFlashMessage } from '@/composables/useFlashMessage';

const { message, isError, isVisible } = useFlashMessage();
</script>

<template>
    <p
        v-if="isVisible"
        role="status"
        class="rounded-xl px-4 py-3 text-sm font-semibold"
        :class="isError ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700'"
    >
        {{ message }}
    </p>
</template>
