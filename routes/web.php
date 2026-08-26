<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProposalController;
use App\Http\Controllers\ClaimDocumentsController;
use App\Http\Controllers\ConversionClaimReviewController;
use App\Http\Controllers\ConversionProposalController;
use App\Http\Controllers\FikFlowController;
use App\Http\Controllers\GradeReleaseController;
use App\Http\Controllers\InternshipReportController;
use App\Http\Controllers\KaprodiDashboardController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PartnerAssessmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\ProposalPreviewController;
use App\Http\Controllers\PublicProposalController;
use App\Http\Controllers\ReportEvidenceController;
use App\Http\Controllers\StudentActivationController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\WorkflowFormController;
use App\Models\Internship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
});

Route::get('/lacak-pengajuan', function (Request $request) {
    $data = $request->validate(['nim' => ['nullable', 'string', 'max:30']]);
    $nim = filled($data['nim'] ?? null) ? trim($data['nim']) : null;

    return Inertia::render('Tracking', [
        'nim' => $nim,
        'application' => $nim ? Internship::where('nim', $nim)->first() : null,
        'flash' => ['success' => $request->session()->get('success'), 'error' => $request->session()->get('error')],
    ]);
})->name('tracking');

Route::post('/lacak-pengajuan/aktivasi', [StudentActivationController::class, 'send'])->name('student.activation.send');
Route::get('/aktivasi/{internship}/{token}', [StudentActivationController::class, 'form'])->name('student.activation.form');
Route::post('/aktivasi/{internship}/{token}', [StudentActivationController::class, 'activate'])->name('student.activation.activate');

Route::get('/masuk', fn () => Inertia::render('LoginChoice'))->name('rama.login');
Route::get('/masuk/mahasiswa', [StudentAuthController::class, 'create'])->name('student.login');
Route::post('/masuk/mahasiswa', [StudentAuthController::class, 'store'])->name('student.login.store');
Route::get('/mahasiswa/dashboard', StudentDashboardController::class)->middleware('student.session')->name('student.dashboard');
Route::middleware('student.session')->group(function () {
    Route::get('/mahasiswa/onboarding', OnboardingController::class)->name('student.onboarding');
    Route::post('/mahasiswa/onboarding/reset', [OnboardingController::class, 'reset'])->name('student.onboarding.reset');
    Route::get('/mahasiswa/profil', [StudentDashboardController::class, 'profile'])->name('student.profile');
    Route::get('/mahasiswa/proposal', [ProposalController::class, 'edit'])->name('student.proposal.edit');
    Route::post('/mahasiswa/proposal', [ProposalController::class, 'store'])->name('student.proposal.store');
    Route::get('/mahasiswa/proposal/preview', ProposalPreviewController::class)->name('student.proposal.preview');
    Route::get('/mahasiswa/konversi', [ConversionProposalController::class, 'edit'])->name('student.conversion.edit');
    Route::post('/mahasiswa/konversi', [ConversionProposalController::class, 'store'])->name('student.conversion.store');
    Route::post('/mahasiswa/konversi/resend', [ConversionProposalController::class, 'resend'])->name('student.conversion.resend');
    Route::post('/mahasiswa/penilaian-mitra/request', [PartnerAssessmentController::class, 'request'])->name('student.partner-assessment.request');
    Route::get('/mahasiswa/laporan', [InternshipReportController::class, 'edit'])->name('student.report.edit');
    Route::post('/mahasiswa/laporan', [InternshipReportController::class, 'store'])->name('student.report.store');
    Route::get('/mahasiswa/laporan/preview', [InternshipReportController::class, 'preview'])->name('student.report.preview');
    Route::get('/mahasiswa/laporan/download', [InternshipReportController::class, 'download'])->name('student.report.download');
    Route::get('/mahasiswa/form/dokumen-klaim', [ClaimDocumentsController::class, 'edit'])->name('student.claim-documents.edit');
    Route::post('/mahasiswa/form/dokumen-klaim', [ClaimDocumentsController::class, 'store'])->name('student.claim-documents.store');
    Route::get('/mahasiswa/form/{key}', [WorkflowFormController::class, 'edit'])->name('student.workflow.edit');
    Route::post('/mahasiswa/form/{key}', [WorkflowFormController::class, 'store'])->name('student.workflow.store');
    Route::post('/mahasiswa/fik/{kind}', [FikFlowController::class, 'start'])->name('student.fik.start');
    Route::get('/mahasiswa/fik/{kind}/form', [FikFlowController::class, 'openForm'])->name('student.fik.form');
    Route::post('/mahasiswa/fik/dpl/resend', [FikFlowController::class, 'resendDpl'])->name('student.fik.dpl.resend');
    Route::get('/mahasiswa/fik/document', [FikFlowController::class, 'document'])->name('student.fik.document');
    Route::post('/mahasiswa/logout', function (Request $request) {
        $request->session()->forget('student_internship_id');

        return redirect()->route('rama.login');
    })->name('student.logout');
});

Route::get('/dpl/konversi/{conversionProposal}/{decision}', [ConversionProposalController::class, 'reviewForm'])->middleware('signed')->name('dpl.conversion.review.form');
Route::post('/dpl/konversi/{conversionProposal}/{decision}', [ConversionProposalController::class, 'review'])->middleware('signed')->name('dpl.conversion.review');
Route::get('/dpl/klaim-konversi/{workflowForm}/{decision}', [ConversionClaimReviewController::class, 'form'])->middleware('signed')->name('dpl.claim.review.form');
Route::post('/dpl/klaim-konversi/{workflowForm}/{decision}', [ConversionClaimReviewController::class, 'store'])->middleware('signed')->name('dpl.claim.review');
Route::get('/public/proposal/{proposal}', [PublicProposalController::class, 'download'])->middleware('signed')->name('public.proposal.download');
Route::get('/public/laporan/{workflowForm}/{type}/{index}', ReportEvidenceController::class)->middleware('signed')->name('public.report-evidence');
Route::get('/mitra/penilaian/{workflowForm}', [PartnerAssessmentController::class, 'form'])->middleware('signed')->name('partner.assessment.form');
Route::post('/mitra/penilaian/{workflowForm}', [PartnerAssessmentController::class, 'store'])->middleware('signed')->name('partner.assessment.store');

Route::middleware(['auth', 'verified', 'role:admin_prodi'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/proposals', [AdminProposalController::class, 'index'])->name('proposals.index');
    Route::get('/proposals/{proposal}', [AdminProposalController::class, 'show'])->name('proposals.show');
    Route::get('/proposals/{proposal}/document', [AdminProposalController::class, 'download'])->name('proposals.document');
    Route::get('/proposals/{proposal}/cv', [AdminProposalController::class, 'downloadCv'])->name('proposals.cv');
    Route::post('/proposals/{proposal}/review', [AdminProposalController::class, 'review'])->name('proposals.review');
    Route::get('/nilai', [GradeReleaseController::class, 'index'])->name('grades.index');
    Route::get('/nilai/{internship}/export', [GradeReleaseController::class, 'export'])->name('grades.export');
    Route::post('/nilai/{internship}/rilis', [GradeReleaseController::class, 'store'])->name('grades.store');
});
Route::middleware(['auth', 'verified', 'role:kaprodi'])->prefix('kaprodi')->name('kaprodi.')->group(function () {
    Route::get('/', [KaprodiDashboardController::class, 'index'])->name('dashboard');
    Route::get('/mahasiswa', [KaprodiDashboardController::class, 'students'])->name('students');
    Route::get('/mitra', [KaprodiDashboardController::class, 'partnersPage'])->name('partners');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
