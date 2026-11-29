<?php

use App\Http\Controllers\GuideController;
use App\Http\Controllers\Admin\CarouselController as AdminCarouselController;
use App\Http\Controllers\Admin\ChatCatalogController;
use App\Http\Controllers\Admin\GenreController as AdminGenreController;
use App\Http\Controllers\Admin\ManagementController as AdminManagementController;
use App\Http\Controllers\Admin\NovelRequestController as AdminNovelRequestController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\Api\ChapterController as ApiChapterController;
use App\Http\Controllers\Api\LiveSearchController;
use App\Http\Controllers\AuthorFollowController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserListController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NovelController;
use App\Http\Controllers\NovelCharacterController;
use App\Http\Controllers\NovelKeywordController;
use App\Http\Controllers\PlotNoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\ReadingSessionController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\WriterEarningController;
use App\Http\Controllers\WriterRelationshipController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AnnouncementsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NovelController::class, 'landing'])->name('welcome');

Route::get('/site.webmanifest', function () {
    $icon192 = asset('storage/logo/app-icon-192.png');
    $icon512 = asset('storage/logo/app-icon-512.png');

    return response()->json([
        'name' => config('app.name', 'Quoros'),
        'short_name' => 'Quoros',
        'description' => 'Baca novel — instal sebagai aplikasi; bab yang sudah dibuka dapat dibaca offline.',
        'start_url' => '/',
        'scope' => '/',
        'display' => 'standalone',
        'background_color' => '#020617',
        'theme_color' => '#0f172a',
        'lang' => 'id',
        'icons' => [
            ['src' => $icon192, 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => $icon512, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => $icon512, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
        ],
    ], 200, ['Content-Type' => 'application/manifest+json'], JSON_UNESCAPED_SLASHES);
})->name('pwa.manifest');

// Public API (Discord bot integration can use this after production deploy)
Route::get('/api/latest-chapter', [ApiChapterController::class, 'latest']);
Route::get('/api/live-search', [LiveSearchController::class, 'search']);
Route::get('/api/novel-details/{novel}', [LiveSearchController::class, 'details']);

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Novel Routes
Route::get('/search', [NovelController::class, 'search'])->name('novels.search');
Route::get('/novels/{novel:slug}', [NovelController::class, 'show'])->name('novels.show');
Route::get('/profile/{username}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/{username}/lists/{list:slug}', [UserListController::class, 'showPublic'])->name('lists.public');
Route::get('/novels/{novel:slug}/read/{chapter}', [ChapterController::class, 'show'])
    ->middleware('throttle:chapter-read')
    ->name('chapters.show');
Route::get('/updated', [NovelController::class, 'updated'])->name('novels.updated');
Route::get('/trending', [NovelController::class, 'trending'])->name('novels.trending');
Route::get('/genres', [NovelController::class, 'genres'])->name('genres.index');
Route::get('/tags', [NovelController::class, 'tags'])->name('tags.index');

// Guide Routes
Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
Route::get('/chat/messages', [ChatController::class, 'feed'])->name('chat.feed');

Route::get('/guides', [GuideController::class, 'index'])->name('guides.index');
Route::get('/guides/{category:slug}', [GuideController::class, 'category'])->name('guides.category');
Route::get('/guides/{category:slug}/{article:slug}', [GuideController::class, 'show'])->name('guides.show');

// Auth Required Routes
Route::middleware(['auth', 'not_banned'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::get('/settings/v2', [SettingsController::class, 'indexV2'])->name('settings.v2');
    Route::put('/dashboard/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/dashboard/profile/photo', [ProfileController::class, 'updateProfilePhoto'])->name('profile.photo.update');
    Route::post('/dashboard/become-writer', [DashboardController::class, 'becomeWriter'])->name('dashboard.become-writer');

    // Bookmark & History dedicated views
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::get('/history', [NovelController::class, 'history'])->name('history.index');
    Route::post('/novels/{novel}/reading-session', [ReadingSessionController::class, 'heartbeat'])
        ->middleware('throttle:120,1')
        ->name('reading-sessions.heartbeat');

    // Request Novel
    Route::get('/requests', [NovelController::class, 'requests'])->name('requests.index');
    Route::post('/requests', [NovelController::class, 'storeRequest'])->name('requests.store');

    // Bookmark
    Route::post('/novels/{novel}/bookmark', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');

    // In-app notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    // Reviews & Comments
    Route::post('/novels/{novel}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/chapters/{chapter}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/reactions/{type}/{id}', [ReactionController::class, 'toggle'])->name('reactions.toggle');
    Route::post('/chat/messages', [ChatController::class, 'store'])
        ->middleware('throttle:chat-post')
        ->name('chat.store');
    Route::delete('/chat/messages/{message}', [ChatController::class, 'destroy'])->name('chat.destroy');

    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    Route::post('/users/{user}/follow', [AuthorFollowController::class, 'toggle'])->name('authors.follow');

    Route::get('/lists', [UserListController::class, 'index'])->name('lists.index');
    Route::get('/lists/create', [UserListController::class, 'create'])->name('lists.create');
    Route::post('/lists', [UserListController::class, 'store'])->name('lists.store');
    Route::get('/lists/{list:slug}', [UserListController::class, 'show'])->name('lists.show');
    Route::get('/lists/{list:slug}/edit', [UserListController::class, 'edit'])->name('lists.edit');
    Route::put('/lists/{list:slug}', [UserListController::class, 'update'])->name('lists.update');
    Route::delete('/lists/{list:slug}', [UserListController::class, 'destroy'])->name('lists.destroy');
    Route::post('/lists/{list:slug}/novels/{novel?}', [UserListController::class, 'addNovel'])->name('lists.novels.add');
    Route::delete('/lists/{list:slug}/novels/{novel}', [UserListController::class, 'removeNovel'])->name('lists.novels.remove');

    // Writer & Admin Routes (Workspace)
    Route::middleware('role:writer,admin')->prefix('writer')->name('writer.')->group(function () {

        // Author Studio Top-Level Pages
        Route::get('/', [DashboardController::class, 'writerDashboardPage'])->name('dashboard');
        Route::get('/analytics', [DashboardController::class, 'writerAnalytics'])->name('analytics');
        Route::get('/earnings', [DashboardController::class, 'writerEarnings'])->name('earnings');
        Route::get('/novels', [DashboardController::class, 'writerNovels'])->name('novels');
        Route::get('/chapters', [DashboardController::class, 'writerChapters'])->name('chapters');
        Route::get('/reader', [DashboardController::class, 'writerReaderPreview'])->name('reader');
        Route::get('/codex', [DashboardController::class, 'writerCodex'])->name('codex');
        Route::get('/comments', [DashboardController::class, 'writerComments'])->name('comments');
        Route::get('/plot', [DashboardController::class, 'writerPlotNotes'])->name('plot');
        Route::get('/glossary', [DashboardController::class, 'writerGlossary'])->name('glossary');

        // Plot Notes (CRUD)
        Route::post('/plot', [PlotNoteController::class, 'store'])->name('plot.store');
        Route::put('/plot/{plotNote}', [PlotNoteController::class, 'update'])->name('plot.update');
        Route::delete('/plot/{plotNote}', [PlotNoteController::class, 'destroy'])->name('plot.destroy');
        Route::post('/plot/{plotNote}/pin', [PlotNoteController::class, 'togglePin'])->name('plot.pin');

        // Earnings & Payout
        Route::put('/earnings/payout', [WriterEarningController::class, 'updatePayout'])->name('earnings.payout');
        Route::get('/earnings/statement', [WriterEarningController::class, 'statement'])->name('earnings.statement');

        // Novel Management
        Route::prefix('novels')->name('novels.')->group(function () {
            Route::get('/create', [NovelController::class, 'create'])->name('create');
            Route::get('/create/step-1', [NovelController::class, 'createStep1'])->name('create.step-1');
            Route::post('/create/step-1', [NovelController::class, 'storeStep1'])->name('store.step-1');
            Route::get('/{novel}/create/step-2', [NovelController::class, 'createStep2'])->name('create.step-2');
            Route::put('/{novel}/create/step-2', [NovelController::class, 'updateStep2'])->name('update.step-2');
            Route::get('/{novel}/create/step-3', [NovelController::class, 'createStep3'])->name('create.step-3');
            Route::put('/{novel}/create/step-3', [NovelController::class, 'updateStep3'])->name('update.step-3');
            Route::post('/', [NovelController::class, 'store'])->name('store');
            Route::get('/{novel}/edit', [NovelController::class, 'edit'])->name('edit');
            Route::put('/{novel}', [NovelController::class, 'update'])->name('update');
            Route::delete('/{novel}', [NovelController::class, 'destroy'])->name('destroy');
            Route::get('/{novel}/detail', [NovelController::class, 'detail'])->name('detail');
            Route::get('/{novel}/workspace', [NovelController::class, 'workspace'])->name('workspace');

            // Character Relationships
            Route::post('/{novel}/relationships', [WriterRelationshipController::class, 'store'])->name('relationships.store');
            Route::delete('/{novel}/relationships/{relationship}', [WriterRelationshipController::class, 'destroy'])->name('relationships.destroy');

            // Glossary (kata kunci + penjelasan per novel)
            Route::post('/{novel}/keywords', [NovelKeywordController::class, 'store'])->name('keywords.store');
            Route::put('/{novel}/keywords/{keyword}', [NovelKeywordController::class, 'update'])->name('keywords.update');
            Route::delete('/{novel}/keywords/{keyword}', [NovelKeywordController::class, 'destroy'])->name('keywords.destroy');

            Route::resource('{novel}/characters', NovelCharacterController::class)
                ->except(['show'])
                ->names('characters');

            // Chapters Management
            Route::prefix('{novel}/chapters')->name('chapters.')->group(function () {
                Route::get('/create', [ChapterController::class, 'create'])->name('create');
                Route::post('/', [ChapterController::class, 'store'])->name('store');
                Route::get('/bulk', [ChapterController::class, 'bulkCreate'])->name('bulk-create');
                Route::post('/bulk-upload', [ChapterController::class, 'bulkStore'])->name('bulk-upload');
                Route::post('/bulk-parse', [ChapterController::class, 'parseDocument'])->name('bulk-parse');
                Route::post('/bulk-store', [ChapterController::class, 'storeBulkChapter'])->name('store-bulk');
                Route::post('/reorder', [ChapterController::class, 'reorder'])->name('reorder');
                Route::get('/{chapter}/edit', [ChapterController::class, 'edit'])->name('edit');
                Route::put('/{chapter}', [ChapterController::class, 'update'])->name('update');
                Route::delete('/{chapter}', [ChapterController::class, 'destroy'])->name('destroy');
            });
        });
    });

    // Admin Only
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        // Admin dashboard entry point
        Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('/novels', [NovelController::class, 'index'])->name('admin.novels.index');
        Route::resource('genres', AdminGenreController::class, ['as' => 'admin'])->except(['show']);
        Route::resource('tags', AdminTagController::class, ['as' => 'admin'])->except(['show']);

        // Novel Requests Management (Novel Moderation: Approve/Reject)
        Route::get('/requests', [AdminNovelRequestController::class, 'index'])->name('admin.requests.index');
        Route::patch('/requests/{novelRequest}/status', [AdminNovelRequestController::class, 'updateStatus'])->name('admin.requests.status');
        Route::delete('/requests/{novelRequest}', [AdminNovelRequestController::class, 'destroy'])->name('admin.requests.destroy');

        // Carousel Management (Feature)
        Route::get('/carousel', [AdminCarouselController::class, 'index'])->name('admin.carousel.index');
        Route::post('/carousel/{novel}/toggle', [AdminCarouselController::class, 'toggle'])->name('admin.carousel.toggle');

        // Reports & moderation
        Route::get('/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
        Route::patch('/reports/{report}', [AdminReportController::class, 'update'])->name('admin.reports.update');
        Route::post('/users/{user}/ban', [AdminReportController::class, 'banUser'])->name('admin.users.ban');
        Route::post('/users/{user}/unban', [AdminReportController::class, 'unban'])->name('admin.users.unban');

        // User Management
        Route::get('/users', [AdminManagementController::class, 'users'])->name('admin.users.index');
        Route::patch('/users/{user}/role', [AdminManagementController::class, 'updateRole'])->name('admin.users.role.update');

        // Content Moderation + Logs
        Route::get('/moderation', [AdminManagementController::class, 'moderation'])->name('admin.moderation.index');
        Route::get('/content-logs', [AdminManagementController::class, 'contentLogs'])->name('admin.content-logs.index');

        // Platform Settings
        Route::get('/announcements', [AnnouncementsController::class, 'index'])->name('admin.announcements.index');
        Route::get('/announcements/create', [AnnouncementsController::class, 'create'])->name('admin.announcements.create');
        Route::post('/announcements', [AnnouncementsController::class, 'store'])->name('admin.announcements.store');
        Route::get('/announcements/{announcement}/edit', [AnnouncementsController::class, 'edit'])->name('admin.announcements.edit');
        Route::put('/announcements/{announcement}', [AnnouncementsController::class, 'update'])->name('admin.announcements.update');
        Route::patch('/announcements/{announcement}/toggle', [AnnouncementsController::class, 'toggle'])->name('admin.announcements.toggle');
        Route::delete('/announcements/{announcement}', [AnnouncementsController::class, 'destroy'])->name('admin.announcements.destroy');

        // System
        Route::get('/maintenance', [SystemController::class, 'maintenance'])->name('admin.maintenance');
        Route::patch('/maintenance', [SystemController::class, 'toggleMaintenance'])->name('admin.maintenance.toggle');

        // Chat catalog (emoji & sticker management)
        Route::get('/chat-catalog', [ChatCatalogController::class, 'index'])->name('admin.chat-catalog.index');
        Route::post('/chat-catalog/emojis', [ChatCatalogController::class, 'storeEmoji'])->name('admin.chat-catalog.emojis.store');
        Route::put('/chat-catalog/emojis/{emoji}', [ChatCatalogController::class, 'updateEmoji'])->name('admin.chat-catalog.emojis.update');
        Route::delete('/chat-catalog/emojis/{emoji}', [ChatCatalogController::class, 'destroyEmoji'])->name('admin.chat-catalog.emojis.destroy');
        Route::post('/chat-catalog/packs', [ChatCatalogController::class, 'storePack'])->name('admin.chat-catalog.packs.store');
        Route::put('/chat-catalog/packs/{pack}', [ChatCatalogController::class, 'updatePack'])->name('admin.chat-catalog.packs.update');
        Route::delete('/chat-catalog/packs/{pack}', [ChatCatalogController::class, 'destroyPack'])->name('admin.chat-catalog.packs.destroy');
        Route::post('/chat-catalog/packs/{pack}/items', [ChatCatalogController::class, 'storeItem'])->name('admin.chat-catalog.items.store');
        Route::put('/chat-catalog/items/{item}', [ChatCatalogController::class, 'updateItem'])->name('admin.chat-catalog.items.update');
        Route::delete('/chat-catalog/items/{item}', [ChatCatalogController::class, 'destroyItem'])->name('admin.chat-catalog.items.destroy');
    });
});
