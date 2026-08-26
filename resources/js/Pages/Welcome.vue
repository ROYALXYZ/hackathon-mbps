<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    Briefcase,
    CheckCircle2,
    Clock,
    Eye,
    Mail,
    MapPin,
    RefreshCw,
    Search,
    Settings2,
    ShieldCheck,
    X,
} from 'lucide-vue-next';
import {
    APPLICATION_FORM_URL,
    VACANCY_FILTERS,
    jobVacancies,
    type JobVacancy,
    type VacancyType,
} from '@/constants/jobVacancies';

const advantages = [
    {
        icon: RefreshCw,
        title: 'Synchronize',
        description:
            'Mengintegrasikan berbagai sistem kampus Bima, Semar, dan form eksternal lainnya menjadi satu kesatuan platform terpusat.',
    },
    {
        icon: Settings2,
        title: 'Automation Digital',
        description:
            'Proses administrasi terotomatisasi sehingga mahasiswa tidak perlu lagi mengisi ulang data yang sama berulang kali.',
    },
    {
        icon: Eye,
        title: 'Transparency',
        description:
            'Transparansi penuh pada setiap tahapan, memungkinkan mahasiswa dan dosen melacak progres kapan saja.',
    },
    {
        icon: ShieldCheck,
        title: 'Validation Ease',
        description:
            'Memberikan kemudahan bagi mahasiswa dalam melakukan klaim nilai serta proses konversi SKS secara cepat dan tepat.',
    },
];

const trustStats = [
    { value: '120+', label: 'Mahasiswa Aktif' },
    { value: '8', label: 'Tahap Alur' },
    { value: '100%', label: 'Terdigitalisasi' },
];

const trackForm = useForm({ nim: '' });

const activeFilter = ref<VacancyType>('All');
const selectedJob = ref<JobVacancy | null>(null);

const filteredVacancies = computed(() =>
    activeFilter.value === 'All'
        ? jobVacancies
        : jobVacancies.filter((vacancy) => vacancy.type === activeFilter.value),
);

function trackApplication(): void {
    trackForm.get('/lacak-pengajuan');
}

function closeDetail(): void {
    selectedJob.value = null;
}

function cityOf(location: string): string {
    return location.split(',')[0];
}
</script>

<template>
    <Head title="RAMA | Platform Magang Informatika" />

    <main class="min-h-screen bg-[#fcfbff] text-slate-900">
        <nav class="relative z-50 flex items-center justify-between border-t border-violet-200 bg-white px-7 py-4 shadow-sm md:px-12">
            <Link href="/" class="flex items-center gap-3 font-bold text-violet-900">
                <img src="/asset/logo-gram.png" alt="RAMA Logo" class="h-8 w-8 object-contain" />
                RAMA
                <small class="border-l pl-3 font-normal text-slate-400">S1 Informatika Amikom</small>
            </Link>
            <div class="flex items-center gap-3 text-sm font-medium">
                <a href="#lowongan">Lowongan</a>
                <a
                    :href="APPLICATION_FORM_URL"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="rounded-full border border-violet-300 px-5 py-2 text-violet-700 transition hover:bg-violet-50"
                >
                    Buat ID Magang
                </a>
                <Link href="/masuk" class="rounded-full bg-violet-800 px-5 py-2 text-white transition hover:bg-violet-900">
                    Masuk
                </Link>
            </div>
        </nav>

        <header class="relative flex min-h-[90vh] items-center justify-center overflow-hidden bg-white px-6 py-20 text-center">
            <div class="relative z-10">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-violet-200 bg-violet-50 px-4 py-1.5 text-xs font-semibold text-violet-700 shadow-sm backdrop-blur-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-violet-500 opacity-75" />
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-violet-600" />
                    </span>
                    Platform Magang Informatika Amikom Yogyakarta
                </div>

                <h1 class="mx-auto max-w-3xl text-4xl font-extrabold tracking-tight text-slate-900 md:text-6xl md:leading-tight">
                    Konversi Magang Anda
                    <span class="relative inline-block">
                        <span class="bg-gradient-to-r from-violet-600 via-purple-600 to-fuchsia-600 bg-clip-text text-transparent">
                            Dengan Mudah
                        </span>
                        <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 300 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 9C50 4 100 2 150 4C200 6 250 8 298 5" stroke="url(#grad)" stroke-width="3" stroke-linecap="round" />
                            <defs>
                                <linearGradient id="grad" x1="0" y1="0" x2="300" y2="0">
                                    <stop stop-color="#7c3aed" />
                                    <stop offset="1" stop-color="#d946ef" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </span>
                </h1>

                <p class="mx-auto mt-6 max-w-xl text-base text-slate-600 md:text-lg">
                    Masukkan NIM untuk melacak status pengajuan Form FIK sebelum ID Magang terbit. Satu platform, semua
                    proses magang.
                </p>

                <form
                    class="mx-auto mt-8 flex max-w-2xl overflow-hidden rounded-2xl bg-white p-1.5 shadow-xl ring-1 ring-slate-200 backdrop-blur"
                    @submit.prevent="trackApplication"
                >
                    <label class="flex flex-1 items-center gap-3 px-4">
                        <Search class="shrink-0 text-slate-400" :size="18" />
                        <input
                            v-model="trackForm.nim"
                            class="w-full border-0 bg-transparent py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:ring-0"
                            placeholder="Masukkan NIM Anda... (contoh: 31.11.0001)"
                        />
                    </label>
                    <button
                        type="submit"
                        :disabled="trackForm.processing"
                        class="rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 px-7 py-2.5 text-sm font-semibold text-white shadow-md transition hover:from-violet-700 hover:to-purple-700 disabled:opacity-60"
                    >
                        Cari Status
                    </button>
                </form>
                <p v-if="trackForm.errors.nim" class="mt-2 text-sm text-red-600">{{ trackForm.errors.nim }}</p>

                <div class="mx-auto mt-10 flex max-w-md flex-wrap items-center justify-center gap-6">
                    <div v-for="stat in trustStats" :key="stat.label" class="text-center">
                        <p class="text-2xl font-extrabold text-violet-700">{{ stat.value }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ stat.label }}</p>
                    </div>
                </div>
            </div>
        </header>

        <section class="bg-white py-16">
            <div class="mx-auto max-w-7xl px-6 md:px-12">
                <div class="mb-12 text-center">
                    <h2 class="text-3xl font-bold text-slate-900">Kelebihan Sistem Kami</h2>
                    <p class="mt-4 text-slate-500">
                        Platform magang terintegrasi yang didesain untuk kemudahan dan efisiensi semua pihak.
                    </p>
                </div>

                <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                    <div v-for="advantage in advantages" :key="advantage.title" class="group flex flex-col items-center text-center">
                        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 transition-transform group-hover:scale-110 group-hover:bg-violet-600 group-hover:text-white">
                            <component :is="advantage.icon" :size="28" />
                        </div>
                        <h3 class="mb-3 text-lg font-bold text-slate-900">{{ advantage.title }}</h3>
                        <p class="text-sm leading-relaxed text-slate-500">{{ advantage.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="lowongan" class="mx-auto max-w-7xl px-6 py-14">
            <h2 class="mb-6 text-2xl font-bold text-slate-900">Find Here</h2>

            <div class="mb-8 flex flex-wrap items-center justify-between gap-3">
                <div class="flex gap-2">
                    <button
                        v-for="filter in VACANCY_FILTERS"
                        :key="filter"
                        type="button"
                        class="rounded-full border px-4 py-1.5 text-sm font-medium transition"
                        :class="
                            activeFilter === filter
                                ? 'border-violet-700 bg-violet-700 text-white'
                                : 'border-slate-200 bg-white text-slate-700 hover:border-violet-300'
                        "
                        @click="activeFilter = filter"
                    >
                        {{ filter }}
                    </button>
                </div>
                <button type="button" class="text-sm font-medium text-violet-700 hover:underline">View all results →</button>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="(job, index) in filteredVacancies"
                    :key="`${job.company}-${index}`"
                    class="flex flex-col justify-between rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:shadow-md"
                >
                    <div>
                        <div class="mb-4 flex items-start justify-between">
                            <span class="grid h-11 w-11 place-items-center rounded-full bg-violet-700 text-sm font-bold text-white">
                                {{ job.initials }}
                            </span>
                            <div class="text-right">
                                <span class="mb-1 block rounded-full bg-violet-50 px-2.5 py-0.5 text-[11px] font-medium text-violet-600">
                                    {{ job.type }}
                                </span>
                                <span
                                    class="flex items-center justify-end gap-1 text-[11px] font-semibold"
                                    :class="job.open ? 'text-green-600' : 'text-red-500'"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full" :class="job.open ? 'bg-green-500' : 'bg-red-500'" />
                                    {{ job.open ? 'Open' : 'Closed' }}
                                </span>
                            </div>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ job.title }}</h3>
                        <p class="mt-1 text-sm text-slate-400">{{ job.company }}</p>
                    </div>

                    <div class="mt-5 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-semibold text-violet-500">Duration</p>
                            <p class="flex items-center gap-1 text-sm font-bold text-slate-800">
                                <Clock :size="12" class="text-slate-400" /> 3 Months
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <button
                                type="button"
                                class="rounded-full border border-slate-200 px-4 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-violet-400 hover:text-violet-700"
                                @click="selectedJob = job"
                            >
                                View Detail
                            </button>
                            <a
                                v-if="job.open"
                                :href="APPLICATION_FORM_URL"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="rounded-full bg-violet-700 px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-violet-800"
                            >
                                Apply
                            </a>
                            <button
                                v-else
                                type="button"
                                disabled
                                class="cursor-not-allowed rounded-full bg-red-100 px-4 py-1.5 text-xs font-semibold text-red-500"
                            >
                                Closed
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div
            v-if="selectedJob"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
            @click="closeDetail"
        >
            <div class="relative max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-white shadow-2xl" @click.stop>
                <div class="sticky top-0 z-10 flex items-start justify-between rounded-t-3xl border-b border-slate-100 bg-white px-7 pb-5 pt-7">
                    <div class="flex items-center gap-4">
                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-violet-700 text-lg font-bold text-white">
                            {{ selectedJob.initials }}
                        </span>
                        <div>
                            <div class="mb-1 flex items-center gap-2">
                                <span class="rounded-full bg-violet-50 px-2.5 py-0.5 text-[11px] font-medium text-violet-600">
                                    {{ selectedJob.type }}
                                </span>
                                <span
                                    class="flex items-center gap-1 text-[11px] font-semibold"
                                    :class="selectedJob.open ? 'text-green-600' : 'text-red-500'"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full" :class="selectedJob.open ? 'bg-green-500' : 'bg-red-500'" />
                                    {{ selectedJob.open ? 'Open' : 'Closed' }}
                                </span>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900">{{ selectedJob.title }}</h2>
                            <p class="text-sm text-slate-500">{{ selectedJob.company }}</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="ml-4 shrink-0 rounded-full p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                        @click="closeDetail"
                    >
                        <X :size="20" />
                    </button>
                </div>

                <div class="space-y-6 px-7 py-6">
                    <div class="grid grid-cols-3 gap-3">
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Duration</p>
                            <p class="mt-1 flex items-center gap-1.5 text-sm font-bold text-slate-800">
                                <Clock :size="13" class="text-violet-500" /> 3 Months
                            </p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Lokasi</p>
                            <p class="mt-1 flex items-center gap-1.5 text-sm font-bold text-slate-800">
                                <MapPin :size="13" class="text-violet-500" /> {{ cityOf(selectedJob.location) }}
                            </p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Program</p>
                            <p class="mt-1 flex items-center gap-1.5 text-sm font-bold text-slate-800">
                                <Briefcase :size="13" class="text-violet-500" />
                                {{ selectedJob.type === 'Internship' ? 'Magang' : 'Studi Indep.' }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <h3 class="mb-2 text-sm font-bold text-slate-800">Tentang Posisi Ini</h3>
                        <p class="text-sm leading-relaxed text-slate-600">{{ selectedJob.description }}</p>
                    </div>

                    <div>
                        <h3 class="mb-3 text-sm font-bold text-slate-800">Yang Akan Kamu Lakukan</h3>
                        <ul class="space-y-2">
                            <li
                                v-for="(item, index) in selectedJob.responsibilities"
                                :key="index"
                                class="flex items-start gap-2.5 text-sm text-slate-600"
                            >
                                <CheckCircle2 :size="15" class="mt-0.5 shrink-0 text-violet-500" />
                                {{ item }}
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="mb-3 text-sm font-bold text-slate-800">Persyaratan</h3>
                        <ul class="space-y-2">
                            <li
                                v-for="(item, index) in selectedJob.requirements"
                                :key="index"
                                class="flex items-start gap-2.5 text-sm text-slate-600"
                            >
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-violet-400" />
                                {{ item }}
                            </li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-violet-100 bg-violet-50 p-4">
                        <h3 class="mb-2 text-sm font-bold text-slate-800">Informasi Kontak</h3>
                        <p class="mb-1 text-xs text-slate-500">Pertanyaan seputar posisi ini dapat dikirim ke:</p>
                        <a
                            :href="`mailto:${selectedJob.email}`"
                            class="flex items-center gap-2 text-sm font-semibold text-violet-700 hover:underline"
                        >
                            <Mail :size="14" /> {{ selectedJob.email }}
                        </a>
                        <p class="mt-1.5 flex items-center gap-2 text-xs text-slate-500">
                            <MapPin :size="12" /> {{ selectedJob.location }}
                        </p>
                    </div>
                </div>

                <div class="sticky bottom-0 flex items-center justify-between gap-3 rounded-b-3xl border-t border-slate-100 bg-white px-7 py-5">
                    <button
                        type="button"
                        class="rounded-full border border-slate-200 px-6 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                        @click="closeDetail"
                    >
                        Tutup
                    </button>
                    <a
                        v-if="selectedJob.open"
                        :href="APPLICATION_FORM_URL"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded-full bg-violet-700 px-8 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-800"
                    >
                        Apply Sekarang →
                    </a>
                    <span v-else class="cursor-not-allowed rounded-full bg-slate-100 px-8 py-2.5 text-sm font-semibold text-slate-400">
                        Pendaftaran Ditutup
                    </span>
                </div>
            </div>
        </div>
    </main>
</template>
