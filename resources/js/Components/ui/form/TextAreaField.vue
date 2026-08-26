<script setup lang="ts">
defineProps<{ label: string; modelValue: string }>();

const emit = defineEmits<{ 'update:modelValue': [value: string] }>();

function onInput(event: Event): void {
    emit('update:modelValue', (event.target as HTMLTextAreaElement).value);
}
</script>

<template>
    <label class="mt-4 block text-sm font-bold">
        {{ label }}
        <textarea
            :value="modelValue"
            class="mt-1 min-h-20 w-full rounded-xl border p-3"
            v-bind="$attrs"
            @input="onInput"
        />
    </label>
</template>
