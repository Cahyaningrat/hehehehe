<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\WebRegisteredUserController;
use App\Http\Controllers\Auth\WebAuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskViewController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardViewController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\WorkloadController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\ShortcutController;

/* ────────────────────────────────────────────────
   ROOT
──────────────────────────────────────────────── */
Route::get('/', function () {
    return view('auth.login');
})->name('home');

/* ────────────────────────────────────────────────
   AUTHENTICATION ROUTES (GUEST ONLY)
──────────────────────────────────────────────── */
Route::middleware('guest')->group(function () {

    // LOGIN
    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::post('/login', [WebAuthenticatedSessionController::class, 'store'])->name('login.store');
});

/* ────────────────────────────────────────────────
   PUBLIC REGISTER ROUTES
──────────────────────────────────────────────── */
Route::get('/register', [WebRegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [WebRegisteredUserController::class, 'store']);

// FORGOT PASSWORD
Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

// RESET PASSWORD
Route::get('/reset-password/{token}', function ($token) {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => request()->query('email'),
        ]);
})->name('password.reset');

Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');

/* ────────────────────────────────────────────────
   GOOGLE OAUTH
──────────────────────────────────────────────── */
Route::prefix('auth/google')->name('google.')->group(function () {
    Route::get('/redirect', [GoogleController::class, 'redirect'])->name('redirect');
    Route::get('/callback', [GoogleController::class, 'callback'])->name('callback');
});

/* ────────────────────────────────────────────────
   AUTHENTICATED ROUTES (Hanya bisa diakses setelah login)
──────────────────────────────────────────────── */
Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [WebAuthenticatedSessionController::class, 'destroy'])->name('logout');

    /* ── Dashboard ── */
    Route::get('/dashboard', fn() => redirect()->route('dashboard.overview'))->name('dashboard');
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/overview', [DashboardViewController::class, 'overview'])->name('overview');
        Route::get('/report',   [DashboardViewController::class, 'report'])  ->name('report');
    });

    /* ── Projects ── */
    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/team',           [ProjectController::class, 'team'])     ->name('team');
        Route::get('/templates',      [ProjectController::class, 'templates'])->name('templates');
        Route::get('/create',         [ProjectController::class, 'create'])   ->name('create');
        Route::get('/',               [ProjectController::class, 'index'])    ->name('index');
        Route::post('/',              [ProjectController::class, 'store'])    ->name('store');
        Route::get('/{project}',      [ProjectController::class, 'show'])     ->name('show');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])     ->name('edit');
        Route::put('/{project}',      [ProjectController::class, 'update'])   ->name('update');
        Route::delete('/{project}',   [ProjectController::class, 'destroy'])  ->name('destroy');
        
        // ========== AJAX routes for modal ==========
        Route::get('/{project}/json',     [ProjectController::class, 'getProjectJson'])->name('json');
        Route::post('/ajax',              [ProjectController::class, 'storeAjax'])->name('store.ajax');
        Route::put('/ajax/{project}',     [ProjectController::class, 'updateAjax'])->name('update.ajax');
        Route::delete('/ajax/{project}',  [ProjectController::class, 'destroyAjax'])->name('destroy.ajax');
        // ===========================================================
    });

    /* ── Tasks ── */
    Route::prefix('tasks')->name('tasks.')->group(function () {
        // Task views
        Route::get('/',           [TaskViewController::class, 'overview'])->name('index');
        Route::get('/overview',   [TaskViewController::class, 'overview'])->name('overview');
        Route::get('/table',      [TaskViewController::class, 'table'])->name('table');
        Route::get('/kanban',     [TaskViewController::class, 'kanban'])->name('kanban');
        Route::get('/timeline',   [TaskViewController::class, 'timeline'])->name('timeline');
        
        // Recurring tasks routes
        Route::get('/recurring',         [TaskViewController::class, 'recurring'])->name('recurring');
        Route::post('/recurring',        [TaskViewController::class, 'storeRecurring'])->name('recurring.store');
        Route::get('/recurring/{id}/edit', [TaskViewController::class, 'editRecurring'])->name('recurring.edit');
        Route::put('/recurring/{id}',    [TaskViewController::class, 'updateRecurring'])->name('recurring.update');
        Route::delete('/recurring/{id}', [TaskViewController::class, 'destroyRecurring'])->name('recurring.destroy');
        Route::post('/recurring/{id}/toggle-active', [TaskViewController::class, 'toggleRecurringActive'])->name('recurring.toggle-active');
        
        // Attachments routes
        Route::get('/attachments',              [TaskViewController::class, 'attachments'])->name('attachments');
        Route::post('/attachments',             [TaskViewController::class, 'storeAttachment'])->name('attachments.store');
        Route::get('/attachments/{id}/download', [TaskViewController::class, 'downloadAttachment'])->name('attachments.download');
        Route::get('/attachments/{id}/preview',  [TaskViewController::class, 'previewAttachment'])->name('attachments.preview'); // TAMBAHKAN INI
        Route::delete('/attachments/{id}',      [TaskViewController::class, 'destroyAttachment'])->name('attachments.destroy');
        
        // Task actions
        Route::post('/',                    [TaskViewController::class, 'store'])->name('store');
        Route::get('/{id}/edit',            [TaskViewController::class, 'edit'])->name('edit');
        Route::put('/{id}',                 [TaskViewController::class, 'update'])->name('update');
        Route::post('/{id}/toggle-complete', [TaskViewController::class, 'toggleComplete'])->name('toggle-complete');
        Route::patch('/{id}/restore',       [TaskViewController::class, 'restore'])->name('restore');
        Route::delete('/{id}',              [TaskViewController::class, 'destroy'])->name('destroy');
        
        // Bulk actions
        Route::post('/bulk/update',     [TaskViewController::class, 'bulkUpdate'])->name('bulk.update');
        Route::post('/bulk/delete',     [TaskViewController::class, 'bulkDelete'])->name('bulk.delete');
        
        // ========== MEMBERS MANAGEMENT ROUTES ==========
        Route::get('/members/check', [TaskController::class, 'checkUser'])->name('members.check');
        Route::get('/members/search', [TaskController::class, 'searchUsers'])->name('members.search');
        Route::post('/members/add', [TaskController::class, 'addMember'])->name('members.add');
        Route::delete('/members/remove', [TaskController::class, 'removeMember'])->name('members.remove');
        Route::put('/members/role', [TaskController::class, 'updateMemberRole'])->name('members.role');
        Route::get('/projects/{projectId}/members', [TaskController::class, 'getProjectMembers'])->name('projects.members');
        // ===============================================================
    });

    // Add API route for timeline data
    Route::middleware('auth')->prefix('api')->name('api.')->group(function () {
        Route::get('/timeline/data', [TaskViewController::class, 'getTimelineData'])->name('timeline.data');
    });

    /* ── Calendar ── */
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');

    /* ── Workload ── */
    Route::get('/workload', [WorkloadController::class, 'index'])->name('workload.index');

    /* ── Settings ── */
    Route::prefix('settings')->name('settings.')->group(function () {
        // Profile settings
        Route::get('/',              [SettingsController::class, 'profile'])->name('profile');
        Route::put('/profile',       [SettingsController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/avatar', [SettingsController::class, 'uploadAvatar'])->name('profile.avatar.upload');
        
        // Workspace settings
        Route::get('/workspace',     [SettingsController::class, 'workspace'])->name('workspace');
        Route::put('/workspace',     [SettingsController::class, 'updateWorkspace'])->name('workspace.update');
        Route::delete('/workspace/logo', [SettingsController::class, 'removeWorkspaceLogo'])->name('workspace.logo.remove');
        Route::post('/workspace/logo/remove', [SettingsController::class, 'removeWorkspaceLogo'])->name('workspace.logo.remove.post');
        
        // Roles & notifications
        Route::get('/roles',         [SettingsController::class, 'roles'])->name('roles');
        Route::get('/notifications', [SettingsController::class, 'notifications'])->name('notifications');
        Route::put('/notifications', [SettingsController::class, 'updateNotifications'])->name('notifications.update');
        
        // Workspace switching
        Route::post('/workspace/switch/{workspace}', [SettingsController::class, 'switchWorkspace'])->name('workspace.switch');
        
        // API endpoints for settings
        Route::get('/api/workspace', [SettingsController::class, 'getWorkspaceSettings'])->name('api.workspace');
    });

    /* ── Help & Support ── */
    Route::prefix('help')->name('help.')->group(function () {
        Route::get('/',            [HelpController::class, 'documentation'])->name('documentation');
        Route::get('/faq',         [HelpController::class, 'faq'])          ->name('faq');
        Route::get('/contact',     [HelpController::class, 'contact'])      ->name('contact');
        Route::post('/contact',    [HelpController::class, 'sendContact'])  ->name('contact.send');
        Route::get('/report-bug',  [HelpController::class, 'reportBug'])    ->name('report-bug');
        Route::post('/report-bug', [HelpController::class, 'sendBug'])      ->name('report-bug.send');
    });

    /* ── Shortcuts (Task Sidebar) ── */
    Route::prefix('shortcuts')->name('shortcuts.')->group(function () {
        Route::get('/projects',       [ShortcutController::class, 'projects'])->name('projects');
        Route::post('/',              [ShortcutController::class, 'store'])   ->name('store');
        Route::delete('/{projectId}', [ShortcutController::class, 'destroy'])->name('destroy');
    });

    /* ── Profile ── */
    Route::prefix('profile')->name('profile.')->group(function () {
        // Profile view & edit
        Route::get('/',                 [ProfileController::class, 'show'])->name('show');
        Route::get('/edit',             [ProfileController::class, 'edit'])->name('edit');
        Route::put('/update',           [ProfileController::class, 'update'])->name('update');
        
        // Avatar management
        Route::delete('/avatar',         [ProfileController::class, 'removeAvatar'])->name('avatar.remove');
        Route::post('/avatar',           [ProfileController::class, 'uploadAvatar'])->name('avatar.upload');
        
        // Password management
        Route::get('/password',          [ProfileController::class, 'passwordForm'])->name('password.form');
        Route::put('/password',          [ProfileController::class, 'updatePassword'])->name('password.update');
        
        // Preferences
        Route::put('/notifications',     [ProfileController::class, 'updateNotifications'])->name('notifications.update');
        Route::put('/theme',             [ProfileController::class, 'updateTheme'])->name('theme.update');
        Route::put('/language',          [ProfileController::class, 'updateLanguage'])->name('language.update');
        
        // Data & activity
        Route::get('/stats',             [ProfileController::class, 'stats'])->name('stats');
        Route::get('/export',            [ProfileController::class, 'exportData'])->name('export');
        Route::post('/activity',         [ProfileController::class, 'updateActivity'])->name('activity.update');
        
        // Account deletion
        Route::get('/delete',            [ProfileController::class, 'deleteForm'])->name('delete.form');
        Route::delete('/destroy',        [ProfileController::class, 'destroy'])->name('destroy');
    });

});

// API Routes for AJAX calls
Route::middleware('auth')->prefix('api')->name('api.')->group(function () {
    // Workspace API
    Route::get('/workspace/settings', [SettingsController::class, 'getWorkspaceSettings'])->name('workspace.settings');
    Route::delete('/workspace/logo', [SettingsController::class, 'removeWorkspaceLogo'])->name('workspace.logo');
    
    // Tasks API
    Route::get('/tasks/{id}', [TaskViewController::class, 'getTaskData'])->name('tasks.show');
    Route::put('/tasks/{id}', [TaskViewController::class, 'updateTask'])->name('tasks.update');
    Route::post('/tasks/{id}/complete', [TaskViewController::class, 'toggleComplete'])->name('tasks.complete');
});

// Webhook routes (if needed)
Route::post('/webhooks/tasks', [TaskViewController::class, 'webhook'])->name('webhooks.tasks');

Route::get('/clear-project-filter', function() {
    session()->forget('selected_project_id');
    return redirect()->back();
})->name('clear.project.filter');