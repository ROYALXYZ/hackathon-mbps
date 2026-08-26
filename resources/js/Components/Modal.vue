<script setup lang="ts">
import { computed, onUnmounted, ref, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        show: boolean;
        maxWidth?: 'sm' | 'md' | 'lg' | 'xl' | '2xl';
        closeable?: boolean;
    }>(),
    { closeable: true },
);

const emit = defineEmits<{ close: [] }>();

const maxWidthClass = computed(() => ({
    sm: 'sm:max-w-sm',
    md: 'sm:max-w-md',
    lg: 'sm:max-w-lg',
    xl: 'sm:max-w-xl',
    '2xl': 'sm:max-w-2xl',
})[props.maxWidth ?? '2xl']);

function closeOnEscape(event: KeyboardEvent): void {
    if (event.key === 'Escape' && props.closeable) {
        emit('close');
    }
}

watch(
    () => props.show,
    (visible) => {
        if (visible) {
            document.body.style.overflow = 'hidden';
            document.addEventListener('keydown', closeOnEscape);
        } else {
            document.body.style.overflow = '';
            document.removeEventListener('keydown', closeOnEscape);
        }
    },
);

onUnmounted(() => {
    document.body.style.overflow = '';
    document.removeEventListener('keydown', closeOnEscape);
});
</script>

<template>
    <Teleport to="body">
        <Transition leave-active-class="duration-200">
            <div v-show="show" class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0">
                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0"
                    leave-active-class="ease-in duration-200"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-show="show"
                        class="fixed inset-0 transform transition-all"
                        @click="closeable && emit('close')"
                    >
                        <div class="absolute inset-0 bg-gray-500 opacity-75" />
                    </div>
                </Transition>

                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    leave-active-class="ease-in duration-200"
                    leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                >
                    <div
                        v-show="show"
                        class="mb-6 transform overflow-hidden rounded-lg bg-white shadow-xl transition-all sm:mx-auto sm:w-full"
                        :class="maxWidthClass"
                    >
                        <slot v-if="show" />
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>
