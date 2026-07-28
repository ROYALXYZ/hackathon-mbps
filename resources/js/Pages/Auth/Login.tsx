import { Head, Link, useForm } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import { FormEventHandler } from 'react';
import CanvasDots from '@/Components/CanvasDots';

export default function Login({
    status,
    canResetPassword,
}: {
    status?: string;
    canResetPassword: boolean;
}) {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false as boolean,
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();

        post(route('login'), {
            onFinish: () => reset('password'),
        });
    };

    return <>
        <Head title="Masuk Admin Prodi / Kaprodi | RAMA" />
        <main className="relative grid min-h-screen bg-[linear-gradient(135deg,#062b62,#046b79)] md:grid-cols-2 overflow-hidden">
            {/* Interactive Canvas Dots Background */}
            <div className="pointer-events-auto absolute inset-0 z-0">
                <CanvasDots />
                <div className="absolute left-1/2 top-1/2 z-0 h-[40rem] w-[40rem] pointer-events-none -translate-x-1/2 -translate-y-1/2 rounded-full bg-cyan-400/20 blur-[100px] mix-blend-screen"></div>
            </div>
            {/* Panel kiri */}
            <aside className="relative hidden place-items-center bg-violet-950 p-12 text-white md:grid overflow-hidden">
                {/* Background Image dengan Overlay */}
                <div className="absolute inset-0 z-0">
                    <img 
                        src="/asset/gedung-amikom.jpg" 
                        alt="Gedung Amikom" 
                        className="h-full w-full object-cover opacity-30 mix-blend-luminosity" 
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-violet-950 via-violet-950/80 to-transparent" />
                    <div className="absolute inset-0 bg-violet-900/30 mix-blend-multiply" />
                </div>

                <div className="relative z-10">
                    <img src="/asset/logo-gram.png" alt="RAMA Logo" className="h-20 w-20 object-contain drop-shadow-lg"/>
                    <h1 className="mt-5 text-5xl font-bold drop-shadow-md">RAMA</h1>
                    <p className="mt-3 text-violet-200 drop-shadow">Satu perjalanan magang. Satu status yang jelas.</p>
                </div>
            </aside>

            {/* Panel kanan — form */}
            <section className="relative z-10 grid place-items-center p-6">
                <div className="w-full max-w-md">
                    {/* Tombol kembali */}
                    <Link
                        href="/masuk"
                        className="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-white/70 hover:text-white transition"
                    >
                        <ArrowLeft size={15}/> Kembali
                    </Link>

                    <form
                        onSubmit={submit}
                        className="w-full max-w-md rounded-3xl bg-white p-8 shadow-2xl"
                    >
                        <h2 className="text-2xl font-bold text-violet-900">Masuk sebagai Admin Prodi / Kaprodi</h2>
                        <p className="mt-1 text-sm text-slate-500">Gunakan Email dan Password untuk masuk.</p>

                        {status && (
                            <div className="mt-4 text-sm font-medium text-green-600">
                                {status}
                            </div>
                        )}

                        <label className="mt-7 block text-sm font-semibold">
                            Email
                            <input
                                type="email"
                                value={data.email}
                                onChange={e => setData('email', e.target.value)}
                                className="mt-2 w-full rounded-xl border p-3"
                                autoComplete="username"
                                autoFocus
                            />
                        </label>
                        {errors.email && <p className="mt-1 text-sm text-red-600">{errors.email}</p>}

                        <label className="mt-4 block text-sm font-semibold">
                            Password
                            <input
                                type="password"
                                value={data.password}
                                onChange={e => setData('password', e.target.value)}
                                className="mt-2 w-full rounded-xl border p-3"
                                autoComplete="current-password"
                            />
                        </label>
                        {errors.password && <p className="mt-1 text-sm text-red-600">{errors.password}</p>}

                        <div className="mt-4 block">
                            <label className="flex items-center">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    checked={data.remember}
                                    onChange={(e) => setData('remember', e.target.checked)}
                                    className="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                />
                                <span className="ms-2 text-sm text-gray-600">
                                    Ingat saya
                                </span>
                            </label>
                        </div>

                        <button
                            disabled={processing}
                            className="mt-6 w-full rounded-xl bg-violet-800 py-3 font-semibold text-white hover:bg-violet-900 transition disabled:opacity-60"
                        >
                            Masuk
                        </button>

                        <div className="mt-5 space-y-2 text-center text-sm">
                            {canResetPassword && (
                                <Link
                                    href={route('password.request')}
                                    className="font-semibold text-violet-700 hover:underline"
                                >
                                    Lupa password Anda?
                                </Link>
                            )}
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </>;
}
