<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

// Controllers

//Auth Controllers 
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\CustomRegisterController;
use App\Http\Controllers\Auth\VerificationController;

//Author Controllers
use App\Http\Controllers\Author\AuthorDashboardController;

// Journal Controllers
// use App\Http\Controllers\Journal\AuthorDashboardController;
use App\Http\Controllers\Journal\ReviewController;
use App\Http\Controllers\Journal\EditorDashboardController;
use App\Http\Controllers\Journal\JournalLoginController;
use App\Http\Controllers\Journal\JournalRegisterController;
use App\Http\Controllers\Journal\JournalInformationController;

use App\Http\Controllers\JournalLandingController;
use App\Http\Controllers\JournalsController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CurrentIssueController;
use App\Http\Controllers\JournalPageController;
use App\Http\Controllers\JournalIssueController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\NewsletterSubscriptionController;

// Publication Homepage
Route::get('/', [PublicationController::class, 'home'])->name('home');

// Corrected routes for static pages
Route::view('/about', 'publication.about')->name('about');
Route::view('/contact', 'publication.contact')->name('contact');
Route::post('/contact', [ContactMessageController::class, 'store'])
    ->name('contact.store');


Route::post('/newsletter/subscribe', [NewsletterSubscriptionController::class, 'store'])
    ->name('newsletter.subscribe')
    ->middleware('throttle:10,1');

Route::get('/newsletter/confirm/{token}', [NewsletterSubscriptionController::class, 'confirm'])
    ->name('newsletter.confirm');

Route::get('/newsletter/unsubscribe/{token}', [NewsletterSubscriptionController::class, 'unsubscribe'])
    ->name('newsletter.unsubscribe');



// Authentication Routes

// Login, Register (Global Scoped)
Route::middleware('guest:journal_user')->group(function () { });
Route::get('/register', [RegisterController::class, 'showEmailForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');



// Signed verify link (default name REQUIRED by notification)
Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
    ->middleware('signed')
    ->name('user.verification.verify');



// Email verification (must be logged in on journal_user)
Route::middleware('auth:journal_user')->group(function () {
    // Notice page (default name REQUIRED by middleware)
    Route::get('/email/verify', [VerificationController::class, 'showNotice'])
        ->name('user.verification.notice');

    // Resend link (default name is fine)
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('user.verification.send');

    Route::get('/auth/switch', function (Request $request) {
        // If logged in, log out; if not, just continue
        if (Auth::guard('journal_user')->check()) {
            Auth::guard('journal_user')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // Always send to the combined login/register page
        return redirect()
            ->route('login.form')
            ->with('message', 'You can now log in or register with another email.');
    })->name('user.switch');
});

// Author’s global dashboard (not journal-scoped)
Route::middleware(['auth:journal_user', 'verified'])->group(function () {

    Route::get('/dashboard', [AuthorDashboardController::class, 'author_dashboard'])
        ->name('author.dashboard')
        ->middleware('role:author');

    Route::get('/dashboard/submissions', [AuthorDashboardController::class, 'author_submissions'])
        ->name('author.submissions')
        ->middleware('role:author');

    Route::get('/dashboard/submit-manuscript', [AuthorDashboardController::class, 'author_submit_manuscript'])
        ->name('author.submit.manuscript')
        ->middleware('role:author');

    Route::post('/dashboard/submit-manuscript', [AuthorDashboardController::class, 'author_store_manuscript'])
        ->name('author.store.manuscript')
        ->middleware('role:author');

    Route::get('/author-profile', [AuthorDashboardController::class, 'show_user_profile'])
        ->name('author.user.profile')
        ->middleware('role:author');

    Route::get('/author-profile/edit', [AuthorDashboardController::class, 'edit_profile'])
        ->name('author.profile.edit')
        ->middleware('role:author');

    Route::post('/author-profile/update', [AuthorDashboardController::class, 'update_profile'])
        ->name('author.profile.update')
        ->middleware('role:author');

    // Soft delete
    Route::delete('/manuscripts/{manuscript}', [AuthorDashboardController::class, 'destroy'])
        ->name('manuscripts.destroy')
        ->middleware('role:author');

    // Restore a soft-deleted manuscript
    Route::post('/manuscripts/{id}/restore', [AuthorDashboardController::class, 'restore'])
        ->name('manuscripts.restore')
        ->middleware('role:author');

    // (Optional) Permanently delete — restrict to editor/admin only
    Route::delete('/manuscripts/{id}/force', [AuthorDashboardController::class, 'forceDelete'])
        ->name('manuscripts.forceDelete')
        ->middleware('role:editor');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Journals Listing Page (must be before journal-specific routes)
Route::get('/journals', [JournalsController::class, 'index'])->name('journals.index');

// legacy: /journals/amit -> /journals/acta-medica-international (301)
Route::permanentRedirect('/journals/amit', '/journals/acta-medica-international');

// legacy deep links: /journals/amit/anything -> /journals/acta-medica-international/anything (301)
Route::permanentRedirect('/journals/amit/{rest}', '/journals/acta-medica-international/{rest}')
    ->where('rest', '.*');

/*
|--------------------------------------------------------------------------
| Chief Editor - Journal Management (Global Routes, Not Journal-Scoped)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:journal_user', 'journal_role:chief-editor', 'verified.journal'])->prefix('chief-editor')->group(function () {
    Route::resource('journals', \App\Http\Controllers\ChiefEditor\ChiefEditorJournalController::class)->names([
        'index' => 'chief-editor.journals.index',
        'create' => 'chief-editor.journals.create',
        'store' => 'chief-editor.journals.store',
        'edit' => 'chief-editor.journals.edit',
        'update' => 'chief-editor.journals.update',
        'destroy' => 'chief-editor.journals.destroy',
    ]);
    Route::post('journals/{journal}/toggle-status', [\App\Http\Controllers\ChiefEditor\ChiefEditorJournalController::class, 'toggleStatus'])->name('chief-editor.journals.toggle-status');
});

// Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Journal Routes (Author, Editor, Articles, Issues, Pages)
|--------------------------------------------------------------------------
*/
Route::prefix('journals/{journalSlug}')->group(function () {

    // Public journal pages
    Route::get('/', [JournalLandingController::class, 'show'])->name('journals.landing');
    Route::get('/journal-information', [JournalInformationController::class, 'journals_info'])->name('journals.info');
    Route::get('/articles/{articleSlug}', [ArticleController::class, 'show'])->name('articles.show');

    // --- ADDED PDF DOWNLOAD ROUTE ---
    Route::get('/articles/{articleSlug}/download-pdf', [ArticleController::class, 'downloadPdf'])->name('articles.downloadPdf');

    Route::get('/current-issue', [CurrentIssueController::class, 'cur_issue_show'])->name('cur.issue.show');
    Route::get('/issues', [JournalIssueController::class, 'issues_show'])->name('issues.show');
    Route::get('/issues/{issueSlug}', [JournalIssueController::class, 'issue_show'])->name('issue.show');


    /*
    |--------------------------------------------------------------------------
    | Journal Author Auth
    |--------------------------------------------------------------------------
    */
    Route::get('/register', [JournalRegisterController::class, 'showRegisterForm'])->middleware('nocache')->name('journals.register');
    Route::post('/register', [JournalRegisterController::class, 'register'])->middleware('nocache')->name('journals.register.store');

    Route::get('/login', [JournalLoginController::class, 'showLoginForm'])->middleware('nocache')->name('journals.login');
    Route::post('/login', [JournalLoginController::class, 'login'])->middleware('nocache')->name('journals.login.submit');

    Route::post('/logout', function (Request $request, $journalSlug) {
        auth('journal_user')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('journals.landing', ['journalSlug' => $journalSlug]);
    })->middleware('auth:journal_user')->name('journals.logout');

    Route::get('/auth/switch', function (Request $request, $journalSlug) {
        // If logged in, log out; if not, just continue
        if (Auth::guard('journal_user')->check()) {
            Auth::guard('journal_user')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // Always send to the combined login/register page
        return redirect()
            ->route('journals.register', ['journalSlug' => $journalSlug])
            ->with('message', 'You can now log in or register with another email.');
    })->name('journals.switch');

    /*
    |--------------------------------------------------------------------------
    | Editor Dashboard (Role Restricted)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['auth:journal_user', 'journal_role:editor,chief-editor', 'verified.journal'])->group(function () {
        Route::get('/editor/dashboard', [EditorDashboardController::class, 'index'])->name('editor.dashboard');

        // NEW: Route for displaying the filtered list of submissions by status
        Route::get('/editor/submissions/{status}', [EditorDashboardController::class, 'listByStatus'])->name('editor.submissions.list');
        Route::get('/editor/profile', [EditorDashboardController::class, 'show_user_profile'])->name('editor.user.profile');
        Route::get('/editor/current-issue', [EditorDashboardController::class, 'show_curissue'])->name('editor.show.cur-issue');
        Route::get('/editor/article/{article}', [EditorDashboardController::class, 'edit_article'])->name('editor.edit.article');
        Route::patch('/editor/article/{article}', [EditorDashboardController::class, 'update_article'])->name('editor.update.article');
        Route::get('/editor/issues', [EditorDashboardController::class, 'show_issues'])->name('editor.show.issues');
        Route::get('/editor/issues/{issue}', [EditorDashboardController::class, 'show_issue_articles'])->name('editor.issues.show');
        Route::get('/editor/submit-article', [EditorDashboardController::class, 'submit_article'])->name('editor.submit.article');
        Route::post('editor/submit-article', [EditorDashboardController::class, 'store_article'])->name('editor.store.article');
        Route::get('/editor/manuscripts', [EditorDashboardController::class, 'show_manuscripts'])->name('editor.dashboard.manuscripsts');
        Route::post('/submission/{id}/status', [EditorDashboardController::class, 'updateStatus'])->name('editor.submission.status');
    });


    Route::get('/{pageSlug}', [JournalPageController::class, 'show'])->name('journal.page.show');
});
