<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

withDefaults(
    defineProps<{
        href: string;
        active?: boolean;
        as?: 'link' | 'button';
    }>(),
    { as: 'link', active: false },
);
</script>

<template>
    <Link
        v-if="as === 'link'"
        :href="href"
        class="block w-full border-s-4 ps-3 pe-4 py-2 text-start text-base font-medium transition"
        :class="
            active
                ? 'border-indigo-400 bg-indigo-50 text-indigo-700'
                : 'border-transparent text-gray-600 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-800'
        "
    >
        <slot />
    </Link>
    <button
        v-else
        type="button"
        class="block w-full border-s-4 border-transparent ps-3 pe-4 py-2 text-start text-base font-medium text-gray-600 transition hover:border-gray-300 hover:bg-gray-50 hover:text-gray-800"
    >
        <slot />
    </button>
</template>
