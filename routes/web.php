<?php

use App\Http\Controllers\AnswerController;
use App\Http\Controllers\AssesmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MasterEventEvaluationController;
use App\Http\Controllers\MasterFeedbackController;
use App\Http\Controllers\ReportParticipantController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportEvaluasiController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SummaryAssesmentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::post('login', [AuthController::class, 'authenticate']);

Route::get('/', [AuthController::class, 'login'])->name('login');
// Route::get('/register', [RegisterController::class, 'register'])->name('register');
// Route to show the registration form
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');

// Route to handle the registration form submission
Route::post('/register-submit', [RegisterController::class, 'store']);

Route::group(['middleware' => ['auth', 'middlewareByAccess']], function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::resource('role', RoleController::class);
    Route::get('role-api', [RoleController::class, 'indexApi'])->name('role.listapi');
    Route::get('role-export-pdf-default', [RoleController::class, 'exportPdf'])->name('role.export-pdf-default');
    Route::get('role-export-excel-default', [RoleController::class, 'exportExcel'])->name('role.export-excel-default');
    Route::post('role-import-excel-default', [RoleController::class, 'importExcel'])->name('role.import-excel-default');

    Route::resource('user', UserController::class);
    Route::get('user-api', [UserController::class, 'indexApi'])->name('user.listapi');
    Route::get('user-export-pdf-default', [UserController::class, 'exportPdf'])->name('user.export-pdf-default');
    Route::get('user-export-excel-default', [UserController::class, 'exportExcel'])->name('user.export-excel-default');
    Route::post('user-import-excel-default', [UserController::class, 'importExcel'])->name('user.import-excel-default');

    Route::resource('event', EventController::class);
    Route::get('event-api', [EventController::class, 'indexApi'])->name('event.listapi');
    Route::get('event-export-pdf-default', [EventController::class, 'exportPdf'])->name('event.export-pdf-default');
    Route::get('event-export-excel-default', [EventController::class, 'exportExcel'])->name('event.export-excel-default');
    Route::post('event-import-excel-default', [EventController::class, 'importExcel'])->name('event.import-excel-default');

    Route::resource('report-evaluation', ReportController::class);
    Route::get('report-evaluation-api', [ReportController::class, 'indexApi'])->name('report-evaluation.listapi');
    Route::get('report-evaluation-export-pdf-default', [ReportController::class, 'exportPdf'])->name('report-evaluation.export-pdf-default');
    Route::get('report-evaluation-export-excel-default', [ReportController::class, 'exportExcel'])->name('report-evaluation.export-excel-default');
    Route::post('report-evaluation-import-excel-default', [ReportController::class, 'importExcel'])->name('report-evaluation.import-excel-default');

    Route::resource('report-participant', ReportParticipantController::class);
    Route::get('report-participant-api', [ReportParticipantController::class, 'indexApi'])->name('report-participant.listapi');
    Route::get('report-participant-export-pdf-default', [ReportParticipantController::class, 'exportPdf'])->name('report-participant.export-pdf-default');
    Route::get('report-participant-export-excel-default', [ReportParticipantController::class, 'exportExcel'])->name('report-participant.export-excel-default');
    Route::post('report-participant-import-excel-default', [ReportParticipantController::class, 'importExcel'])->name('report-participant.import-excel-default');

    Route::resource('participant', ParticipantController::class);
    Route::get('participant-api', [ParticipantController::class, 'indexApi'])->name('participant.listapi');
    Route::get('participant-export-pdf-default', [ParticipantController::class, 'exportPdf'])->name('participant.export-pdf-default');
    Route::get('participant-export-excel-default', [ParticipantController::class, 'exportExcel'])->name('participant.export-excel-default');
    Route::post('participant-import-excel-default', [ParticipantController::class, 'importExcel'])->name('participant.import-excel-default');

    Route::resource('question', QuestionController::class);
    Route::get('question-api', [QuestionController::class, 'indexApi'])->name('question.listapi');
    Route::get('question-export-pdf-default', [QuestionController::class, 'exportPdf'])->name('question.export-pdf-default');
    Route::get('question-export-excel-default', [QuestionController::class, 'exportExcel'])->name('question.export-excel-default');
    Route::post('question-import-excel-default', [QuestionController::class, 'importExcel'])->name('question.import-excel-default');

    Route::resource('answer', AnswerController::class);
    Route::get('answer-api', [AnswerController::class, 'indexApi'])->name('answer.listapi');
    Route::get('answer-export-pdf-default', [AnswerController::class, 'exportPdf'])->name('answer.export-pdf-default');
    Route::get('answer-export-excel-default', [AnswerController::class, 'exportExcel'])->name('answer.export-excel-default');
    Route::post('answer-import-excel-default', [AnswerController::class, 'importExcel'])->name('answer.import-excel-default');

    Route::resource('assesment', AssesmentController::class);
    Route::get('assesment-api', [AssesmentController::class, 'indexApi'])->name('assesment.listapi');
    Route::get('assesment-export-pdf-default', [AssesmentController::class, 'exportPdf'])->name('assesment.export-pdf-default');
    Route::get('assesment-export-excel-default', [AssesmentController::class, 'exportExcel'])->name('assesment.export-excel-default');
    Route::post('assesment-import-excel-default', [AssesmentController::class, 'importExcel'])->name('assesment.import-excel-default');

    Route::resource('master-event-evaluation', MasterEventEvaluationController::class);
    Route::get('master-event-evaluation-api', [MasterEventEvaluationController::class, 'indexApi'])->name('master-event-evaluation.listapi');
    Route::get('master-event-evaluation-export-pdf-default', [MasterEventEvaluationController::class, 'exportPdf'])->name('master-event-evaluation.export-pdf-default');
    Route::get('master-event-evaluation-export-excel-default', [MasterEventEvaluationController::class, 'exportExcel'])->name('master-event-evaluation.export-excel-default');
    Route::post('master-event-evaluation-import-excel-default', [MasterEventEvaluationController::class, 'importExcel'])->name('master-event-evaluation.import-excel-default');

    Route::resource('summary-assesment', SummaryAssesmentController::class);
    Route::get('summary-assesment-api', [SummaryAssesmentController::class, 'indexApi'])->name('summary-assesment.listapi');
    Route::get('summary-assesment-export-pdf-default', [SummaryAssesmentController::class, 'exportPdf'])->name('summary-assesment.export-pdf-default');
    Route::get('summary-assesment-export-excel-default', [SummaryAssesmentController::class, 'exportExcel'])->name('summary-assesment.export-excel-default');
    Route::post('summary-assesment-import-excel-default', [SummaryAssesmentController::class, 'importExcel'])->name('summary-assesment.import-excel-default');

    Route::resource('master-feedback', MasterFeedbackController::class);
    Route::get('master-feedback-api', [MasterFeedbackController::class, 'indexApi'])->name('master-feedback.listapi');
    Route::get('master-feedback-export-pdf-default', [MasterFeedbackController::class, 'exportPdf'])->name('master-feedback.export-pdf-default');
    Route::get('master-feedback-export-excel-default', [MasterFeedbackController::class, 'exportExcel'])->name('master-feedback.export-excel-default');
    Route::post('master-feedback-import-excel-default', [MasterFeedbackController::class, 'importExcel'])->name('master-feedback.import-excel-default');
});

Route::group(['middleware' => ['auth']], function () {
    Route::get('logout', [AuthController::class, 'logout'])->name("logout");
    Route::get('participant-ajax', [ParticipantController::class, 'participantAjax']);
    Route::get('participant-certificate', [ParticipantController::class, 'certificate'])->name('participant.certificate');
    Route::post('participant-feedback', [ParticipantController::class, 'feedback'])->name('participant.feedback');

    Route::get('presence', [PresenceController::class, 'index']);
    Route::get('presence-api', [PresenceController::class, 'apiPresence']);
    Route::post('presence-submit', [PresenceController::class, 'submitPresence']);
    Route::get('report-evaluasi-export-pdf/{id}', [ReportEvaluasiController::class, 'exportPdf'])->name("reportevaluasi.export-pdf-default");

    Route::get('assesment-show', [AssesmentController::class, 'showQuiz']);
    Route::post('quiz-submit', [AssesmentController::class, 'submitQuiz']);

    Route::get('my-account', [UserController::class, 'profile']);
    Route::post('update-profile', [UserController::class, 'updateProfile']);

    Route::get('evaluation-form', [ReportParticipantController::class, 'evaluationForm']);
    Route::post('evaluation-form-submit', [ReportParticipantController::class, 'evaluationFormSubmit']);

    Route::get('feedback-form', [ReportParticipantController::class, 'feedbackForm']);
    Route::post('feedback-form-submit', [ReportParticipantController::class, 'feedbackFormSubmit']);

    Route::post('question-bulk-create', [QuestionController::class, 'bulkCreate'])->name('question.bulk-create');

});
