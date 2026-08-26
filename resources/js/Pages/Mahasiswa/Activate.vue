<script setup lang="ts">
import CanvasDots from '@/Components/CanvasDots.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2 } from 'lucide-vue-next';

const props = defineProps<{
    internship: {
        id: number;
        nim: string;
        student_name: string;
        student_email: string;
        id_magang: string;
    };
    token: string;
}>();

const form = useForm({
    password: '',
    password_confirmation: '',
});

function submit(): void {
    form.post(`/aktivasi/${props.internship.id}/${props.token}`);
}
</script>

<template>
    <Head title="Aktivasi Akun | RAMA" />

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
                    href="/lacak-pengajuan"
                    class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-white/70 transition hover:text-white"
                >
                    <ArrowLeft :size="15" /> Kembali ke Lacak Pengajuan
                </Link>

                <form class="w-full max-w-md rounded-3xl bg-white p-8 shadow-2xl" @submit.prevent="submit">
                    <div class="flex items-center gap-3">
                        <CheckCircle2 class="text-emerald-500" :size="28" />
                        <div>
                            <h2 class="text-2xl font-bold text-violet-900">Buat Password</h2>
                            <p class="text-sm text-slate-500">Aktivasi akun Anda</p>
                        </div>
                    </div>

                    <div class="mt-6 rounded-xl bg-slate-50 p-4 text-sm">
                        <p><span class="text-slate-500">NIM:</span> <strong>{{ internship.nim }}</strong></p>
                        <p><span class="text-slate-500">Nama:</span> <strong>{{ internship.student_name }}</strong></p>
                        <p><span class="text-slate-500">ID Magang:</span> <strong>{{ internship.id_magang }}</strong></p>
                    </div>

                    <label class="mt-6 block text-sm font-semibold">
                        Password Baru
                        <input
                            v-model="form.password"
                            type="password"
                            class="mt-2 w-full rounded-xl border p-3"
                            placeholder="Minimal 8 karakter"
                            required
                        />
                    </label>

                    <label class="mt-4 block text-sm font-semibold">
                        Konfirmasi Password
                        <input
                            v-model="form.password_confirmation"
                            type="password"
                            class="mt-2 w-full rounded-xl border p-3"
                            placeholder="Ulangi password"
                            required
                        />
                    </label>

                    <p v-if="form.errors.password" class="mt-3 text-sm text-red-600">{{ form.errors.password }}</p>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="mt-6 w-full rounded-xl bg-violet-800 py-3 font-semibold text-white transition hover:bg-violet-900 disabled:opacity-60"
                    >
                        {{ form.processing ? 'Mengaktifkan...' : 'Aktivasi & Login' }}
                    </button>
                </form>
            </div>
        </section>
    </main>
</template>
