<script setup lang="ts">
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps<{
    href: string;
    label?: string;
    fikStatus?: string;
}>();

const POST_ENDPOINTS = ['/mahasiswa/penilaian-mitra/request', '/mahasiswa/fik/dpl/resend'];
const FIK_FORM_PREFIX = '/mahasiswa/fik/';
const FIK_DOCUMENT_PATH = '/mahasiswa/fik/document';

const actionType = computed(() => {
    if (POST_ENDPOINTS.includes(props.href)) return 'post';
    if (props.href === FIK_DOCUMENT_PATH) return 'link';
    if (props.href.startsWith(FIK_FORM_PREFIX)) return 'fik-form';
    return 'link';
});

function openFikForm(): void {
    window.location.assign(props.href);
}
</script>

<template>
    <button
        v-if="actionType === 'post'"
        type="button"
        class="mt-4 inline-flex items-center gap-2 rounded-lg bg-violet-800 px-4 py-2 text-sm font-bold text-white"
        @click="router.post(href)"
    >
        {{ label }}
    </button>

    <button
        v-else-if="actionType === 'fik-form' && fikStatus !== 'Surat dikirim ke Mitra'"
        type="button"
        class="mt-4 inline-flex items-center gap-2 rounded-lg bg-violet-800 px-4 py-2 text-sm font-bold text-white"
        @click="openFikForm"
    >
        Buka Form FIK
    </button>

    <Link
        v-else-if="actionType === 'link'"
        :href="href"
        class="mt-4 inline-block rounded-lg bg-violet-800 px-4 py-2 text-sm font-bold text-white"
    >
        {{ label ?? 'Buka Form / Audit Status' }}
    </Link>
</template>
