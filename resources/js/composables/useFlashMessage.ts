import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { FlashMessage } from '@/types';

export function useFlashMessage() {
    const page = usePage();

    const flash = computed<FlashMessage>(
        () => (page.props.flash ?? {}) as FlashMessage,
    );

    const message = computed(() => flash.value.error ?? flash.value.success);
    const isError = computed(() => Boolean(flash.value.error));
    const isVisible = computed(() => Boolean(message.value));

    return { flash, message, isError, isVisible };
}
