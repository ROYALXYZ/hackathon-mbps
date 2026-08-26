<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, type FunctionalComponent } from 'vue';

interface NavItem {
    href: string;
    label: string;
    icon: FunctionalComponent;
    exact?: boolean;
}

const props = defineProps<{
    brandSubtitle: string;
    brandHref: string;
    navItems: NavItem[];
    ariaLabel?: string;
    showLogos?: boolean;
    wide?: boolean;
}>();

const emit = defineEmits<{ logout: [] }>();

const page = usePage();

const asideWidthClass = computed(() => (props.wide ? 'lg:w-60' : 'lg:w-56'));
const navSpacingClass = computed(() => (props.wide ? 'lg:space-y-1' : 'lg:space-y-0.5'));

function isActive(item: NavItem): boolean {
    return item.exact ? page.url === item.href : page.url.startsWith(item.href);
}
</script>

<template>
    <div class="min-h-screen bg-[#F9F5FF] lg:flex">
        <aside
            class="flex w-full flex-col bg-[#4A1A60] text-white lg:sticky lg:top-0 lg:h-screen lg:shrink-0"
            :class="asideWidthClass"
        >
            <div class="border-b border-white/10 px-5 pb-5 pt-7 lg:py-6">
                <Link :href="brandHref" class="flex items-center justify-between gap-2">
                    <span>
                        <b class="block text-sm leading-none text-white">RAMA</b>
                        <small class="mt-1 block text-[9px] uppercase tracking-[.16em] text-white/45">
                            {{ brandSubtitle }}
                        </small>
                    </span>
                    <span v-if="showLogos" class="flex items-center gap-1.5">
                        <img src="/asset/logo-gram.png" alt="Logo Gram" class="h-8 w-8 object-contain" />
                        <img src="/asset/logo-iif.png" alt="Logo IIF" class="h-8 w-auto object-contain" />
                    </span>
                </Link>
            </div>

            <nav
                :aria-label="ariaLabel"
                class="flex gap-1 overflow-x-auto px-2.5 py-4 lg:block lg:p-3"
                :class="navSpacingClass"
            >
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    class="flex shrink-0 items-center gap-2.5 rounded-lg px-3 py-2.5 text-xs font-medium transition-colors"
                    :class="
                        isActive(item)
                            ? 'bg-[#702B8C] text-white'
                            : 'text-white/60 hover:bg-[#702B8C]/60 hover:text-white'
                    "
                >
                    <component :is="item.icon" :size="15" />
                    {{ item.label }}
                </Link>
            </nav>

            <div class="mt-auto border-t border-white/10 px-2.5 pb-5 pt-4 lg:p-3">
                <slot name="footer" />
                <button
                    type="button"
                    class="mt-1 flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-xs text-white/50 hover:bg-[#702B8C]/60 hover:text-white"
                    @click="emit('logout')"
                >
                    Keluar
                </button>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <slot />
        </div>
    </div>
</template>
