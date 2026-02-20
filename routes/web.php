<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\Reminder;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // --- Dashboard & Global Analytics ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kanban', [ProjectController::class, 'kanban'])->name('projects.kanban');
    Route::get('/archived-projects', [ProjectController::class, 'archivedIndex'])->name('projects.archived');

    // --- Core Project Resource Management ---
    Route::resource('projects', ProjectController::class);

    // --- Enterprise Project Extensions ---
    Route::prefix('projects/{project}')->group(function () {
        Route::post('/archive', [ProjectController::class, 'archive'])->name('projects.archive');
        Route::post('/restore', [ProjectController::class, 'restore'])->name('projects.restore');
        Route::post('/log-time', [ProjectController::class, 'logTime'])->name('projects.logTime');
        Route::post('/dependency', [ProjectController::class, 'addDependency'])->name('projects.addDependency');
        Route::get('/export-time', [ProjectController::class, 'exportTimeLogs'])->name('projects.exportTime');
        Route::post('/comment', [ProjectController::class, 'addComment'])->name('projects.comment.store');
        Route::post('/upload-asset', [ProjectController::class, 'uploadImage'])->name('projects.upload');
        Route::get('/download-asset', [ProjectController::class, 'downloadFile'])->name('projects.download');
    });

    // --- Calendar & Scheduler API ---
    Route::get('/calendar', [ProjectController::class, 'calendarIndex'])->name('calendar');
    Route::get('/api/calendar-events', function () {
        $projects = Project::where('is_archived', false)->get()->map(fn($p) => [
            'title' => '[PRJ] ' . $p->title,
            'start' => $p->due_date,
            'url'   => route('projects.show', $p->id),
            'color' => '#6366f1'
        ]);

        $notes = Reminder::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->get()->map(fn($n) => [
                'title' => '[NOTE] ' . $n->title,
                'start' => $n->due_date,
                'url'   => route('dashboard', ['edit_note' => $n->id]),
                'color' => '#f59e0b'
            ]);

        return response()->json($projects->concat($notes));
    })->name('api.calendar.events');

    // --- Quick Notes & Reminders ---
    Route::post('/reminders', [ReminderController::class, 'store'])->name('reminders.store');
    Route::post('/reminders/{reminder}/complete', [ReminderController::class, 'complete'])->name('reminders.complete');
    Route::delete('/reminders/{reminder}', [ReminderController::class, 'destroy'])->name('reminders.destroy');

    // --- Role-Based User & Profile Management ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
