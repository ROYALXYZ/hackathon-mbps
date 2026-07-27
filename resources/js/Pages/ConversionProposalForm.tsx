import { Head, Link, router, useForm } from "@inertiajs/react";
import StudentShell from "@/Layouts/StudentShell";

type Outcome = { id: number; position: number; description: string };
type Course = {
    id: number;
    code: string;
    name: string;
    credits: number;
    outcomes: Outcome[];
};
type Item = {
    course_id: string;
    outcome_ids: number[];
    activity: string;
    objective: string;
    hours: string;
};
const blank = (): Item => ({
    course_id: "",
    outcome_ids: [],
    activity: "",
    objective: "",
    hours: "",
});
export default function ConversionProposalForm({
    internship,
    courses,
    proposal,
    approvedProposal,
    flash,
}: {
    internship: { student_name: string; id_magang: string };
    courses: Course[];
    proposal?: {
        status: string;
        items: {
            course_id: number;
            outcome_ids: number[];
            activity: string;
            objective: string;
            hours: number;
        }[];
    };
    approvedProposal?: {
        conversion_rows?: {
            course_id: number;
            outcome_ids: number[];
            activity: string;
            hours: number;
        }[];
    };
    flash?: { success?: string; error?: string };
}) {
    const source = proposal?.items?.length
        ? proposal.items
        : approvedProposal?.conversion_rows?.map((item) => ({
              ...item,
              objective: "",
          }));
    const { data, setData, transform, post, processing, errors } = useForm({
        action: "draft",
        items: source?.map((item) => ({
            ...item,
            course_id: String(item.course_id),
            hours: String(item.hours),
        })) ?? [blank()],
    });
    const locked =
        proposal?.status === "submitted" || proposal?.status === "approved";
    const selected = courses.filter((course) =>
        data.items.some((item) => Number(item.course_id) === course.id),
    );
    const credits = selected.reduce((sum, course) => sum + course.credits, 0);
    const update = (index: number, patch: Partial<Item>) =>
        setData(
            "items",
            data.items.map((item, i) =>
                i === index ? { ...item, ...patch } : item,
            ),
        );
    const submit = (action: string) => {
        transform((payload) => ({ ...payload, action }));
        post("/mahasiswa/konversi");
    };
    return (
        <>
            <Head title="Usulan Konversi | RAMA" />
            <StudentShell
                studentName={internship.student_name}
                nim={internship.id_magang}
            >
                <main className="min-h-screen p-6 md:p-10">
                    <div className="mx-auto max-w-4xl">
                        <Link
                            href="/mahasiswa/onboarding"
                            className="text-sm font-semibold text-violet-700"
                        >
                            ← Onboarding
                        </Link>
                        <h1 className="mt-4 text-3xl font-bold text-violet-950">
                            Usulan Konversi OBE
                        </h1>
                        <p className="mt-2 text-slate-600">
                            {internship.id_magang} · MK, CPMK, dan jam mengikuti
                            proposal yang sudah disetujui Prodi.
                        </p>
                        <div
                            className={`mt-5 rounded-xl p-4 text-sm font-bold ${credits > 20 ? "bg-red-100 text-red-700" : "bg-violet-100 text-violet-800"}`}
                        >
                            Total usulan: {credits}/20 SKS{" "}
                            {credits > 20 && "· Maksimal 20 SKS"}
                        </div>
                        {(flash?.success || flash?.error) && (
                            <p
                                className={`mt-4 rounded-xl px-4 py-3 text-sm font-semibold ${flash.error ? "bg-red-50 text-red-700" : "bg-emerald-50 text-emerald-700"}`}
                            >
                                {flash.error ?? flash.success}
                            </p>
                        )}
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                submit("submit");
                            }}
                            className="mt-6 space-y-5"
                        >
                            {data.items.map((item, index) => {
                                const course = courses.find(
                                    (c) => c.id === Number(item.course_id),
                                );
                                const minimum = course
                                    ? course.credits * 45
                                    : 0;
                                return (
                                    <section
                                        key={index}
                                        className="rounded-3xl bg-white p-6 shadow-sm"
                                    >
                                        <div className="flex items-center justify-between">
                                            <h2 className="font-bold">
                                                Usulan MK {index + 1}
                                            </h2>
                                        </div>
                                        <label className="mt-4 block text-sm font-semibold">
                                            Mata Kuliah
                                            <select
                                                value={item.course_id}
                                                disabled
                                                className="mt-1 w-full rounded-xl border bg-slate-100 p-3"
                                            >
                                                <option value="">
                                                    Pilih mata kuliah
                                                </option>
                                                {courses.map((c) => (
                                                    <option
                                                        key={c.id}
                                                        value={c.id}
                                                    >
                                                        {c.code} · {c.name} (
                                                        {c.credits} SKS)
                                                    </option>
                                                ))}
                                            </select>
                                        </label>
                                        {course && (
                                            <fieldset className="mt-4">
                                                <legend className="text-sm font-semibold">
                                                    CPMK yang diklaim
                                                </legend>
                                                <div className="mt-2 space-y-2">
                                                    {course.outcomes.map(
                                                        (outcome) => (
                                                            <label
                                                                key={outcome.id}
                                                                className="flex gap-2 rounded-xl bg-violet-50 p-3 text-sm"
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    disabled
                                                                    checked={item.outcome_ids.includes(
                                                                        outcome.id,
                                                                    )}
                                                                    onChange={(
                                                                        e,
                                                                    ) =>
                                                                        update(
                                                                            index,
                                                                            {
                                                                                outcome_ids:
                                                                                    e
                                                                                        .target
                                                                                        .checked
                                                                                        ? [
                                                                                              ...item.outcome_ids,
                                                                                              outcome.id,
                                                                                          ]
                                                                                        : item.outcome_ids.filter(
                                                                                              (
                                                                                                  id,
                                                                                              ) =>
                                                                                                  id !==
                                                                                                  outcome.id,
                                                                                          ),
                                                                            },
                                                                        )
                                                                    }
                                                                />
                                                                <span>
                                                                    CPMK{" "}
                                                                    {
                                                                        outcome.position
                                                                    }
                                                                    :{" "}
                                                                    {
                                                                        outcome.description
                                                                    }
                                                                </span>
                                                            </label>
                                                        ),
                                                    )}
                                                </div>
                                            </fieldset>
                                        )}
                                        <Field
                                            label="Aktivitas Magang"
                                            value={item.activity}
                                            readOnly={locked}
                                            onChange={(value) =>
                                                update(index, {
                                                    activity: value,
                                                })
                                            }
                                        />
                                        <Field
                                            label="Objective / Alasan Kesesuaian"
                                            value={item.objective}
                                            area
                                            readOnly={locked}
                                            onChange={(value) =>
                                                update(index, {
                                                    objective: value,
                                                })
                                            }
                                        />
                                        <Field
                                            label="Durasi (jam)"
                                            value={item.hours}
                                            readOnly
                                            onChange={() => {}}
                                        />
                                        {course &&
                                            Number(item.hours) > 0 &&
                                            Number(item.hours) < minimum && (
                                                <p className="mt-2 text-sm font-semibold text-amber-700">
                                                    Peringatan: rekomendasi
                                                    minimal {minimum} jam (45
                                                    jam × {course.credits} SKS).
                                                </p>
                                            )}
                                    </section>
                                );
                            })}
                            {Object.keys(errors).length > 0 && (
                                <p className="text-sm text-red-600">
                                    Lengkapi seluruh MK, CPMK, aktivitas,
                                    alasan, dan durasi.
                                </p>
                            )}
                            <div className="flex justify-end gap-3">
                                {locked ? (
                                    <>
                                        <p className="rounded-xl bg-emerald-50 px-5 py-3 font-bold text-emerald-700">
                                            {proposal?.status === "approved"
                                                ? "Usulan disetujui"
                                                : "Usulan sudah dikirim · Menunggu review DPL"}
                                        </p>
                                        <button
                                            type="button"
                                            onClick={() =>
                                                router.post(
                                                    "/mahasiswa/konversi/resend",
                                                )
                                            }
                                            className="rounded-xl border border-violet-300 px-5 py-3 font-bold text-violet-800"
                                        >
                                            Kirim ulang ke DPL
                                        </button>
                                    </>
                                ) : (
                                    <>
                                        <button
                                            type="button"
                                            onClick={() => submit("draft")}
                                            className="rounded-xl border px-5 py-3 font-bold"
                                        >
                                            Simpan Draft
                                        </button>
                                        <button
                                            disabled={
                                                processing || credits > 20
                                            }
                                            className="rounded-xl bg-violet-800 px-5 py-3 font-bold text-white"
                                        >
                                            Ajukan ke DPL
                                        </button>
                                    </>
                                )}
                            </div>
                        </form>
                    </div>
                </main>
            </StudentShell>
        </>
    );
}
function Field({
    label,
    value,
    onChange,
    area = false,
    readOnly = false,
}: {
    label: string;
    value: string;
    onChange: (value: string) => void;
    area?: boolean;
    readOnly?: boolean;
}) {
    return (
        <label className="mt-4 block text-sm font-semibold">
            {label}
            {area ? (
                <textarea
                    value={value}
                    readOnly={readOnly}
                    onChange={(e) => onChange(e.target.value)}
                    className={`mt-1 min-h-24 w-full rounded-xl border p-3 ${readOnly ? "bg-slate-100" : ""}`}
                />
            ) : (
                <input
                    value={value}
                    readOnly={readOnly}
                    onChange={(e) => onChange(e.target.value)}
                    className={`mt-1 w-full rounded-xl border p-3 ${readOnly ? "bg-slate-100" : ""}`}
                />
            )}
        </label>
    );
}
