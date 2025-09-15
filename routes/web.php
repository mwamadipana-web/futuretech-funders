<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\MatchmakingController;

Route::get('/', [App\Http\Controllers\WelcomeController::class, 'index'])->name('welcome');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Chat routes
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/conversations', [ChatController::class, 'getConversations'])->name('chat.conversations');
    Route::get('/chat/messages/{conversation}', [ChatController::class, 'getMessages'])->name('chat.messages');
    Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/chat/start', [ChatController::class, 'startConversation'])->name('chat.start');
    Route::post('/chat/read', [ChatController::class, 'markAsRead'])->name('chat.read');
    Route::get('/chat/search-users', [ChatController::class, 'searchUsers'])->name('chat.search-users');
    Route::get('/chat/test-users', [ChatController::class, 'testUsers'])->name('chat.test-users');
    Route::get('/chat/unread-count', [ChatController::class, 'getUnreadCount'])->name('chat.unread-count');
    
    // Conversations routes (alias for chat)
    Route::get('/conversations', [ChatController::class, 'index'])->name('conversations.index');
    
    // AI Matchmaking routes
// Chatbot endpoint for dashboard assistant
Route::post('/api/chatbot/respond', [ChatbotController::class, 'respond'])->name('chatbot.respond');
    Route::get('/matchmaking', [MatchmakingController::class, 'index'])->name('matchmaking.index');
    Route::get('/matchmaking/{match}', [MatchmakingController::class, 'show'])->name('matchmaking.show');
    Route::get('/api/matchmaking/matches', [MatchmakingController::class, 'apiGetMatches'])->name('matchmaking.api.matches');
    Route::post('/api/matchmaking/like', [MatchmakingController::class, 'likeMatch'])->name('matchmaking.api.like');
    Route::post('/api/matchmaking/unlike', [MatchmakingController::class, 'unlikeMatch'])->name('matchmaking.api.unlike');
    Route::post('/api/matchmaking/block', [MatchmakingController::class, 'blockUser'])->name('matchmaking.api.block');
    Route::post('/api/matchmaking/preferences', [MatchmakingController::class, 'updatePreferences'])->name('matchmaking.api.preferences');
               Route::get('/api/matchmaking/statistics', [MatchmakingController::class, 'getStatistics'])->name('matchmaking.api.statistics');
           Route::post('/api/matchmaking/refresh', [MatchmakingController::class, 'refreshMatches'])->name('matchmaking.api.refresh');
           
           // ML Matchmaking routes
           Route::post('/api/matchmaking/ml/train', [MatchmakingController::class, 'trainMLModel'])->name('matchmaking.api.ml.train');
           Route::get('/api/matchmaking/ml/health', [MatchmakingController::class, 'getMLHealth'])->name('matchmaking.api.ml.health');
           Route::get('/api/matchmaking/ml/stats', [MatchmakingController::class, 'getMLStats'])->name('matchmaking.api.ml.stats');
    
    // Student dashboard routes - only accessible by students
    Route::prefix('student')->name('student.')->middleware('user.type:student')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
        Route::put('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
        Route::get('/settings', [StudentController::class, 'settings'])->name('settings');
        Route::put('/settings', [StudentController::class, 'updateSettings'])->name('settings.update');
        
        // Export routes
        Route::get('/export/excel', [StudentController::class, 'exportToExcel'])->name('export.excel');
        Route::get('/export/csv', [StudentController::class, 'exportToCsv'])->name('export.csv');
    });
    
    // Projects routes
    Route::resource('projects', ProjectController::class);
    
    // Project media routes
    Route::prefix('projects/{project}/media')->group(function () {
        Route::post('/cover-photo', [App\Http\Controllers\ProjectMediaController::class, 'updateCoverPhoto'])->name('projects.media.cover-photo');
        Route::post('/add', [App\Http\Controllers\ProjectMediaController::class, 'addMedia'])->name('projects.media.add');
        Route::delete('/remove', [App\Http\Controllers\ProjectMediaController::class, 'removeMedia'])->name('projects.media.remove');
        Route::get('/', [App\Http\Controllers\ProjectMediaController::class, 'getMedia'])->name('projects.media.get');
    });
    
    // Student project creation with Amin template theme
    Route::get('/student-projects', function () {
        $projects = \App\Models\Project::with(['student.user'])->latest()->paginate(12);
        return view('student-projcts.index', compact('projects'));
    })->name('student-projects.index');
    
    Route::get('/student-projects/create', function () {
        return view('student-projcts.create');
    })->name('student-projects.create');
    
    Route::get('/student-projects/{project}/edit', function (\App\Models\Project $project) {
        return view('student-projcts.edit', compact('project'));
    })->name('student-projects.edit');
    
    Route::get('/student-projects/{project}', function (\App\Models\Project $project) {
        // Increment unique view count (basic implementation, per hit)
        try {
            $project->increment('views');
            // Refresh to get latest value
            $project->refresh();
        } catch (\Throwable $e) {
            // Fail silently if column not present or DB issue
        }

        $project->load(['comments.user.student', 'comments.replies.user.student', 'student.user', 'ratings.user']);
        return view('student-projcts.show', compact('project'));
    })->name('student-projects.show');
    
    // Comment routes
    Route::post('/projects/{project}/comments', [App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
    Route::get('/projects/{project}/comments', [App\Http\Controllers\CommentController::class, 'getProjectComments'])->name('comments.index');
    Route::delete('/comments/{comment}', [App\Http\Controllers\CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/comments/{comment}/reply', [App\Http\Controllers\CommentController::class, 'reply'])->name('comments.reply');
    
    // Rating routes
    Route::post('/projects/{project}/ratings', [App\Http\Controllers\RatingController::class, 'store'])->name('ratings.store');
    Route::get('/projects/{project}/ratings', [App\Http\Controllers\RatingController::class, 'getProjectRatings'])->name('ratings.index');
    Route::delete('/ratings/{rating}', [App\Http\Controllers\RatingController::class, 'destroy'])->name('ratings.destroy');
    Route::get('/projects/{project}/average-ratings', [App\Http\Controllers\RatingController::class, 'getAverageRatings'])->name('ratings.average');
    
    // Like routes
    Route::post('/projects/{project}/like', [App\Http\Controllers\ProjectLikeController::class, 'toggle'])->name('projects.like');
    Route::get('/projects/{project}/like-status', [App\Http\Controllers\ProjectLikeController::class, 'status'])->name('projects.like-status');
});

// Student profile routes
Route::get('/student/create', [StudentController::class, 'create'])->name('student.create');
Route::post('/student', [StudentController::class, 'store'])->name('student.store');

// Mentors routes
Route::get('/mentors', [App\Http\Controllers\MentorController::class, 'index'])->name('mentors.index');
Route::get('/mentors/{mentor}', [App\Http\Controllers\MentorController::class, 'show'])->name('mentors.show');

// Mentor dashboard routes - only accessible by mentors
Route::middleware(['auth', 'verified', 'user.type:mentor'])->group(function () {
    Route::get('/mentor/dashboard', [App\Http\Controllers\MentorController::class, 'dashboard'])->name('mentor.dashboard');
    Route::get('/mentor/profile', [App\Http\Controllers\MentorController::class, 'profile'])->name('mentor.profile');
    
    // Export routes
    Route::get('/mentor/export/excel', [App\Http\Controllers\MentorController::class, 'exportToExcel'])->name('mentor.export.excel');
    Route::get('/mentor/export/csv', [App\Http\Controllers\MentorController::class, 'exportToCsv'])->name('mentor.export.csv');
});

// Investor dashboard routes - only accessible by investors
Route::middleware(['auth', 'verified', 'user.type:investor'])->group(function () {
    Route::get('/investor/dashboard', [App\Http\Controllers\InvestorController::class, 'dashboard'])->name('investor.dashboard');
    Route::get('/investor/profile', [App\Http\Controllers\InvestorController::class, 'profile'])->name('investor.profile');
    
    // Export routes
    Route::get('/investor/export/excel', [App\Http\Controllers\InvestorController::class, 'exportToExcel'])->name('investor.export.excel');
    Route::get('/investor/export/csv', [App\Http\Controllers\InvestorController::class, 'exportToCsv'])->name('investor.export.csv');
});

// Students routes
Route::get('/students', [App\Http\Controllers\PublicStudentController::class, 'index'])->name('students.index');
Route::get('/students/{student}', [App\Http\Controllers\PublicStudentController::class, 'show'])->name('students.show');

// Student profile editing (requires authentication)
Route::middleware(['auth'])->group(function () {
    Route::get('/students/{student}/edit', [App\Http\Controllers\PublicStudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [App\Http\Controllers\PublicStudentController::class, 'update'])->name('students.update');
});

// Investors routes
Route::get('/investors', [App\Http\Controllers\PublicInvestorController::class, 'index'])->name('investors.index');
Route::get('/investors/{investor}', [App\Http\Controllers\PublicInvestorController::class, 'show'])->name('investors.show');

// File upload routes for admin
Route::prefix('admin')->middleware(['web', 'admin'])->group(function () {
    Route::post('/upload/project-image', [App\Http\Controllers\Admin\FileUploadController::class, 'uploadProjectImage'])->name('admin.upload.project-image');
    Route::post('/upload/presentation', [App\Http\Controllers\Admin\FileUploadController::class, 'uploadPresentation'])->name('admin.upload.presentation');
    Route::post('/upload/business-plan', [App\Http\Controllers\Admin\FileUploadController::class, 'uploadBusinessPlan'])->name('admin.upload.business-plan');
    Route::post('/upload/financial-model', [App\Http\Controllers\Admin\FileUploadController::class, 'uploadFinancialModel'])->name('admin.upload.financial-model');
    Route::delete('/upload/delete', [App\Http\Controllers\Admin\FileUploadController::class, 'deleteFile'])->name('admin.upload.delete');
});

// Test route for multi-user email notifications (remove in production)
Route::get('/test-multi-email', function () {
    $project = \App\Models\Project::first();
    if ($project) {
        try {
            $notificationService = new \App\Services\ProjectNotificationService();
            $notificationService->sendProjectCreatedNotifications($project);
            
            $stats = $notificationService->getNotificationStats($project);
            return response()->json([
                'message' => 'Multi-user notifications sent successfully!',
                'notifications_sent' => $stats,
                'check_logs' => 'Check storage/logs/laravel.log for email content',
                'project_id' => $project->id,
                'project_title' => $project->title
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Notification failed',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
    return 'No projects found';
})->name('test-multi-email');

// Test route for single email notifications (remove in production)
Route::get('/test-email', function () {
    $user = \App\Models\User::first();
    if ($user) {
        $project = \App\Models\Project::first();
        if ($project) {
            try {
                $user->notify(new \App\Notifications\ProjectCreatedNotification($project));
                return 'Email notification sent! Check the logs at storage/logs/laravel.log';
            } catch (\Exception $e) {
                return 'Error sending notification: ' . $e->getMessage();
            }
        }
        return 'No projects found';
    }
    return 'No users found';
})->name('test-email');

// Test route for direct mail sending (remove in production)
Route::get('/test-mail', function () {
    try {
        // Test with detailed error reporting
        \Mail::raw('Test email from FutureTech Funders', function($message) {
            $message->to('panashemwamadi78@gmail.com')->subject('Test Email');
        });
        return 'Test email sent successfully! Check your inbox.';
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Mail error',
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
})->name('test-mail');

// Test route to check mail configuration (remove in production)
Route::get('/test-mail-config', function () {
    $config = [
        'default' => config('mail.default'),
        'smtp_host' => config('mail.mailers.smtp.host'),
        'smtp_port' => config('mail.mailers.smtp.port'),
        'smtp_username' => config('mail.mailers.smtp.username'),
        'smtp_encryption' => config('mail.mailers.smtp.encryption'),
        'from_address' => config('mail.from.address'),
        'from_name' => config('mail.from.name'),
        'app_url' => config('app.url'),
        'app_env' => config('app.env'),
    ];
    
    return response()->json($config);
})->name('test-mail-config');

// All other functionality will be handled through the Backpack admin panel
// Access it at /admin
