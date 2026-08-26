<script setup lang="ts">
import CanvasDots from '@/Components/CanvasDots.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { ref } from 'vue';

const REGISTRATION_URL =
    'https://docs.google.com/forms/d/e/1FAIpQLSdYrZkBFmIvKtDYpFpfJOrDUziBsuzo3TAG5bgoJk-oiGRugQ/viewform';

const usePassword = ref(false);

const form = useForm({ nim: '31.11.0001', id_magang: 'FIK0000011', password: '' });

function login(): void {
    if (!usePassword.value) {
        form.transform((data) => ({ nim: data.nim, id_magang: data.id_magang })).post('/masuk/mahasiswa');
    } else {
        form.transform((data) => ({ nim: data.nim, password: data.password })).post('/masuk/mahasiswa');
    }
}
</script>

<template>
    <Head title="Masuk Mahasiswa | RAMA" />

    <main class="relative grid min-h-screen overflow-hidden bg-[linear-gradient(135deg,#062b62,#046b79)] md:grid-cols-2">
        <div class="pointer-events-auto absolute inset-0 z-0">
            <CanvasDots />
            <div
                class="absolute left-1/2 top-1/2 z-0 h-[40rem] w-[40rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-cyan-400/20 blur-[100px] mix-blend-screen"
            />
        </div>

        <aside class="relative hidden place-items-center overflow-hidden bg-violet-950 p-12 text-white md:grid">
            <div class="absolute inset-0 z-0">
                <img
                    src="/asset/gedung-amikom.jpg"
                    alt="Gedung Amikom"
                    class="h-full w-full object-cover opacity-30 mix-blend-luminosity"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-violet-950 via-violet-950/80 to-transparent" />
                <div class="absolute inset-0 bg-violet-900/30 mix-blend-multiply" />
            </div>

            <div class="relative z-10">
                <img src="/asset/logo-gram.png" alt="RAMA Logo" class="h-20 w-20 object-contain drop-shadow-lg" />
                <h1 class="mt-5 text-5xl font-bold drop-shadow-md">RAMA</h1>
                <p class="mt-3 text-violet-200 drop-shadow">Satu perjalanan magang. Satu status yang jelas.</p>
            </div>
        </aside>

        <section class="relative z-10 grid place-items-center p-6">
            <div class="w-full max-w-md">
                <Link
                    href="/masuk"
                    class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-white/70 transition hover:text-white"
                >
                    <ArrowLeft :size="15" /> Kembali
                </Link>

                <form class="w-full max-w-md rounded-3xl bg-white p-8 shadow-2xl" @submit.prevent="login">
                    <h2 class="text-2xl font-bold text-violet-900">Masuk sebagai Mahasiswa</h2>
                    <p class="mt-1 text-sm text-slate-500">Gunakan NIM dan ID Magang dari FIK.</p>

                    <label class="mt-7 block text-sm font-semibold">
                        NIM
                        <input v-model="form.nim" class="mt-2 w-full rounded-xl border p-3" />
                    </label>

                    <template v-if="!usePassword">
                        <label class="mt-4 block text-sm font-semibold">
                            ID Magang
                            <input v-model="form.id_magang" class="mt-2 w-full rounded-xl border p-3" />
                        </label>
                    </template>

                    <template v-else>
                        <label class="mt-4 block text-sm font-semibold">
                            Password
                            <input v-model="form.password" type="password" class="mt-2 w-full rounded-xl border p-3" placeholder="Masukkan password" />
                        </label>
                    </template>

                    <p v-if="form.errors.nim || form.errors.password" class="mt-3 text-sm text-red-600">
                        {{ form.errors.nim || form.errors.password }}
                    </p>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="mt-6 w-full rounded-xl bg-violet-800 py-3 font-semibold text-white transition hover:bg-violet-900 disabled:opacity-60"
                    >
                        Masuk sebagai Mahasiswa
                    </button>

                    <div class="mt-4 text-center">
                        <button
                            type="button"
                            class="text-sm font-medium text-violet-700 hover:underline"
                            @click="usePassword = !usePassword"
                        >
                            {{ usePassword ? 'Gunakan ID Magang' : 'Sudah aktivasi? Login dengan password' }}
                        </button>
                    </div>

                    <div class="mt-5 space-y-2 text-center text-sm">
                        <p class="text-slate-500">
                            Belum punya ID Magang?
                            <a
                                :href="REGISTRATION_URL"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="font-semibold text-violet-700 hover:underline"
                            >
                                Daftar di sini →
                            </a>
                        </p>
                        <p class="text-slate-500">
                            ID belum terbit?
                            <Link href="/#lowongan" class="font-semibold text-violet-700 hover:underline">
                                Lacak status pengajuan
                            </Link>
                        </p>
                    </div>
                </form>
            </div>
        </section>
    </main>
</template>
