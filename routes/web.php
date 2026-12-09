<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\CompleteOnboardingController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileOverviewController;
use App\Http\Controllers\ProfileNotesController;
use App\Http\Controllers\ProfileCalendarController;
use App\Http\Controllers\FamilyAssignmentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/**
 * Public routes
 *
 * These routes are accessible to all users, including those who are not authenticated. They include the home page, informational pages, and the onboarding process for new users.
 *
 * @routes - Home page: GET /
 *
 * @route - Functions main page: GET /funktioner
 * @route - Functions calendar page: GET /funktioner/kalender
 * @route - Functions notes page: GET /funktioner/noter
 * @route - Functions SMS page: GET /funktioner/sms
 * @route - Functions tasks page: GET /funktioner/tasks
 * @route - Functions health funktion page: GET /funktioner/sundhed
 * @route - Functions baby tracking function page: GET /funktioner/baby-tracking
 * @route - Functions tips and tricks page: GET /funktioner/tips-og-tricks
 * @route - Functions milestone page: GET /funktioner/milepæle
 * @route - experienced abortion page: GET /har-du-oplevet/abort
 * @route - experienced stillbirth page: GET /har-du-oplevet/doedfoedsel
 * @route - experience page for being a new set of parents page: GET /har-du-oplevet/foraeldre
 * @route - experience page for losing a family member page: GET /har-du-oplevet/mistet-familie-medlem
 * @route - Blog page: GET /blog
 *
 * @routes - Help resources: GET /hjaelpemidler
 * @routes - Our mission: GET /vores-mission
 * @routes - Getting started guide: GET /kom-igang
 */
Route::group([
    'middleware' => ['web'],
    'prefix' => '/{locale?}',
    'where' => ['locale' => '[a-zA-Z]{2}'],
], function () {
    // Home route
    Route::get('/', [PageController::class, 'home'])->name('home');

    /**
     * Functions routes
     */
    Route::get('/funktioner', [PageController::class, 'ourFunctions'])->name('page.functions');
    Route::get('/funktioner/kalender', [PageController::class, 'calendarFunction'])->name('page.functions.calendar');
    Route::get('/funktioner/noter', [PageController::class, 'notesFunction'])->name('page.functions.notes');
    Route::get('/funktioner/planlaegning', [PageController::class, 'planningFunction'])->name('page.functions.planning');
    Route::get('/funktioner/sms', [PageController::class, 'smsFunction'])->name('page.functions.sms');
    Route::get('/funktioner/tasks', [PageController::class, 'tasksFunction'])->name('page.functions.tasks');
    Route::get('/funktioner/sundhed', [PageController::class, 'healthFunction'])->name('page.functions.health');
    Route::get('/funktioner/baby-tracking', [PageController::class, 'babyTrackerFunction'])->name('page.functions.babytracker');
    Route::get('/funktioner/tips-og-tricks', [PageController::class, 'tipsAndTricksFunction'])->name('page.functions.tips-tricks');
    Route::get('/funktioner/milepaele', [PageController::class, 'milestoneFunction'])->name('page.functions.milestones');
    Route::get('/blog/{category?}', [PageController::class, 'blog'])->name('page.blog');
    Route::get('/blog/article/{post}', [PageController::class, 'blogPost'])->name('page.blog.article');

    /**
     * Experience routes
     */
    Route::get('/har-du-oplevet/abort', [PageController::class, 'abortionExperience'])->name('page.experiences.abortion');
    Route::get('/har-du-oplevet/doedfoedsel', [PageController::class, 'stillbirthExperience'])->name('page.experiences.stillbirth');
    Route::get('/har-du-oplevet/foraeldre', [PageController::class, 'newParentsExperience'])->name('page.experiences.new-parents');
    Route::get('/har-du-oplevet/mistet-familie-medlem', [PageController::class, 'lostFamilyMemberExperience'])->name('page.experiences.lost-family-member');

    // Other routes
    Route::get('/hjaelpemidler', [PageController::class, 'helpResources'])->name('page.help-resources');
    Route::get('/vores-mission', [PageController::class, 'ourMission'])->name('page.our-mission');
    Route::get('/kom-igang', [PageController::class, 'gettingStarted'])->name('page.getting-started');
    Route::get('/historier', [PageController::class, 'stories'])->name('page.stories');

    // App related routes
    Route::get('/app', [AppController::class, 'home'])->name('app.home');
});

/**
 * Onboarding routes
 *
 * The onboarding flow is always entered via an explicit locale segment
 * (e.g. /da/app/getting-started or /en/app/getting-started), so unlike the
 * public page routes above, the locale prefix here is required rather than
 * optional. An optional route parameter must be the last URI segment in
 * Laravel, so it cannot be used as a prefix followed by further segments.
 */
Route::group([
    'middleware' => ['web'],
    'prefix' => '/{locale}',
    'where' => ['locale' => '[a-zA-Z]{2}'],
], function () {
    Route::get('/app/onboarding', [OnboardingController::class, 'show'])->name('onboarding.step');
    Route::get('/app/getting-started', [OnboardingController::class, 'show'])->middleware('guest')->name('app.getting-started');
    Route::get('/app/onboarding/{scenario}/step/{step}', [OnboardingController::class, 'showStep'])->name('onboarding.scenario.step');
    Route::post('/app/onboarding/{scenario}/step/{step}', [OnboardingController::class, 'submitStep'])->name('onboarding.scenario.step.submit');
    Route::get('/app/onboarding/confirmation', [OnboardingController::class, 'showConfirmation'])->name('onboarding.confirmation');
    Route::get('/app/onboarding/completed', [OnboardingController::class, 'showCompleted'])->name('onboarding.completed.view');
    Route::get('/app/onboarding/allready-completed', [OnboardingController::class, 'showCompleted'])->name('app.onboarding.allready-completed');
    Route::post('/app/onboarding/{scenario}/update-step/{step}', [OnboardingController::class, 'updateStep'])->name('onboarding.scenario.update-step');
    Route::get('/app/onboarding/reset', [OnboardingController::class, 'reset'])->name('onboarding.reset');
    Route::post('/app/onboarding/completed', [OnboardingController::class, 'complete'])->name('onboarding.completed');
    Route::get('/app/onboarding/complete', [OnboardingController::class, 'complete'])->name('onboarding.complete');
});

/**
 * Completing onboarding process routes
 */
Route::post('/app/onboarding/process/complete/todos', [CompleteOnboardingController::class, 'storeTodos'])->name('onboarding.process.complete.todos');
Route::post('/app/onboarding/process/complete/pages', [CompleteOnboardingController::class, 'storePages'])->name('onboarding.process.complete.pages');
Route::post('/app/onboarding/process/complete', [CompleteOnboardingController::class, '__invoke'])->name('onboarding.process.complete');

// Profile overview routes
Route::get('/app/profile/overview/', [ProfileOverviewController::class, 'show'])->name('profile.home');

// requiring parents routes for development purposes
require __DIR__.'/parents.php';

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('admin/dashboard');
        })->name('dashboard');

        /**
         * Profile notes management routes
         */
        Route::get('/app/profile/overview', [ProfileOverviewController::class, 'index'])->name('profile.home');
        Route::get('/app/profile/notes', [ProfileNotesController::class, 'index'])->name('profile.notes.index');
        Route::get('/app/profile/notes/create', [ProfileNotesController::class, 'create'])->name('profile.notes.create');
        Route::get('/app/profile/notes/{note}/edit', [ProfileNotesController::class, 'edit'])->name('profile.notes.edit');
        Route::get('/app/profile/notes/{note}', [ProfileNotesController::class, 'show'])->name('profile.notes.show');
        Route::post('/app/profile/notes/create', [ProfileNotesController::class, 'store'])->name('profile.notes.create');
        Route::put('/app/profile/notes/{note}', [ProfileNotesController::class, 'update'])->name('profile.notes.update');
        Route::delete('/app/profile/notes/{note}', [ProfileNotesController::class, 'destroy'])->name('profile.notes.destroy');
        Route::post('/app/profile/notes/archive/{note}', [ProfileNotesController::class, 'archive'])->name('profile.notes.archive');

        /**
         * Family assignment management
         */
        Route::prefix('app/profile/assignments')->name('profile.assignments.')->controller(FamilyAssignmentController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{assignment}/edit', 'edit')->name('edit');
            Route::get('/{assignment}', 'show')->name('show');
            Route::put('/{assignment}', 'update')->name('update');
            Route::delete('/{assignment}', 'destroy')->name('destroy');
            Route::patch('/{assignment}/complete', 'toggleCompleted')->name('complete');
            Route::patch('/{assignment}/archive', 'toggleArchived')->name('archive');
        });

        /**
         * Profile assignment routes
         */
        Route::get('/app/profile/calendar', [ProfileCalendarController::class, 'index'])->name('profile.calendar.index');
        Route::post('/app/profile/calendar/event/store', [ProfileCalendarController::class, 'store'])->name('profile.calendar.event.store');

        Route::prefix('app/profile/calendar')->group(function() {
            Route::get('/', [ProfileCalendarController::class, 'index'])->name('profile.calendar.index');
            Route::get('/event/{event}', [ProfileCalendarController::class, 'show'])->name('profile.calendar.event.show');
            Route::post('/event/store', [ProfileCalendarController::class, 'store'])->name('profile.calendar.event.store');
            Route::put('/event/{event}', [ProfileCalendarController::class, 'update'])->name('profile.calendar.event.update');
            Route::delete('/event/{event}', [ProfileCalendarController::class, 'destroy'])->name('profile.calendar.event.destroy');
            
            // Shorthand routes for tests and simpler API
            Route::get('/date-range/list', [ProfileCalendarController::class, 'getByDateRange'])->name('profile.calendar.getByDateRange');
            Route::get('/{id}', [ProfileCalendarController::class, 'show'])->name('profile.calendar.show');
            Route::post('/', [ProfileCalendarController::class, 'store'])->name('profile.calendar.store');
            Route::match(['put', 'patch'], '/{id}', [ProfileCalendarController::class, 'update'])->name('profile.calendar.update');
            Route::delete('/{id}', [ProfileCalendarController::class, 'destroy'])->name('profile.calendar.destroy');
            Route::post('/{id}/archive', [ProfileCalendarController::class, 'archive'])->name('profile.calendar.archive');
        });

    /**
     * Profile todos overview
     */
    Route::get('/app/profile/overview/todos', [ProfileOverviewController::class, 'todos'])->name('profile.todos');
    Route::get('/app/profile/overview/info/{page?}', [ProfileOverviewController::class, 'show'])->name('profile.info.page');
    Route::get('/app/profile/overview/notifications/', [ProfileOverviewController::class, 'notifications'])->name('profile.notifications');
    Route::get('/app/profile/overview/notes/', [ProfileOverviewController::class, 'notes'])->name('profile.notes');
    // Route::post('/app/profile/notes/create', [ProfileNoteController::class, 'storeNote'])->name('profile.notes.create')
});

Route::get('/auth/check', function () {
    return response()->json([
        'authenticated' => Auth::check(),
        'user' => Auth::user(),
    ])->setStatusCode(Auth::check() ? 200 : 401);
})->name('auth.check');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
