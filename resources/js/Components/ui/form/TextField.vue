<script setup lang="ts">
defineProps<{ label: string; modelValue: string }>();

const emit = defineEmits<{ 'update:modelValue': [value: string] }>();

function onInput(event: Event): void {
    emit('update:modelValue', (event.target as HTMLInputElement).value);
}
</script>

<template>
    <label class="text-sm font-bold">
        {{ label }}
        <input
            :value="modelValue"
            class="mt-1 w-full rounded-xl border p-3"
            v-bind="$attrs"
            @input="onInput"
        />
    </label>
</template>
